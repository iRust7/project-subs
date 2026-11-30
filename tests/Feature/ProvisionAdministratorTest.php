<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProvisionAdministratorTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_an_administrator_without_printing_the_password(): void
    {
        $password = 'a-secure-secret-123';

        $this->artisan('app:provision-administrator', ['email' => 'admin@example.com', 'name' => 'Admin'])
            ->expectsQuestion('Password (minimum 12 characters)', $password)
            ->expectsQuestion('Confirm password', $password)
            ->expectsOutput('Administrator created.')
            ->doesntExpectOutputToContain($password)
            ->assertSuccessful();

        $user = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertTrue($user->is_admin);
        $this->assertSame('Admin', $user->name);
        $this->assertNotSame($password, $user->password);
        $this->assertTrue(Hash::check($password, $user->password));
    }

    public function test_it_never_promotes_an_existing_email(): void
    {
        $user = User::factory()->create(['email' => 'taken@example.com']);

        $this->artisan('app:provision-administrator', ['email' => $user->email, 'name' => 'Admin'])
            ->assertFailed();

        $this->assertFalse($user->fresh()->is_admin);
        $this->assertSame(1, User::count());
    }

    public function test_it_rejects_weak_and_mismatched_passwords(): void
    {
        foreach (['short' => 'short', 'a-secure-secret-123' => 'different-secret-123'] as $password => $confirmation) {
            $this->artisan('app:provision-administrator', ['email' => 'admin@example.com', 'name' => 'Admin'])
                ->expectsQuestion('Password (minimum 12 characters)', $password)
                ->expectsQuestion('Confirm password', $confirmation)
                ->doesntExpectOutputToContain($password)
                ->assertFailed();
        }

        $this->assertSame(0, User::count());
    }

    public function test_it_rejects_invalid_identity(): void
    {
        $this->artisan('app:provision-administrator', ['email' => 'not-an-email', 'name' => '  '])
            ->assertFailed();

        $this->assertSame(0, User::count());
    }
}
