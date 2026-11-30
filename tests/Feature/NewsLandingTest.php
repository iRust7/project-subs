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

        foreach (['categori', 'latest_news'] as $page) {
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

    public function test_empty_pages_keep_their_existing_layout_and_latest_news_teaser(): void
    {
        Post::factory()->create(['title' => 'Unpublished Secret', 'published' => false]);

        $this->get(route('categori'))->assertOk()->assertSee('Kabar Terbaru')->assertSee('Belum ada kabar terbaru.')
            ->assertSee('Contoh: Gaya Hidup')->assertDontSee('Unpublished Secret');
        $this->get(route('latest_news'))->assertOk()->assertSee('Para Ibu Hadir di Luar Angkasa')
            ->assertDontSee('Unpublished Secret');
    }
}
