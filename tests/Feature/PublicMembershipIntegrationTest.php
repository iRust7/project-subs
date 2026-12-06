<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicMembershipIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_cards_label_only_premium_posts_and_link_to_articles_without_leaking_bodies(): void
    {
        $premium = Post::factory()->create(['title' => '<script>alert(1)</script>', 'body' => str_repeat('PRIVATE BODY ', 25), 'premium' => true, 'published' => true]);
        $free = Post::factory()->create(['title' => 'Free article', 'premium' => false, 'published' => true]);

        foreach (['home', 'categori', 'latest_news'] as $page) {
            $this->get(route($page))->assertOk()
                ->assertSee('Eksklusif INS')
                ->assertSee(route('articles.show', $premium->slug))
                ->assertSee(route('articles.show', $free->slug))
                ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
                ->assertDontSee('<script>alert(1)</script>', false)
                ->assertDontSee('PRIVATE BODY');
        }

        $this->get(route('articles.show', $free->slug))->assertOk()->assertDontSee('Eksklusif INS');
    }

    public function test_preview_calls_guests_to_log_in_or_register_and_members_to_choose_access(): void
    {
        $post = Post::factory()->create(['title' => '<img src=x onerror=alert(1)>', 'body' => str_repeat('Intro ', 40).'PRIVATE END', 'premium' => true, 'published' => true]);

        $this->get(route('articles.show', $post->slug))->assertOk()
            ->assertSee('Eksklusif INS')->assertSee('Masuk untuk membaca')->assertSee('Daftar pembaca')
            ->assertSee(route('login'))->assertSee(route('register'))
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false)->assertDontSee('PRIVATE END');

        $reader = User::factory()->create();
        $this->actingAs($reader)->get(route('articles.show', $post->slug))->assertOk()
            ->assertSee('Lihat paket dan akses pengenalan')->assertSee(route('subscribe.show'))
            ->assertDontSee('Masuk untuk membaca')->assertDontSee('PRIVATE END');

        $reader->forceFill(['demo_access_activated_at' => now(), 'demo_access_expires_at' => now()->addDays(30)])->save();
        $this->get(route('articles.show', $post->slug))->assertOk()
            ->assertSee('PRIVATE END')->assertSee(route('membership.account'))
            ->assertDontSee('Lihat paket dan akses pengenalan');
    }

    public function test_paid_and_test_periods_are_separate_and_refund_is_not_shown_as_active(): void
    {
        $reader = User::factory()->create(['name' => '<script>bad()</script>', 'demo_access_activated_at' => now()->subDay(), 'demo_access_expires_at' => now()->addDays(29)]);
        $post = Post::factory()->create(['body' => str_repeat('Intro ', 40).'PAID END', 'premium' => true, 'published' => true]);
        $paid = $reader->payments()->create(['order_id' => 'INS-paid', 'amount' => 29000, 'status' => 'paid']);
        $reader->subscriptions()->create(['payment_id' => $paid->id, 'starts_at' => now()->subDay(), 'expires_at' => now()->addDays(29)]);

        $this->actingAs($reader)->get(route('membership.account'))->assertOk()
            ->assertSee('Manfaat INS Premium')->assertSee('Akses pengenalan terpisah: aktif')
            ->assertSee($reader->demo_access_activated_at->format('d M Y H:i'))
            ->assertSee($reader->demo_access_expires_at->format('d M Y H:i'))
            ->assertSee('INS-paid')->assertSee('Aktif')
            ->assertSee('&lt;script&gt;bad()&lt;/script&gt;', false)->assertDontSee('<script>bad()</script>', false);
        $this->get(route('articles.show', $post->slug))->assertSee('PAID END');

        $paid->update(['status' => 'refunded']);
        $this->get(route('membership.account'))->assertOk()
            ->assertSee('Akses dicabut (dikembalikan)')->assertSee('Dikembalikan — akses dari pesanan ini dicabut')
            ->assertSee('Akses artikel Eksklusif INS aktif.');
        $this->get(route('articles.show', $post->slug))->assertSee('PAID END');

        $reader->forceFill(['demo_access_expires_at' => now()->subMinute()])->save();
        $this->get(route('membership.account'))->assertOk()->assertSee('Belum ada akses artikel Eksklusif INS aktif.')
            ->assertSee('Akses pengenalan terpisah: berakhir');
        $this->get(route('articles.show', $post->slug))->assertDontSee('PAID END');
    }

    public function test_paid_access_without_test_access_ends_when_its_payment_is_refunded(): void
    {
        $reader = User::factory()->create();
        $post = Post::factory()->create(['body' => str_repeat('Intro ', 40).'PAID ONLY END', 'premium' => true, 'published' => true]);
        $payment = $reader->payments()->create(['order_id' => 'INS-paid-only', 'amount' => 29000, 'status' => 'paid']);
        $reader->subscriptions()->create(['payment_id' => $payment->id, 'starts_at' => now()->subHour(), 'expires_at' => now()->addDays(30)]);

        $this->actingAs($reader)->get(route('membership.account'))->assertOk()
            ->assertSee('Akses pengenalan belum diaktifkan.')->assertSee('Akses artikel Eksklusif INS aktif.')
            ->assertSee('INS-paid-only')->assertSee(route('membership.payment', $payment));
        $this->get(route('articles.show', $post->slug))->assertSee('PAID ONLY END');

        $payment->update(['status' => 'refunded']);
        $this->get(route('membership.account'))->assertOk()->assertSee('Belum ada akses artikel Eksklusif INS aktif.')
            ->assertSee('Akses dicabut (dikembalikan)');
        $this->get(route('articles.show', $post->slug))->assertDontSee('PAID ONLY END');
    }
}
