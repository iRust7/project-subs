<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class TemplatePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_static_get_routes_use_the_expected_controllers(): void
    {
        foreach ([
            'home' => ['/', HomeController::class, 'index'],
            'categori' => ['categori', NewsController::class, 'category'],
            'about' => ['about', PageController::class, 'about'],
            'latest_news' => ['latest_news', NewsController::class, 'latest'],
            'contact' => ['contact', PageController::class, 'contact'],
            'elements' => ['elements', PageController::class, 'elements'],
            'blog' => ['blog', BlogController::class, 'index'],
            'single-blog' => ['single-blog', BlogController::class, 'show'],
            'details' => ['details', NewsController::class, 'details'],
            'admin.index' => ['admin', DashboardController::class, 'index'],
        ] as $name => [$uri, $controller, $method]) {
            $route = Route::getRoutes()->getByName($name);

            $this->assertNotNull($route, $name);
            $this->assertSame($uri, $route->uri(), $name);
            $this->assertSame(['GET', 'HEAD'], $route->methods(), $name);
            $this->assertSame($controller.'@'.$method, $route->getActionName(), $name);
        }
    }

    public function test_template_pages_render_their_own_content_with_valid_local_assets_and_routes(): void
    {
        foreach ([
            'home' => 'Sedang Tren',
            'categori' => 'Kabar Terbaru',
            'about' => 'Tentang Kami',
            'latest_news' => 'Para Ibu Hadir di Luar Angkasa',
            'contact' => 'Hubungi Kami',
            'elements' => 'Contoh Teks',
            'blog' => 'Google Menandatangani Kesepakatan untuk Kantor Baru 35 Lantai',
            'single-blog' => 'Teks demo tentang ikan, hewan, dan lautan',
            'details' => 'Para Ibu di Luar Angkasa',
        ] as $name => $content) {
            $response = $this->get(route($name));
            $response->assertOk()->assertSee($content);
            $html = $response->getContent();

            $this->assertSame(1, substr_count($html, '<header>'), $name);
            $this->assertSame(1, substr_count($html, '<footer>'), $name);
            $this->assertDoesNotMatchRegularExpression('~(?:href|action)="[^"]*\.html(?:["?#])~', $html, $name);
            $this->assertDoesNotMatchRegularExpression('~(?:src|href)="(?:\./)?assets/~', $html, $name);
            $this->assertStringNotContainsString('contact_process.php', $html, $name);
            $this->assertStringNotContainsString('list-manage.com/subscribe', $html, $name);
            $this->assertStringNotContainsString('news-assets/assets/js/contact.js', $html, $name);
            $this->assertStringContainsString('href="'.asset('news-assets/assets/css/style.css').'"', $html, $name);
            $this->assertStringContainsString('href="'.asset('news-assets/assets/css/charcoal.css').'"', $html, $name);
            $this->assertLessThan(strpos($html, 'news-assets/assets/css/charcoal.css'), strpos($html, 'news-assets/assets/css/style.css'), $name);
            $this->assertStringContainsString('src="'.asset('news-assets/assets/js/main.js').'"', $html, $name);

            if ($name !== 'home') {
                $this->assertStringContainsString('href="'.asset('news-assets/assets/css/responsive.css').'"', $html, $name);
            }

            foreach (['home', 'categori', 'about', 'latest_news', 'contact', 'blog', 'single-blog', 'details'] as $link) {
                $this->assertStringContainsString('href="'.route($link).'"', $html, $name.' -> '.$link);
            }

            preg_match_all('~(?:src|href)="[^"?#]*/(news-assets/assets/[^"?#]+)"~', $html, $matches);
            $this->assertNotEmpty($matches[1], $name);
            foreach (array_unique($matches[1]) as $path) {
                $this->assertFileExists(public_path($path), $name.': '.$path);
            }
        }
    }

    public function test_demo_forms_have_no_live_submission(): void
    {
        foreach (['contact', 'details', 'latest_news', 'single-blog', 'blog'] as $name) {
            $html = $this->get(route($name))->assertOk()->getContent();
            $this->assertMatchesRegularExpression('/<button[^>]*\bdisabled\b[^>]*>(?:Kirim|Berlangganan)/', $html, $name);
            $this->assertStringNotContainsString('contact_process.php', $html, $name);
        }

        $this->get(route('contact'))->assertSee('Peta tidak tersedia', false)->assertDontSee('maps.googleapis.com');
    }
}
