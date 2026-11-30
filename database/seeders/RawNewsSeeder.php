<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class RawNewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $source = file_get_contents(base_path('templates/raw-resource/Konten_Berita.md'));

        if ($source === false) {
            throw new RuntimeException('Article source cannot be read.');
        }

        $articles = preg_split('/^## Catatan ekstraksi\s*$/m', $source, 2);
        preg_match_all('/^## ([^\r\n]+)\R(.*?)(?=^---[^\S\r\n]*$|^## |\z)/ms', $articles[0], $sections, PREG_SET_ORDER);

        if (count($sections) !== 5) {
            throw new RuntimeException('Expected five articles in the source.');
        }

        foreach ($sections as $section) {
            if (! preg_match('~^!\[[^\]]*\]\(gambar/([a-zA-Z0-9._-]+)\)\s*$~m', $section[2], $image)) {
                throw new RuntimeException('Article image missing: '.$section[1]);
            }

            $filename = $image[1];
            $sourceImage = base_path('templates/raw-resource/gambar/'.$filename);
            $publicImage = public_path('news-assets/assets/img/articles/'.$filename);

            if (! is_file($sourceImage) || ! is_file($publicImage)) {
                throw new RuntimeException('Article image not available: '.$filename);
            }

            $body = preg_replace('/^\s*\*[^\r\n]*\*\s*\R/', '', substr($section[2], strpos($section[2], $image[0]) + strlen($image[0])));
            $body = trim($body);

            if ($body === '') {
                throw new RuntimeException('Article body missing: '.$section[1]);
            }

            Post::firstOrCreate(['slug' => Str::slug($section[1])], [
                'title' => $section[1],
                'body' => $body,
                'image' => 'news-assets/assets/img/articles/'.$filename,
                'published' => true,
            ]);
        }
    }
}
