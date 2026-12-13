<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class RawNewsSeeder extends Seeder
{
    public function run(): void
    {
        $root = base_path('templates/raw-resource');
        $source = File::get($root.'/IndoNewsSpecial_Berita.md');
        if (! preg_match('/^---\R(.*?)^---\h*\R(.*)\z/ms', $source, $document)) {
            throw new RuntimeException('IndoNewsSpecial article front matter is missing.');
        }

        preg_match_all('/^### ([^\r\n]+)\R(?:(?!^#{2,3} ).)*?^<!-- article: ([a-z0-9-]+) -->\R(.*?)^<!-- \/article -->/ms', $document[2], $blocks, PREG_SET_ORDER);
        $content = [];
        foreach ($blocks as [, $title, $slug, $body]) {
            if (isset($content[$slug])) {
                throw new RuntimeException('Duplicate article block: '.$slug);
            }
            $content[$slug] = ['title' => trim($title), 'body' => trim($body)];
        }

        $posts = [];
        $images = [];
        // Read the scalar fields used by posts; the source also contains editorial metadata.
        $records = preg_split('/^- title: /m', $document[1]);
        array_shift($records);
        foreach ($records as $record) {
            preg_match_all('/^  (slug|category|is_premium|cover_image): ([^\r\n]+)$/m', str_replace("\r\n", "\n", $record), $fields, PREG_SET_ORDER);
            $metadata = array_column($fields, 2, 1);
            $slug = $metadata['slug'] ?? '';
            $category = $metadata['category'] ?? '';
            $premium = $metadata['is_premium'] ?? '';
            if (empty($content[$slug]['body']) || isset($posts[$slug]) || ! isset(Post::CATEGORIES[$category])
                || ! in_array($premium, ['true', 'false'], true)
                || ! preg_match('~^assets/berita/([a-z0-9][a-z0-9-]*\.jpe?g)$~i', $metadata['cover_image'] ?? '', $cover)) {
                throw new RuntimeException('Invalid article metadata or body: '.$slug);
            }

            preg_match_all('~^!\[[^\r\n]*\]\(assets/berita/([a-z0-9][a-z0-9-]*\.jpe?g)\)\h*$~mi', str_replace("\r\n", "\n", $content[$slug]['body']), $inline);
            $images = array_merge($images, [$cover[1]], $inline[1]);
            $posts[$slug] = $content[$slug] + [
                'category' => $category,
                'image' => Post::ARTICLE_IMAGE_DIRECTORY.$cover[1],
                'premium' => $premium === 'true',
                'published' => true,
            ];
        }

        if ($posts === [] || count($posts) !== count($content)) {
            throw new RuntimeException('Article metadata and body blocks do not match.');
        }

        $sourceImages = $root.'/IndoNewsSpecial_Gambar_Berita/assets/berita/';
        $publicImages = public_path(Post::ARTICLE_IMAGE_DIRECTORY);
        $images = array_unique($images);
        foreach ($images as $filename) {
            if (! is_file($sourceImages.$filename)) {
                throw new RuntimeException('Article image not found: '.$filename);
            }
        }

        File::ensureDirectoryExists($publicImages);
        foreach ($images as $filename) {
            if (! File::copy($sourceImages.$filename, $publicImages.$filename)) {
                throw new RuntimeException('Could not copy article image: '.$filename);
            }
        }

        $retiredCount = DB::transaction(function () use ($posts): int {
            foreach ($posts as $slug => $post) {
                Post::firstOrCreate(['slug' => $slug], $post);
            }

            $previousImport = [
                '01-toko-ipul-brilink.jpg',
                '02-pakistan-arab-saudi.jpg',
                '03-mardani-pemilihan-cawapres.jpg',
                '04-binance-tokenisasi-saham.jpg',
                '05-kecelakaan-tol-jagorawi.jpg',
            ];

            return Post::where('published', true)->whereIn('image', array_map(
                fn (string $filename): string => Post::ARTICLE_IMAGE_DIRECTORY.$filename,
                $previousImport,
            ))->update(['published' => false]);
        });

        $this->command?->info(count($posts).' source articles checked, '.count($images).' images copied, '.$retiredCount.' previous seed articles unpublished.');
    }
}
