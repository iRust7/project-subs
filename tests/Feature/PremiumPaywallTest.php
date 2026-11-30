<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\RawNewsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PremiumPaywallTest extends TestCase
{
    use RefreshDatabase;

    public function test_premium_article_only_exposes_the_first_180_characters_to_everyone(): void
    {
        $body = str_repeat('A', 179).'é'.'SECRET NEVER SHOWN';
        $post = Post::factory()->create(['body' => $body, 'published' => true, 'premium' => true]);
        $preview = mb_substr($body, 0, 180);

        $this->assertTrue($post->fresh()->premium);
        $this->get(route('articles.show', $post->slug))->assertOk()->assertSee($preview)->assertDontSee('SECRET NEVER SHOWN')->assertSee(route('subscribe.show'))->assertSee('simulasi tanpa pembayaran');

        $user = User::factory()->create();
        $this->actingAs($user)->get(route('articles.show', $post->slug))->assertOk()->assertDontSee('SECRET NEVER SHOWN');
        DB::table('users')->where('id', $user->id)->update(['is_admin' => true]);
        $this->actingAs($user->fresh())->get(route('articles.show', $post->slug))->assertOk()->assertDontSee('SECRET NEVER SHOWN');
        $this->get(route('admin.posts.edit', $post))->assertOk()->assertSee('SECRET NEVER SHOWN');
        $this->get(route('details'))->assertOk()->assertDontSee('SECRET NEVER SHOWN');
    }

    public function test_newsletter_and_public_lists_do_not_expose_premium_body(): void
    {
        $post = Post::factory()->create(['title' => 'Visible premium title', 'body' => str_repeat('Private body ', 16).'SECRET NEVER SHOWN', 'published' => true, 'premium' => true]);

        foreach (['home', 'categori', 'latest_news'] as $route) {
            $this->get(route($route))->assertOk()->assertSee($post->title)->assertDontSee('SECRET NEVER SHOWN');
        }

        $this->from(route('home'))->post(route('newsletter.store'), ['email' => 'reader@example.com'])->assertRedirect(route('home'));
        $this->get(route('articles.show', $post->slug))->assertOk()->assertDontSee('SECRET NEVER SHOWN');
    }

    public function test_short_premium_body_is_never_rendered_in_full(): void
    {
        $post = Post::factory()->create(['body' => 'Short secret', 'published' => true, 'premium' => true]);

        $this->get(route('articles.show', $post->slug))->assertOk()->assertSee('Short secre')->assertDontSee('Short secret');
    }

    public function test_free_articles_and_source_import_remain_free(): void
    {
        $post = Post::factory()->create(['body' => 'Complete free article text', 'published' => true]);

        $this->assertFalse($post->fresh()->premium);
        $this->get(route('articles.show', $post->slug))->assertOk()->assertSee($post->body)->assertDontSee('Lihat akses uji coba');
        $this->seed(RawNewsSeeder::class);
        $this->assertSame(5, Post::where('premium', false)->where('published', true)->where('id', '!=', $post->id)->count());
    }

    public function test_subscribe_is_explanatory_and_does_not_collect_payment(): void
    {
        $this->get(route('subscribe.show'))->assertOk()->assertSee('SIMULASI')->assertSee('newsletter')->assertSee(route('latest_news'));
        $this->post(route('subscribe.show'), ['card' => '1234'])->assertStatus(405);
    }

    public function test_admin_can_set_premium_and_invalid_values_are_rejected(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);
        $data = ['title' => 'Premium story', 'slug' => 'premium-story', 'body' => 'Private article', 'published' => '1', 'premium' => '1'];

        $this->get(route('admin.posts.create'))->assertOk()->assertSee('name="premium"', false)->assertSee('name="_token"', false);
        $this->post(route('admin.posts.store'), $data)->assertRedirect(route('admin.index'));
        $post = Post::where('slug', 'premium-story')->firstOrFail();
        $this->assertTrue($post->premium);
        $this->post(route('admin.posts.store'), array_replace($data, ['slug' => 'invalid-premium', 'premium' => 'maybe']))->assertSessionHasErrors('premium');
        $this->put(route('admin.posts.update', $post), array_replace($data, ['premium' => 'invalid']))->assertSessionHasErrors('premium');
        $this->assertTrue($post->fresh()->premium);
        $this->put(route('admin.posts.update', $post), array_replace($data, ['premium' => '0']))->assertRedirect(route('admin.index'));
        $this->assertFalse($post->fresh()->premium);
    }
}
