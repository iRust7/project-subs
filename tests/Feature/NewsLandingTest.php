<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsLandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_both_pages_link_only_published_posts_and_escape_titles(): void
    {
        $post = Post::factory()->create(['title' => '<script>alert(1)</script>', 'slug' => 'public-article', 'published' => true]);
        $draft = Post::factory()->create(['title' => 'Private Draft Secret', 'slug' => 'private-article', 'published' => false]);

        foreach (['home', 'categori', 'latest_news', 'blog'] as $page) {
            $this->get(route($page))->assertOk()
                ->assertSee(route('articles.show', $post->slug))
                ->assertSee($post->title)
                ->assertDontSee($post->title, false)
                ->assertDontSee($draft->title)
                ->assertDontSee(route('articles.show', $draft->slug));
        }
    }

    public function test_both_pages_show_only_the_twelve_newest_published_posts(): void
    {
        $posts = collect(range(1, 13))->map(fn (int $number) => Post::factory()->create([
            'title' => "Unique article $number",
            'published' => true,
            'created_at' => now()->subDays(14 - $number),
        ]));

        foreach (['categori', 'latest_news'] as $page) {
            $response = $this->get(route($page))->assertOk()->assertDontSee(route('articles.show', $posts->first()->slug));
            $response->assertSeeInOrder($posts->reverse()->take(12)->pluck('title')->all());
        }
    }

    public function test_empty_lists_do_not_show_template_news(): void
    {
        Post::factory()->create(['title' => 'Unpublished Secret', 'published' => false]);

        foreach (['home', 'categori', 'latest_news', 'blog'] as $page) {
            $this->get(route($page))->assertOk()->assertSee('Belum ada kabar terbaru.')
                ->assertDontSee('Para Ibu Hadir di Luar Angkasa')
                ->assertDontSee('Look of the Year')
                ->assertDontSee('Unpublished Secret');
        }
    }

    public function test_category_filter_paginates_without_mixing_other_categories_or_drafts(): void
    {
        $posts = Post::factory()->count(13)->create(['category' => 'travel', 'published' => true]);
        $unrelated = Post::factory()->create(['category' => 'sports', 'published' => true]);
        $draft = Post::factory()->create(['category' => 'travel', 'published' => false]);

        $next = route('categori', ['category' => 'travel', 'page' => 2]);
        $this->get(route('categori', ['category' => 'travel']))->assertOk()->assertSee($next)
            ->assertSee(route('articles.show', $posts->last()->slug))->assertDontSee(route('articles.show', $unrelated->slug));
        $this->get($next)->assertOk()->assertSee(route('articles.show', $posts->first()->slug))
            ->assertDontSee(route('articles.show', $draft->slug));
        $this->get(route('categori', ['category' => 'unknown']))->assertNotFound();
    }
}
