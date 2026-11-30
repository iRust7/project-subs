<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_template_and_local_assets(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Sedang Tren')
            ->assertSee('Artikel Terbaru')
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
}
