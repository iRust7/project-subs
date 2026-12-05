<?php

namespace Tests\Feature;

use PDO;
use Tests\TestCase;

class SqliteToMysqlTransferTest extends TestCase
{
    private string $sourcePath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sourcePath = tempnam(sys_get_temp_dir(), 'transfer-');
        config(['database.connections.mysql.database' => 'transfer_fixture']);
    }

    protected function tearDown(): void
    {
        @unlink($this->sourcePath);

        parent::tearDown();
    }

    public function test_missing_source_and_unsafe_target_are_refused(): void
    {
        $this->artisan('app:transfer-sqlite-to-mysql', ['--source' => $this->sourcePath.'-missing'])->assertFailed();
        $this->artisan('app:transfer-sqlite-to-mysql', ['--source' => $this->sourcePath, '--target' => 'sqlite'])->assertFailed();

        config(['database.connections.mysql.database' => 'laravel']);
        $this->artisan('app:transfer-sqlite-to-mysql', ['--source' => $this->sourcePath, '--execute' => true])->assertFailed();
    }

    public function test_dry_run_does_not_contact_mysql_or_change_sqlite(): void
    {
        $pdo = new PDO('sqlite:'.$this->sourcePath);
        foreach (['users', 'posts', 'newsletter_subscribers'] as $table) {
            $pdo->exec("CREATE TABLE {$table} (id INTEGER PRIMARY KEY, password TEXT)");
        }
        $pdo->exec("INSERT INTO users (id, password) VALUES (7, 'saved-hash')");
        $pdo = null;

        config(['database.connections.mysql.host' => '127.0.0.1', 'database.connections.mysql.port' => '1']);
        $before = hash_file('sha256', $this->sourcePath);

        $this->artisan('app:transfer-sqlite-to-mysql', ['--source' => $this->sourcePath])
            ->expectsOutput('users: 1 rows')
            ->assertSuccessful();

        $this->assertSame($before, hash_file('sha256', $this->sourcePath));
        $this->assertSame('saved-hash', (new PDO('sqlite:'.$this->sourcePath))->query('SELECT password FROM users WHERE id = 7')->fetchColumn());
    }

    public function test_execute_refuses_unreachable_mysql_without_changing_source(): void
    {
        $pdo = new PDO('sqlite:'.$this->sourcePath);
        foreach (['users', 'posts', 'newsletter_subscribers'] as $table) {
            $pdo->exec("CREATE TABLE {$table} (id INTEGER PRIMARY KEY)");
        }
        $pdo = null;

        config(['database.connections.mysql.port' => '1']);
        $before = hash_file('sha256', $this->sourcePath);

        $this->artisan('app:transfer-sqlite-to-mysql', ['--source' => $this->sourcePath, '--execute' => true])->assertFailed();

        $this->assertSame($before, hash_file('sha256', $this->sourcePath));
    }

    public function test_transfer_refuses_source_with_payment_history_even_in_dry_run(): void
    {
        $pdo = new PDO('sqlite:'.$this->sourcePath);
        foreach (['users', 'posts', 'newsletter_subscribers'] as $table) {
            $pdo->exec("CREATE TABLE {$table} (id INTEGER PRIMARY KEY)");
        }
        $pdo->exec('CREATE TABLE payments (id INTEGER PRIMARY KEY)');
        $pdo->exec('CREATE TABLE subscriptions (id INTEGER PRIMARY KEY)');
        $pdo->exec('INSERT INTO payments (id) VALUES (1)');
        $pdo = null;

        $before = hash_file('sha256', $this->sourcePath);

        $this->artisan('app:transfer-sqlite-to-mysql', ['--source' => $this->sourcePath])->assertFailed();

        $this->assertSame($before, hash_file('sha256', $this->sourcePath));
    }
}
