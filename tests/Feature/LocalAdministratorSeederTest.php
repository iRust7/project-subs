<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\LocalAdministratorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class LocalAdministratorSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_local_seeder_creates_an_authenticatable_administrator(): void
    {
        $environment = $this->app['env'];

        try {
            $this->app['env'] = 'local';
            app(LocalAdministratorSeeder::class)->run();
        } finally {
            $this->app['env'] = $environment;
        }

        $administrator = User::where('email', 'admin@coba.com')->firstOrFail();

        $this->assertSame('Admin Coba', $administrator->name);
        $this->assertTrue($administrator->is_admin);
        $this->assertTrue(Hash::check('admin123', $administrator->password));
        $this->post(route('login.store'), ['email' => $administrator->email, 'password' => 'admin123'])
            ->assertRedirect(route('admin.index'));
        $this->assertAuthenticatedAs($administrator);
    }

    public function test_existing_email_is_protected_without_changes(): void
    {
        $environment = $this->app['env'];
        $user = User::factory()->create(['email' => 'admin@coba.com', 'is_admin' => false, 'password' => 'reader-password']);

        try {
            $this->app['env'] = 'local';
            app(LocalAdministratorSeeder::class)->run();
            $this->fail('Existing local administrator email should stop the seeder.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Local administrator email already exists; no account was changed.', $exception->getMessage());
        } finally {
            $this->app['env'] = $environment;
        }

        $this->assertFalse($user->fresh()->is_admin);
        $this->assertTrue(Hash::check('reader-password', $user->fresh()->password));
    }

    public function test_production_environment_refuses_the_seeder(): void
    {
        $environment = $this->app['env'];

        try {
            $this->app['env'] = 'production';
            app(LocalAdministratorSeeder::class)->run();
            $this->fail('Production must reject the local administrator seeder.');
        } catch (RuntimeException $exception) {
            $this->assertSame('LocalAdministratorSeeder may only run in the local environment.', $exception->getMessage());
        } finally {
            $this->app['env'] = $environment;
        }

        $this->assertDatabaseCount('users', 0);
    }
}
