<?php

namespace Tests\Feature;

use Tests\TestCase;

class BrandingTest extends TestCase
{
    public function test_public_branding_uses_bounded_original_logos(): void
    {
        $html = (string) $this->withViewErrors([])->view('landing.layout.app');

        $this->assertStringContainsString('<title>Indonesia News Special | Berita Terkini Indonesia</title>', $html);
        $this->assertSame(3, substr_count($html, 'title="Indonesia News Special"'));
        $this->assertStringContainsString('Berita Terkini Indonesia', $html);
        $this->assertStringNotContainsString('AZ News', $html);
        $this->assertStringContainsString('img/logo/logo.png', $html);
        $this->assertStringContainsString('img/logo/logo2_footer.png', $html);

        $css = file_get_contents(public_path('news-assets/assets/css/charcoal.css'));
        $this->assertStringContainsString('.header-mid .logo img{max-width:155px;max-height:52px;', $css);
        $this->assertStringContainsString('.footer-logo img{max-width:150px;max-height:50px;', $css);
        $this->assertStringContainsString('.footer-logo a{font-size:2rem;color:#fff}', $css);
    }

    public function test_admin_branding_is_rendered_without_template_wordmark(): void
    {
        $html = $this->get(route('login'))->assertOk()->getContent();

        $this->assertStringContainsString('<title>Login | Indonesia News Special</title>', $html);
        $this->assertStringContainsString('indonews-special-editorial-masthead.png', $html);
        $this->assertFileExists(public_path('news-assets/assets/img/logo/indonews-special-editorial-masthead.png'));
        $this->assertStringNotContainsString('Jampack.svg', $html);
        $this->assertStringNotContainsString('AZ News', $html);
        $this->assertStringContainsString('jampack-assets/dist/css/charcoal.css', $html);

        $register = $this->get(route('register'))->assertOk()->getContent();
        $this->assertStringContainsString('indonews-special-editorial-masthead.png', $register);

        $sidebar = (string) $this->view('admin.layout.sidebar');
        $this->assertStringContainsString('class="brand-img">INS</span>', $sidebar);
        $this->assertStringNotContainsString('Jampack.svg', $sidebar);

        $head = (string) $this->view('admin.layout.head');
        $this->assertStringContainsString('<title>Kelola Berita | Indonesia News Special</title>', $head);
        $this->assertStringNotContainsString('AZ News', $head);

        $css = file_get_contents(public_path('jampack-assets/dist/css/charcoal.css'));
        $this->assertStringContainsString('max-width:100%;max-height:40px;width:auto;height:auto', $css);
    }

    public function test_footer_has_four_functional_columns_without_dead_links(): void
    {
        $html = (string) $this->withViewErrors([])->view('landing.layout.footer');

        $this->assertSame(4, substr_count($html, 'col-xl-3'));
        $this->assertStringContainsString(route('home'), $html);
        $this->assertStringContainsString(route('latest_news'), $html);
        $this->assertStringContainsString(route('subscribe.show'), $html);
        $this->assertStringNotContainsString('href="#"', $html);
    }
}
