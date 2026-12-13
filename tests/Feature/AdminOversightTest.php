<?php

namespace Tests\Feature;

use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOversightTest extends TestCase
{
    use RefreshDatabase;

    public function test_oversight_routes_require_admin_authentication(): void
    {
        foreach (['admin.members', 'admin.payments', 'admin.newsletter'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }

        $this->actingAs(User::factory()->create());
        foreach (['admin.members', 'admin.payments', 'admin.newsletter'] as $route) {
            $this->get(route($route))->assertForbidden();
        }
    }

    public function test_members_separate_test_access_from_active_paid_subscriptions(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $test = User::factory()->create(['name' => '<script>alert(1)</script>', 'demo_access_expires_at' => now()->addDay()]);
        $paid = User::factory()->create(['demo_access_expires_at' => now()->subDay()]);
        $refunded = User::factory()->create();
        $expired = User::factory()->create();
        $upcoming = User::factory()->create();
        foreach ([$paid, $refunded, $expired] as $index => $member) {
            $payment = $member->payments()->create(['order_id' => 'INS-'.$index, 'amount' => 29000, 'status' => $member->is($refunded) ? 'refunded' : 'paid']);
            $member->subscriptions()->create(['payment_id' => $payment->id, 'starts_at' => now()->subDays(30), 'expires_at' => $member->is($expired) ? now()->subDay() : now()->addDay()]);
        }
        $payment = $upcoming->payments()->create(['order_id' => 'INS-upcoming', 'amount' => 29000, 'status' => 'paid']);
        $upcoming->subscriptions()->create(['payment_id' => $payment->id, 'starts_at' => now()->addDay(), 'expires_at' => now()->addDays(30)]);

        $response = $this->actingAs($admin)->get(route('admin.members'))->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee($test->password)->assertSee('Akun Pembaca');
        $html = $response->getContent();
        $this->assertMatchesRegularExpression('~&lt;script&gt;alert\(1\)&lt;/script&gt;(?:(?!</tr>).)*<td>Aktif</td>\s*<td>Tidak aktif</td>~s', $html);
        $this->assertMatchesRegularExpression('~'.preg_quote($paid->email, '~').'(?:(?!</tr>).)*<td>Tidak aktif</td>\s*<td>Aktif</td>~s', $html);
        foreach ([$refunded, $expired, $upcoming] as $member) {
            $this->assertMatchesRegularExpression('~'.preg_quote($member->email, '~').'(?:(?!</tr>).)*<td>Tidak aktif</td>\s*<td>Tidak aktif</td>~s', $html);
        }
    }

    public function test_payments_show_transaction_details_without_checkout_tokens(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $owner = User::factory()->create(['email' => 'owner@example.test']);
        $owner->payments()->create(['order_id' => '<script>order</script>', 'amount' => 29000, 'status' => 'paid', 'paid_at' => now(), 'checkout_url' => 'https://secret.invalid/checkout-token']);

        $this->actingAs($admin)->get(route('admin.payments'))->assertOk()
            ->assertSee('Riwayat Transaksi')->assertSee('owner@example.test')
            ->assertSee('&lt;script&gt;order&lt;/script&gt;', false)->assertDontSee('<script>order</script>', false)
            ->assertSee('Rp29.000')->assertSee('Dibayar')->assertSee('Periksa di Midtrans')
            ->assertDontSee('secret.invalid')->assertDontSee('checkout-token')->assertDontSee($owner->password)
            ->assertDontSee('Create Invoice')->assertDontSee('Export');
    }

    public function test_newsletter_displays_stored_normalized_email_without_sending_controls(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        NewsletterSubscriber::create(['email' => 'lower@example.test']);
        NewsletterSubscriber::create(['email' => '<script>@example.test']);

        $this->actingAs($admin)->get(route('admin.newsletter'))->assertOk()
            ->assertSee('lower@example.test')->assertSee('&lt;script&gt;@example.test', false)
            ->assertDontSee('<script>@example.test', false)->assertSee('Halaman ini tidak mengirim email.')
            ->assertDontSee('Send newsletter')->assertSee('Daftar Pelanggan Buletin');
    }

    public function test_each_list_is_database_paginated(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        User::factory()->count(21)->create();
        $owner = User::factory()->create();
        for ($index = 1; $index <= 21; $index++) {
            $owner->payments()->create(['order_id' => 'INS-page-'.$index, 'amount' => 29000, 'status' => 'pending']);
            NewsletterSubscriber::create(['email' => 'page'.$index.'@example.test']);
        }

        $this->actingAs($admin);
        foreach (['admin.members' => ['members', 'name'], 'admin.payments' => ['payments', 'order_id'], 'admin.newsletter' => ['subscribers', 'email']] as $route => [$variable, $column]) {
            $first = $this->get(route($route))->assertOk()->assertViewHas($variable, fn ($page) => $page->count() === 20 && $page->hasMorePages());
            $second = $this->get(route($route, ['page' => 2]))->assertOk()->assertViewHas($variable, fn ($page) => $page->count() > 0 && ! $page->hasMorePages());
            $this->assertNotSame($first->viewData($variable)->first()->{$column}, $second->viewData($variable)->first()->{$column});
        }
    }
}
