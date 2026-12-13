<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_template_and_local_assets(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Sorotan Berita')
            ->assertSee('Artikel Terbaru')
            ->assertSee('Ikuti Kami')
            ->assertSee('Hak cipta &copy;', false)
            ->assertSee('href="'.route('home').'"', false)
            ->assertSee(asset('news-assets/assets/css/style.css'), false)
            ->assertSee(asset('news-assets/assets/js/main.js'), false)
            ->assertSee(asset('news-assets/assets/img/logo/logo.png'), false)
            ->assertDontSee('site.webmanifest');

        $html = $response->getContent();
        $this->assertDoesNotMatchRegularExpression('/href="[^"]+\.html"/', $html);
        preg_match_all('~(?:src|href)="[^"]*/(news-assets/[^"?#]+)"~', $html, $matches);
        $this->assertNotEmpty($matches[1]);

        foreach (array_unique($matches[1]) as $path) {
            $this->assertFileExists(public_path($path));
        }
    }

    public function test_homepage_shows_distinct_news_sections_and_links_to_configured_social_profiles(): void
    {
        config(['services.ins_social.instagram' => 'https://www.instagram.com/ins-example/']);
        $categoryPost = Post::factory()->create(['category' => 'travel', 'published' => true, 'created_at' => now()->subDays(2)]);
        $premiumPost = Post::factory()->create(['premium' => true, 'published' => true, 'created_at' => now()->subDay()]);
        $latestPosts = Post::factory()->count(8)->create(['published' => true]);
        $draft = Post::factory()->create(['published' => false, 'category' => 'fashion', 'premium' => true]);

        $response = $this->get(route('home'))->assertOk()
            ->assertSee('Kabar Terkini')->assertSee('Pilihan per Kategori')->assertSee('Eksklusif INS')
            ->assertSee(route('articles.show', $latestPosts->first()->slug))
            ->assertSee(route('articles.show', $categoryPost->slug))
            ->assertSee(route('articles.show', $premiumPost->slug))
            ->assertDontSee(route('articles.show', $draft->slug))
            ->assertSee('href="https://www.instagram.com/ins-example/"', false)
            ->assertSee('href="#newsletter-form-email"', false);

        $this->assertSame(1, substr_count($response->getContent(), 'href="'.route('articles.show', $categoryPost->slug).'"'));
    }
}
