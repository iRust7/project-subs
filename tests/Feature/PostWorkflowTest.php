<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PostWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_posts_and_login_is_not_a_redirect_loop(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Masuk ke akun Anda')
            ->assertSee('bacaan tersimpan')->assertSee('artikel Eksklusif INS')->assertDontSee('TEST');
        $this->get(route('admin.index'))->assertRedirect(route('login'));
        $this->get(route('admin.posts.create'))->assertRedirect(route('login'));
        $this->post(route('admin.posts.store'), [])->assertRedirect(route('login'));
        $this->put('/admin/posts/1', [])->assertRedirect(route('login'));
        $this->delete('/admin/posts/1')->assertRedirect(route('login'));
        $this->get('/register')->assertOk()->assertSee('Daftar akun pembaca')
            ->assertSee('Pendaftaran tidak mengaktifkan akses artikel Eksklusif.')->assertDontSee('TEST');
    }

    public function test_nonadmin_cannot_log_in_to_admin_or_access_any_crud_route(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);
        $post = Post::factory()->create();
        $this->assertFalse($user->fresh()->is_admin);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'secret-pass'])
            ->assertRedirect(route('subscribe.show'));
        $this->assertAuthenticatedAs($user);

        $this->actingAs($user);
        $this->get(route('admin.index'))->assertForbidden();
        $this->get(route('admin.posts.create'))->assertForbidden();
        $this->get(route('admin.posts.edit', $post))->assertForbidden();
        $this->post(route('admin.posts.store'), [])->assertForbidden();
        $this->put(route('admin.posts.update', $post), [])->assertForbidden();
        $this->delete(route('admin.posts.destroy', $post))->assertForbidden();
    }

    public function test_admin_can_log_in_manage_posts_and_log_out(): void
    {
        $admin = User::factory()->create(['password' => 'secret-pass']);
        DB::table('users')->where('id', $admin->id)->update(['is_admin' => true]);

        $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'secret-pass'])
            ->assertRedirect(route('admin.index'));
        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.index'))->assertOk()->assertSee('Tulis Artikel');
        $this->get(route('admin.posts.create'))->assertOk()->assertSee('Permalink');
        $this->post(route('admin.posts.store'), ['title' => 'First Article', 'slug' => 'first-article', 'body' => 'Article text', 'published' => '1'])
            ->assertRedirect(route('admin.index'));
        $post = Post::firstOrFail();
        $this->get(route('admin.index'))->assertOk()->assertSee('First Article');
        $this->get(route('admin.posts.edit', $post))->assertOk()->assertSee('First Article');
        $this->put(route('admin.posts.update', $post), ['title' => 'Updated Article', 'slug' => 'updated-article', 'body' => 'New text', 'published' => '0'])
            ->assertRedirect(route('admin.index'));
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'slug' => 'updated-article', 'published' => false]);
        $this->delete(route('admin.posts.destroy', $post))->assertRedirect(route('admin.index'));
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get(route('admin.index'))->assertRedirect(route('login'));
    }

    public function test_only_published_posts_are_visible_and_all_user_content_is_escaped(): void
    {
        $published = Post::factory()->create(['title' => '<script>alert(1)</script>', 'slug' => 'visible', 'body' => '<img src=x onerror=alert(1)>', 'published' => true]);
        $draft = Post::factory()->create(['title' => 'Private Draft Secret', 'slug' => 'private-draft', 'published' => false]);

        $this->get(route('home'))->assertOk()->assertSee($published->title)->assertDontSee($published->title, false)->assertDontSee($draft->title);
        $this->get(route('articles.show', $published->slug))->assertOk()->assertSee($published->body)->assertDontSee($published->body, false);
        $this->get(route('articles.show', $draft->slug))->assertNotFound();
        $this->get(route('articles.show', 'missing'))->assertNotFound();
    }

    public function test_admin_validation_rejects_duplicate_and_invalid_slugs_and_missing_body(): void
    {
        $admin = User::factory()->create();
        DB::table('users')->where('id', $admin->id)->update(['is_admin' => true]);
        $post = Post::factory()->create(['slug' => 'used-slug']);

        $this->actingAs($admin->fresh())->post(route('admin.posts.store'), ['title' => 'Test', 'slug' => 'used-slug', 'body' => 'Text', 'published' => 1])->assertSessionHasErrors('slug');
        $this->post(route('admin.posts.store'), ['title' => 'Test', 'slug' => '../invalid', 'body' => 'Text', 'published' => 1])->assertSessionHasErrors('slug');
        $this->put(route('admin.posts.update', $post), ['title' => 'Test', 'slug' => 'used-slug', 'body' => '', 'published' => 1])->assertSessionHasErrors('body');
        $this->assertDatabaseCount('posts', 1);
    }

    public function test_login_is_throttled(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), ['email' => 'nobody@example.com', 'password' => 'bad'])->assertRedirect();
        }

        $this->post(route('login.store'), ['email' => 'nobody@example.com', 'password' => 'bad'])->assertStatus(429);
    }
}
