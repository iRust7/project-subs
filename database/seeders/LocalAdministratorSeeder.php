<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class LocalAdministratorSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal()) {
            throw new RuntimeException('LocalAdministratorSeeder may only run in the local environment.');
        }

        // WARNING: Local development account only. Never add this seeder to DatabaseSeeder.
        $administrator = User::firstOrCreate(['email' => 'admin@coba.com'], [
            'name' => 'Admin Coba',
            'password' => Hash::make('admin123'),
        ]);

        if (! $administrator->wasRecentlyCreated) {
            throw new RuntimeException('Local administrator email already exists; no account was changed.');
        }

        $administrator->forceFill(['is_admin' => true])->save();

        $this->command?->warn('Created local administrator admin@coba.com.');
    }
}
