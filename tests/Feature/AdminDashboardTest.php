<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_protected_jampack_posts_have_local_assets_and_management_actions(): void
    {
        $admin = User::factory()->create();
        DB::table('users')->where('id', $admin->id)->update(['is_admin' => true]);
        $this->actingAs($admin->fresh());
        $html = $this->get(route('admin.index'))
            ->assertOk()
            ->assertSee('Kelola Berita | Indonesia News Special')
            ->assertSee('Create Post')
            ->getContent();

        $this->assertStringContainsString('href="'.route('home').'"', $html);
        $this->assertStringContainsString('href="'.route('admin.index').'"', $html);
        $this->assertStringContainsString('class="blogapp-wrap"', $html);
        $this->assertStringContainsString('id="datable_1"', $html);
        $this->assertStringContainsString('href="'.asset('jampack-assets/dist/css/style.css').'"', $html);
        $this->assertStringContainsString('href="'.asset('jampack-assets/dist/css/charcoal.css').'"', $html);
        $this->assertLessThan(strpos($html, 'jampack-assets/dist/css/charcoal.css'), strpos($html, 'jampack-assets/dist/css/style.css'));
        $this->assertStringNotContainsString('Venix', $html);
        $this->assertStringNotContainsString('admin-assets/', $html);
        $this->assertStringNotContainsString('blog-data.js', preg_replace('/<!--.*?-->/s', '', $html));
        $this->assertDoesNotMatchRegularExpression('~(?:href|action)="[^"]*\.html(?:["?#])~', $html);
        $this->assertDoesNotMatchRegularExpression('~(?:src|href)="(?:\./)?(?:dist|vendors)/~', $html);
        $this->assertStringContainsString('<form', $html);
        $this->assertStringNotContainsString('data-bs-target="#add_new_', $html);
        $this->assertStringContainsString('href="'.route('admin.posts.create').'"', $html);

        preg_match_all('~(?:src|href)="[^"?#]*/(jampack-assets/[^"?#]+)"~', $html, $matches);
        $this->assertNotEmpty($matches[1]);

        foreach (array_unique($matches[1]) as $path) {
            $this->assertFileExists(public_path($path), $path);
        }

        $this->assertFileDoesNotExist(resource_path('views/admin.blade.php'));
        $this->assertFileDoesNotExist(resource_path('views/layouts/admin.blade.php'));
        $this->assertEmpty(glob(resource_path('views/admin/partials/*.blade.php')));

        $stylesheet = file_get_contents(public_path('jampack-assets/dist/css/style.css'));
        preg_match_all('~@import url\((?!https?://)([^)]+)\)~', $stylesheet, $imports);

        foreach ($imports[1] as $import) {
            $this->assertFileExists(public_path('jampack-assets/dist/css/'.$import), $import);
        }
    }

    public function test_admin_navigation_only_appears_for_administrators(): void
    {
        $this->get(route('home'))->assertOk()->assertDontSee('href="'.route('admin.index').'"', false);

        $reader = User::factory()->create();
        $this->actingAs($reader)->get(route('home'))->assertOk()->assertDontSee('href="'.route('admin.index').'"', false);

        DB::table('users')->where('id', $reader->id)->update(['is_admin' => true]);
        $this->actingAs($reader->fresh())->get(route('home'))->assertOk()->assertSee('href="'.route('admin.index').'"', false);
    }
}
