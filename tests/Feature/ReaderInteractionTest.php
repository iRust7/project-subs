<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReaderInteractionTest extends TestCase
{
    use RefreshDatabase;

    public function test_real_comments_can_be_reported_once_and_removed_from_the_article_by_an_admin(): void
    {
        $post = Post::factory()->create(['published' => true]);
        $other = Post::factory()->create(['published' => true]);
        $author = User::factory()->create();
        $reader = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $article = route('articles.show', $post->slug);
        $this->get($article)->assertOk()->assertSee('Belum ada komentar.');
        $this->post(route('articles.comments.store', $post), ['body' => 'Guest'])->assertRedirect(route('login'));
        $this->actingAs($author)->post(route('articles.comments.store', $post), ['body' => '<script>unsafe</script>'])->assertRedirect();
        $id = DB::table('article_comments')->value('id');
        $report = route('articles.comments.report', [$post, $id]);
        $delete = route('articles.comments.destroy', [$post, $id]);
        $this->post($report)->assertForbidden();

        $this->actingAs($reader)->get($article)->assertSee('<script>unsafe</script>')->assertDontSee('<script>unsafe</script>', false)->assertDontSee('action="'.$delete.'"', false);
        $this->post($report)->assertSessionHas('comment_status', 'Komentar dilaporkan ke redaksi.');
        $this->post($report)->assertSessionHas('comment_status', 'Anda sudah melaporkan komentar ini.');
        $this->assertDatabaseCount('article_comment_reports', 1);
        $this->post(route('articles.comments.report', [$other, $id]))->assertNotFound();
        $this->delete($delete)->assertForbidden();

        $this->actingAs($admin)->get(route('admin.index'))->assertOk()->assertSee('1 laporan')->assertSee('reader-activity-chart');
        $this->get($article)->assertSee('action="'.$delete.'"', false);
        $this->delete($delete)->assertRedirect($article.'#komentar');
        $this->assertDatabaseCount('article_comments', 0);
        $this->assertDatabaseCount('article_comment_reports', 0);
    }

    public function test_reader_can_update_profile_and_image_but_needs_current_password_to_change_email(): void
    {
        Storage::fake('public');
        $reader = User::factory()->create();
        $other = User::factory()->create();
        $account = route('membership.account');
        $update = route('account.update');
        $this->patch($update, ['name' => 'Guest'])->assertRedirect(route('login'));
        $this->actingAs($reader)->get('/membership')->assertRedirect($account);
        $this->patch($update, ['name' => 'Reader', 'email' => $other->email])->assertSessionHasErrors('email');
        $this->patch($update, ['name' => 'Reader', 'email' => 'new@example.com'])->assertSessionHasErrors('current_password');
        $this->assertSame($reader->email, $reader->fresh()->email);

        $this->patch($update, [
            'name' => 'Nama Tampilan', 'email' => 'NEW@example.com', 'current_password' => 'password',
            'profile_image' => UploadedFile::fake()->image('profile.png'), 'is_admin' => true,
        ])->assertRedirect($account);
        $reader->refresh();
        $this->assertSame('new@example.com', $reader->email);
        $this->assertFalse($reader->is_admin);
        Storage::disk('public')->assertExists(substr($reader->profile_image, 8));
        $this->get($account)->assertOk()->assertSee('Akun Saya')->assertSee('Akses INS Premium')->assertSee('Riwayat pesanan')
            ->assertSee('Nama Tampilan')->assertSee(asset($reader->profile_image))->assertDontSee('Akun Membership');
    }
}
