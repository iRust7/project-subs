<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SubscriptionAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_reader_registration_validates_and_never_assigns_admin_or_access(): void
    {
        $data = ['name' => 'Pembaca', 'email' => 'reader@example.com', 'password' => 'strongpass123', 'password_confirmation' => 'strongpass123', 'is_admin' => true, 'demo_access_activated_at' => now()];
        $this->post(route('register.store'), array_replace($data, ['password_confirmation' => 'wrong']))->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
        $this->post(route('register.store'), $data)->assertRedirect(route('subscribe.show'));
        $user = User::firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertFalse($user->is_admin);
        $this->assertNull($user->demo_access_activated_at);
        $this->assertTrue(Hash::check('strongpass123', $user->password));
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'strongpass123'])->assertRedirect(route('subscribe.show'));
        $this->get(route('admin.index'))->assertForbidden();
        $this->post(route('register.store'), $data)->assertRedirect();
        $this->post(route('logout'));
        $this->post(route('register.store'), $data)->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_activation_is_visible_one_time_and_never_accepts_payment_details(): void
    {
        $this->get(route('subscribe.show'))->assertOk()->assertSee('Rp29.000')->assertSee('Masuk untuk checkout')->assertSee(route('register'));
        $this->post(route('subscribe.activate'))->assertRedirect(route('login'));
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('subscribe.show'))->assertSee('Aktifkan akses pengenalan tanpa biaya')->assertSee('name="_token"', false)->assertSee('value="qris"', false)->assertSee('value="ewallet"', false)->assertSee('value="bank"', false);
        $this->post(route('subscribe.activate'), ['price' => 0, 'plan' => 'forever', 'payment' => 'bank', 'card' => 'secret'])->assertRedirect(route('subscribe.show'))->assertSessionHasErrors('activation');
        $this->assertNull($user->fresh()->demo_access_activated_at);
        $this->post(route('subscribe.activate'))->assertRedirect(route('subscribe.show'))->assertSessionHas('status', 'Akses uji coba diaktifkan — tidak ada pembayaran atau transaksi.');
        $firstExpiry = $user->fresh()->demo_access_expires_at;
        $this->assertNotNull($user->fresh()->demo_access_activated_at);
        $this->assertEqualsWithDelta(now()->addDays(30)->timestamp, $firstExpiry->timestamp, 3);
        $this->get(route('subscribe.show'))->assertDontSee('Aktifkan akses pengenalan tanpa biaya')->assertSee('Akses pengenalan aktif sampai');
        $this->post(route('subscribe.activate'))->assertSessionHas('status', 'Akses uji coba sudah pernah diaktifkan; tidak dapat diulang atau diperpanjang.');
        $this->assertEquals($firstExpiry, $user->fresh()->demo_access_expires_at);
        $this->get(route('subscribe.activate'))->assertStatus(405);
        $this->post(route('subscribe.show'))->assertStatus(405);
        $this->post(route('subscribe.activate'), ['_method' => 'PUT'])->assertStatus(405);
    }

    public function test_premium_requires_unexpired_access_even_for_admin_and_newsletter(): void
    {
        $post = Post::factory()->create(['premium' => true, 'published' => true, 'body' => str_repeat('preview ', 30).'PRIVATE END']);
        $free = Post::factory()->create(['premium' => false, 'published' => true, 'body' => 'Public full story']);
        $this->get(route('articles.show', $post->slug))->assertDontSee('PRIVATE END');
        $this->post(route('newsletter.store'), ['email' => 'newsletter@example.com']);
        $this->get(route('articles.show', $post->slug))->assertDontSee('PRIVATE END');
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get(route('articles.show', $post->slug))->assertDontSee('PRIVATE END');
        $reader = User::factory()->create();
        $this->actingAs($reader)->post(route('subscribe.activate'))->assertRedirect();
        $this->get(route('articles.show', $post->slug))->assertSee('PRIVATE END')->assertDontSee('Lihat akses uji coba');
        $this->get(route('articles.show', $free->slug))->assertSee('Public full story');
        $this->travel(30)->days();
        $this->get(route('articles.show', $post->slug))->assertDontSee('PRIVATE END');
        $this->get(route('articles.show', $post->slug))->assertDontSee('PRIVATE END');
        $this->get(route('subscribe.show'))->assertSee('Akses pengenalan berakhir')->assertDontSee('Aktifkan akses pengenalan tanpa biaya');
        $this->post(route('subscribe.activate'))->assertRedirect();
        $this->get(route('articles.show', $post->slug))->assertDontSee('PRIVATE END');
    }
}
