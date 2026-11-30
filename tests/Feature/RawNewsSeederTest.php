<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\RawNewsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RawNewsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_preserves_source_and_is_idempotent(): void
    {
        $sourcePath = base_path('templates/raw-resource/Konten_Berita.md');
        $sourceHash = hash_file('sha256', $sourcePath);

        $this->seed(RawNewsSeeder::class);
        $this->assertSame(5, Post::count());

        $posts = Post::orderBy('id')->get();
        $filenames = ['01-toko-ipul-brilink.jpg', '02-pakistan-arab-saudi.jpg', '03-mardani-pemilihan-cawapres.jpg', '04-binance-tokenisasi-saham.jpg', '05-kecelakaan-tol-jagorawi.jpg'];
        foreach ($posts as $index => $post) {
            $this->assertTrue($post->published);
            $this->assertSame('news-assets/assets/img/articles/'.$filenames[$index], $post->image);
            $this->assertFileExists(public_path($post->image));
            $this->assertSame(hash_file('sha256', base_path('templates/raw-resource/gambar/'.basename($post->image))), hash_file('sha256', public_path($post->image)));
            $this->assertStringNotContainsString('gambar/', $post->body);
            $this->get(route('articles.show', $post->slug))->assertOk()->assertSee($post->title)->assertSee(asset($post->image));
        }

        $this->assertStringEndsWith('melalui kerja', $posts[0]->body);
        $this->assertStringEndsWith('"Situasi lalin sudah lancar, TKP sudah bersih," kata Jajuli.', $posts[4]->body);
        $this->assertStringContainsString("Fortuner yang sedang melaju kencang di\n\n", $posts[4]->body);
        $paragraph = 'Menurutnya, tokenisasi dapat menjadi salah satu cara untuk mengatasi keterbatasan tersebut. Melalui teknologi blockchain, Richard bilang, aset keuangan dapat direpresentasikan dalam bentuk token digital sehingga berpeluang diperdagangkan dan diakses secara lebih luas.';
        $this->assertSame(2, substr_count($posts[3]->body, $paragraph));
        $this->assertStringNotContainsString('Anggi Muliawati - detikNews', $posts[2]->body);
        $this->assertStringNotContainsString('Catatan ekstraksi', $posts[4]->body);

        $posts[0]->update(['title' => 'Edited title', 'body' => '<script>alert(1)</script>', 'published' => false]);
        $this->seed(RawNewsSeeder::class);
        $this->assertSame(5, Post::count());
        $this->assertSame('Edited title', $posts[0]->fresh()->title);
        $this->assertFalse($posts[0]->fresh()->published);
        $this->get(route('articles.show', $posts[0]->slug))->assertNotFound();
        $this->get(route('articles.show', $posts[1]->slug))->assertOk()->assertSee(asset($posts[1]->image));
        $this->get(route('categori'))->assertOk()->assertSee(asset($posts[1]->image));
        $this->get(route('home'))->assertOk()->assertSee(asset($posts[1]->image));
        $this->assertSame($sourceHash, hash_file('sha256', $sourcePath));
    }

    public function test_admin_edit_keeps_existing_image_and_body_is_escaped(): void
    {
        $this->seed(RawNewsSeeder::class);
        $post = Post::firstOrFail();
        $admin = User::factory()->create();
        DB::table('users')->where('id', $admin->id)->update(['is_admin' => true]);

        $this->actingAs($admin->fresh())->put(route('admin.posts.update', $post), [
            'title' => '<script>unsafe</script>', 'slug' => $post->slug,
            'body' => '<img src=x onerror=alert(1)>', 'published' => 1,
            'image' => 'https://example.com/evil.jpg',
        ])->assertRedirect(route('admin.index'));

        $this->assertSame($post->image, $post->fresh()->image);
        $this->get(route('articles.show', $post->slug))->assertOk()
            ->assertSee($post->image)->assertSee('<script>unsafe</script>')
            ->assertDontSee('<script>unsafe</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    public function test_post_without_image_uses_existing_fallback(): void
    {
        $post = Post::factory()->create(['image' => null, 'published' => true]);

        $this->get(route('articles.show', $post->slug))->assertOk()->assertSee('trending/trending_top.jpg');
        $this->get(route('categori'))->assertOk()->assertSee('news/whatNews1.jpg');
    }
}
