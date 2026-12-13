<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipPagesUxTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_real_navigation_and_responsive_subscription_checkout(): void
    {
        $response = $this->get(route('subscribe.show'))->assertOk()
            ->assertSee('Berita Terkini Indonesia')
            ->assertSee(now()->locale('id')->translatedFormat('l, d F Y'))
            ->assertSee('col-lg-8 col-md-7')
            ->assertSee('col-lg-4 col-md-5')
            ->assertSee('single-defination')
            ->assertSee('Ringkasan pesanan')
            ->assertSee('Rp29.000')
            ->assertSee('Masuk untuk checkout')
            ->assertSee(route('register'))
            ->assertDontSee('action="'.route('membership.checkout').'"', false)
            ->assertDontSee('Selasa, 18 Juni 2019')
            ->assertDontSee('34ºc')
            ->assertDontSee(route('admin.index'));

        $this->assertSame(3, substr_count($response->getContent(), 'class="single-defination"'));
        $this->assertStringNotContainsString('href="#"', explode('</header>', $response->getContent())[0]);
        $this->get(route('membership.account'))->assertRedirect(route('login'));
    }

    public function test_reader_sees_escaped_identity_and_post_only_account_actions(): void
    {
        $reader = User::factory()->create(['name' => '<script>alert(1)</script>']);
        $response = $this->actingAs($reader)->get(route('subscribe.show'))->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('action="'.route('membership.checkout').'"', false)
            ->assertSee('action="'.route('subscribe.activate').'"', false)
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('Aktifkan akses pengenalan tanpa biaya')
            ->assertDontSee(route('admin.index'));

        $this->assertStringNotContainsString('href="#"', explode('</header>', $response->getContent())[0]);
        $this->assertSame(4, substr_count($response->getContent(), 'method="POST"'));
        $this->get(route('membership.account'))->assertOk()
            ->assertSee('Manfaat INS Premium')
            ->assertSee('Belum ada pesanan.')
            ->assertSee('Belum ada akses artikel Eksklusif INS aktif.')
            ->assertSee('col-lg-8 col-md-7')
            ->assertDontSee(route('admin.index'));
    }

    public function test_order_statuses_never_offer_checkout_after_confirmation_or_refund(): void
    {
        $reader = User::factory()->create();
        $url = 'https://app.sandbox.midtrans.com/snap/v2/vtweb/test';
        $payment = $reader->payments()->create(['order_id' => '<script>order</script>', 'amount' => 29000, 'status' => 'pending', 'checkout_url' => $url]);

        $this->actingAs($reader)->get(route('membership.payment', $payment))->assertOk()
            ->assertSee('Menunggu konfirmasi pembayaran')
            ->assertSee('Buka checkout Midtrans')
            ->assertSee('href="'.$url.'"', false)
            ->assertSee('action="'.route('membership.refresh', $payment).'"', false)
            ->assertSee('&lt;script&gt;order&lt;/script&gt;', false)
            ->assertDontSee('<script>order</script>', false);

        $payment->update(['status' => 'paid', 'paid_at' => now()]);
        $this->get(route('membership.payment', $payment))->assertOk()
            ->assertSee('Pesanan dikonfirmasi oleh Midtrans')
            ->assertDontSee('Buka checkout Midtrans')
            ->assertDontSee('href="'.$url.'"', false);

        $payment->update(['status' => 'refunded']);
        $this->get(route('membership.payment', $payment))->assertOk()
            ->assertSee('Akses dari pesanan ini dicabut')
            ->assertDontSee('Buka checkout Midtrans');

        $this->get(route('membership.account'))->assertOk()
            ->assertSee('Dikembalikan — akses dari pesanan ini dicabut')
            ->assertSee(route('membership.payment', $payment))
            ->assertDontSee('<script>order</script>', false);
    }

    public function test_admin_navigation_is_visible_only_to_authorized_readers(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get(route('subscribe.show'))->assertOk()
            ->assertSee('href="'.route('admin.index').'"', false);

        $this->get(route('admin.index'))->assertOk();
    }

    public function test_locked_account_shows_safe_exclusive_post_details_without_links_or_bodies(): void
    {
        $reader = User::factory()->create();
        $post = Post::factory()->create([
            'title' => '<script>alert(1)</script>',
            'body' => 'PRIVATE MEMBERSHIP BODY',
            'premium' => true,
            'published' => true,
        ]);

        $response = $this->actingAs($reader)->get(route('membership.account'))->assertOk()
            ->assertSee('Pilihan Eksklusif INS')
            ->assertSee('Eksklusif INS')
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('PRIVATE MEMBERSHIP BODY')
            ->assertDontSee(route('articles.show', $post->slug))
            ->assertSee(route('subscribe.show'));

        $this->assertArrayNotHasKey('body', $response->viewData('exclusivePosts')->first()->getAttributes());
        $this->get(route('articles.show', $post->slug))->assertOk()->assertDontSee('PRIVATE MEMBERSHIP BODY');
    }

    public function test_active_account_links_to_exclusive_articles(): void
    {
        $reader = User::factory()->create([
            'demo_access_activated_at' => now(),
            'demo_access_expires_at' => now()->addDay(),
        ]);
        $post = Post::factory()->create(['premium' => true, 'published' => true]);

        $this->actingAs($reader)->get(route('membership.account'))->assertOk()
            ->assertSee('Akses aktif')
            ->assertSee(route('articles.show', $post->slug));
    }

    public function test_account_shows_neutral_message_when_no_exclusive_posts_exist(): void
    {
        $reader = User::factory()->create();

        $this->actingAs($reader)->get(route('membership.account'))->assertOk()
            ->assertSee('Belum ada artikel Eksklusif INS untuk ditampilkan.');
    }
}
