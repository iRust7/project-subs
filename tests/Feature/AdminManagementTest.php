<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_moderation_blocks_existing_sessions_and_keeps_order_history(): void
    {
        $reader = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $payment = $reader->payments()->create(['order_id' => 'INS-retained', 'status' => 'pending', 'amount' => 29000]);

        $this->actingAs($reader)->patch(route('admin.members.ban', $admin))->assertForbidden();
        $this->actingAs($admin)->patch(route('admin.members.ban', $admin))->assertForbidden();
        $this->patch(route('admin.members.ban', $reader))->assertRedirect();
        $this->actingAs($reader->fresh())->get(route('membership.account'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->post(route('login.store'), ['email' => $reader->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->actingAs($admin)->patch(route('admin.members.unban', $reader))->assertRedirect();
        $this->assertNull($reader->fresh()->banned_at);
        $this->delete(route('admin.members.destroy', $reader))->assertRedirect();
        $this->assertSoftDeleted($reader);
        $this->assertDatabaseHas('payments', ['id' => $payment->id]);
        $this->get(route('admin.payments'))->assertOk()->assertSee($payment->order_id);
    }

    public function test_article_editing_uploads_images_and_public_opens_fill_the_dashboard(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $post = Post::factory()->create(['published' => true]);
        $this->actingAs($admin)->put(route('admin.posts.update', $post), [
            'title' => 'Article with a cover', 'slug' => $post->slug, 'published' => 1,
            'body' => "#### Editorial heading\n\nThis is **bold** and *italic*.",
            'cover_upload' => UploadedFile::fake()->image('cover.jpg'),
            'body_upload' => UploadedFile::fake()->image('body.png'),
        ])->assertRedirect(route('admin.index'));
        $post->refresh();
        Storage::disk('public')->assertExists(substr($post->image, 8));
        Storage::disk('public')->assertExists(substr($post->body_image, 8));
        $this->get(route('articles.show', $post->slug))->assertOk();
        $this->assertSame(0, $post->fresh()->view_count);
        $this->post(route('logout'));
        $this->get(route('articles.show', $post->slug))->assertOk()->assertSee('<strong>bold</strong>', false)
            ->assertSee('<em>italic</em>', false)->assertSee(asset($post->body_image));
        $this->actingAs($admin)->get(route('admin.index'))->assertOk()->assertSee('Artikel paling banyak dibuka')
            ->assertSee('value="1" max="1"', false);
    }

    public function test_only_admin_can_reconcile_a_valid_gateway_status_into_paid(): void
    {
        config(['services.midtrans.server_key' => 'test-key']);
        $reader = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $payment = $reader->payments()->create(['order_id' => 'INS-reconcile', 'status' => 'pending', 'amount' => 29000]);
        Http::preventStrayRequests();
        Http::fake(['api.sandbox.midtrans.com/*' => Http::sequence()->push([
            'order_id' => 'INS-reconcile', 'gross_amount' => '1.00', 'status_code' => '200', 'transaction_status' => 'settlement',
        ])->push([
            'order_id' => 'INS-reconcile', 'gross_amount' => '29000.00', 'status_code' => '200', 'transaction_status' => 'settlement',
        ])]);
        $route = route('admin.payments.refresh', $payment);

        $this->actingAs($reader)->post($route)->assertForbidden();
        $this->actingAs($admin)->post($route, ['status' => 'paid'])->assertSessionHasErrors('payment');
        $this->assertSame('pending', $payment->fresh()->status);
        $this->post($route)->assertSessionHas('status');
        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertDatabaseHas('subscriptions', ['payment_id' => $payment->id, 'user_id' => $reader->id]);
    }

    public function test_editorial_content_generates_unique_permalinks_and_renders_safe_formatting_and_inline_images(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        Post::factory()->create(['slug' => 'liputan-hari-ini']);
        $draft = [
            'title' => 'Liputan Hari Ini', 'published' => 1, 'author_name' => 'Nama Reporter', 'author_role' => 'reporter',
            'body' => "Baca [sumber](https://example.org/news) dan [unsafe](javascript:alert(1)). [warna:danger]Penting[/warna]\n\n[[foto-baru:0]]",
        ];

        $this->actingAs($admin)->post(route('admin.posts.store'), $draft)->assertSessionHasErrors('body');
        $this->post(route('admin.posts.store'), $draft + ['inline_uploads' => [UploadedFile::fake()->image('inline.png')]])
            ->assertRedirect(route('admin.index'));

        $article = Post::where('slug', 'liputan-hari-ini-2')->firstOrFail();
        $uploads = Storage::disk('public')->allFiles('article-uploads');
        $this->assertCount(1, $uploads);
        $this->assertStringNotContainsString('foto-baru', $article->body);

        $this->post(route('logout'));
        $this->get(route('articles.show', $article->slug))->assertOk()
            ->assertSee('Reporter:')->assertSee('Nama Reporter')->assertSee('1 dilihat')
            ->assertSee('href="https://example.org/news"', false)->assertDontSee('href="javascript:', false)
            ->assertSee('<span class="text-danger">Penting</span>', false)
            ->assertSee(asset('storage/'.$uploads[0]))->assertSee('Bagikan artikel');
    }
}
