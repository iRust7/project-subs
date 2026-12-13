<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\RawNewsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RawNewsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_matches_source_categories_and_access_and_preserves_edits_on_reseed(): void
    {
        $legacy = Post::factory()->create(['image' => Post::ARTICLE_IMAGE_DIRECTORY.'01-toko-ipul-brilink.jpg', 'published' => true]);
        $authored = Post::factory()->create(['published' => true]);

        $this->seed(RawNewsSeeder::class);

        $this->assertSame(31, Post::count());
        $this->assertFalse($legacy->fresh()->published);
        $this->assertTrue($authored->fresh()->published);
        $this->assertSame(5, Post::where('premium', true)->whereNotNull('category')->count());

        foreach (['internasional' => 5, 'lifestyle' => 6, 'travel' => 6, 'fashion' => 6, 'sports' => 6] as $category => $count) {
            $this->assertSame($count, Post::where('category', $category)->where('published', true)->count());
        }

        $travel = Post::where('slug', 'bps-proyeksikan-kunjungan-turis-asing-ke-bali-pada-2026-capai-6-9-juta')->firstOrFail();
        $inline = Post::ARTICLE_IMAGE_DIRECTORY.$travel->slug.'-02.jpeg';
        foreach ([$travel->image, $inline] as $image) {
            $original = base_path('templates/raw-resource/IndoNewsSpecial_Gambar_Berita/assets/berita/'.basename($image));
            $this->assertFileEquals($original, public_path($image));
        }
        $this->get(route('categori', ['category' => 'travel']))->assertOk()->assertSee($travel->title);
        $this->get(route('articles.show', $travel->slug))->assertOk()->assertSee(asset($travel->image))->assertSee(asset($inline));

        $premium = Post::where('slug', 'berkunjung-ke-ecole-duperre-kampus-mode-bergengsi-paris')->firstOrFail();
        $this->get(route('articles.show', $premium->slug))->assertOk()->assertSee('Artikel Eksklusif INS')
            ->assertDontSee('Semua fasilitas dapat digunakan mahasiswa secara gratis')
            ->assertDontSee(asset(Post::ARTICLE_IMAGE_DIRECTORY.$premium->slug.'-02.jpeg'));

        $travel->update(['title' => 'Edited title', 'published' => false]);
        $this->seed(RawNewsSeeder::class);
        $this->assertSame(31, Post::count());
        $this->assertSame('Edited title', $travel->fresh()->title);
        $this->assertFalse($travel->fresh()->published);
    }

    public function test_admin_can_edit_category_without_losing_image_and_article_text_is_escaped(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $post = Post::factory()->create(['category' => 'travel', 'image' => Post::ARTICLE_IMAGE_DIRECTORY.'example.jpeg']);

        $this->actingAs($admin)->put(route('admin.posts.update', $post), [
            'title' => '<script>unsafe</script>', 'slug' => $post->slug,
            'body' => '<img src=x onerror=alert(1)>', 'published' => 1,
            'image' => 'https://example.com/evil.jpg', 'category' => 'fashion',
        ])->assertRedirect(route('admin.index'));

        $this->assertSame('fashion', $post->fresh()->category);
        $this->assertSame($post->image, $post->fresh()->image);
        $this->get(route('articles.show', $post->slug))->assertOk()->assertSee($post->image)
            ->assertSee('<script>unsafe</script>')->assertDontSee('<script>unsafe</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    }
}
