<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PDO;
use RuntimeException;
use Throwable;

#[Signature('app:transfer-sqlite-to-mysql {--source= : Absolute SQLite file path (defaults to database/database.sqlite)} {--target=mysql : Configured MySQL connection} {--execute : Write to the empty migrated destination}')]
#[Description('Preview or transfer users, posts and newsletter subscribers from read-only SQLite to empty MySQL')]
class TransferSqliteToMysql extends Command
{
    private const TABLES = ['users', 'posts', 'newsletter_subscribers'];

    public function handle(): int
    {
        $sourcePath = $this->option('source') ?: database_path('database.sqlite');
        $targetName = $this->option('target');
        $targetConfig = config("database.connections.{$targetName}");

        if (! extension_loaded('pdo_sqlite') || ! extension_loaded('pdo_mysql')) {
            $this->error('Both pdo_sqlite and pdo_mysql are required.');

            return self::FAILURE;
        }

        if (! is_string($sourcePath) || ! preg_match('~^(?:[A-Za-z]:[\\\\/]|/)~', $sourcePath) || ! is_file($sourcePath) || ! is_readable($sourcePath)) {
            $this->error('Source must be an existing, readable absolute SQLite file.');

            return self::FAILURE;
        }

        $sourcePath = realpath($sourcePath);

        if ($targetName !== 'mysql' || ! is_array($targetConfig) || ($targetConfig['driver'] ?? null) !== 'mysql' || ! empty($targetConfig['url']) || ! empty($targetConfig['unix_socket']) || ! empty($targetConfig['read']) || ! empty($targetConfig['write']) || ! in_array($targetConfig['host'] ?? null, ['127.0.0.1', 'localhost', '::1'], true)) {
            $this->error('Target must be the configured local mysql connection without URL or socket overrides.');

            return self::FAILURE;
        }

        $database = $targetConfig['database'] ?? null;

        if ($this->option('execute') && (! is_string($database) || $database === '' || in_array(strtolower($database), ['laravel', 'sqlite', ':memory:'], true) || preg_match('~[/\\\\:]|\.sqlite$~i', $database) || realpath($database) === $sourcePath)) {
            $this->error('Configure a distinct, explicitly named MySQL database before transfer.');

            return self::FAILURE;
        }

        if (config('database.connections.transfer_sqlite_source') !== null) {
            $this->error('Reserved source connection name is already configured.');

            return self::FAILURE;
        }

        $uri = 'file:'.(PHP_OS_FAMILY === 'Windows' ? '/' : '').str_replace(['\\', '%', '?', '#'], ['/', '%25', '%3F', '%23'], $sourcePath).'?mode=ro';
        config(['database.connections.transfer_sqlite_source' => ['driver' => 'sqlite', 'database' => $uri, 'prefix' => '']]);

        try {
            $source = DB::connection('transfer_sqlite_source');
            $source->getPdo()->exec('PRAGMA query_only = ON');
            if ($source->getPdo()->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
                throw new RuntimeException('Source is not SQLite.');
            }

            $counts = [];

            foreach (self::TABLES as $table) {
                if (! $source->getSchemaBuilder()->hasTable($table)) {
                    throw new RuntimeException('Source is missing a required table: '.$table);
                }

                $counts[$table] = $source->table($table)->count();
                $this->line("{$table}: {$counts[$table]} rows");
            }

            foreach (['payments', 'subscriptions'] as $table) {
                if ($source->getSchemaBuilder()->hasTable($table) && $source->table($table)->exists()) {
                    throw new RuntimeException("Source {$table} contains data; transfer refused to prevent losing membership history.");
                }
            }

            if (! $this->option('execute')) {
                $this->info('Dry run only. MySQL not contacted; destination must be migrated and empty before --execute.');

                return self::SUCCESS;
            }

            $target = DB::connection($targetName);

            if ($target->getPdo()->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'mysql' || $target->getDatabaseName() !== $database || $target->selectOne('SELECT DATABASE() AS name')->name !== $database) {
                throw new RuntimeException('Destination is not the configured MySQL database.');
            }

            if (! $target->getSchemaBuilder()->hasTable('migrations') || $target->table('migrations')->count() === 0) {
                throw new RuntimeException('Migrate the empty MySQL database first: php artisan migrate --database=mysql --no-interaction');
            }

            $allowed = array_merge(self::TABLES, ['migrations', 'password_reset_tokens', 'sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs', 'payments', 'subscriptions']);

            $tables = array_map(fn ($row) => $row->name, $target->select('SELECT TABLE_NAME AS name FROM information_schema.TABLES WHERE TABLE_SCHEMA = ?', [$database]));

            foreach ($tables as $table) {
                if (! in_array($table, $allowed, true) || ($table !== 'migrations' && $target->table($table)->exists())) {
                    throw new RuntimeException('Destination contains data or an unexpected table; transfer refused.');
                }
            }

            foreach (self::TABLES as $table) {
                if (! $target->getSchemaBuilder()->hasTable($table)) {
                    throw new RuntimeException('Destination is missing a required table: '.$table);
                }

                if ($target->selectOne('SELECT ENGINE AS engine FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?', [$database, $table])?->engine !== 'InnoDB') {
                    throw new RuntimeException('Destination table must use InnoDB for rollback: '.$table);
                }
            }

            $target->transaction(function () use ($source, $target, $counts, $tables): void {
                foreach ($tables as $table) {
                    if ($table !== 'migrations' && $target->table($table)->exists()) {
                        throw new RuntimeException('Destination is no longer empty.');
                    }
                }

                foreach (self::TABLES as $table) {
                    $source->table($table)->orderBy('id')->chunkById(50, function ($rows) use ($target, $table): void {
                        $target->table($table)->insert($rows->map(fn ($row) => (array) $row)->all());
                    });

                    if ($target->table($table)->count() !== $counts[$table]) {
                        throw new RuntimeException('Destination row count mismatch: '.$table);
                    }

                    $source->table($table)->orderBy('id')->chunkById(50, function ($rows) use ($target, $table): void {
                        $saved = $target->table($table)->whereIn('id', $rows->pluck('id')->all())->get()->keyBy('id');

                        foreach ($rows as $row) {
                            $copy = $saved->get($row->id);

                            foreach ((array) $row as $column => $value) {
                                if ($copy === null || ! property_exists($copy, $column) || ($value === null ? $copy->$column !== null : (string) $value !== (string) $copy->$column)) {
                                    throw new RuntimeException("Destination verification mismatch in {$table}.{$column}.");
                                }
                            }
                        }
                    });
                }
            });

            $this->info('Transfer complete; row values and counts verified.');

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error($exception instanceof RuntimeException ? $exception->getMessage() : 'Transfer refused or rolled back; check database configuration and schema.');

            return self::FAILURE;
        } finally {
            DB::purge('transfer_sqlite_source');
            $connections = config('database.connections');
            unset($connections['transfer_sqlite_source']);
            config(['database.connections' => $connections]);
        }
    }
}
