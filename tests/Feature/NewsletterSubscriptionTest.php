<?php

namespace Tests\Feature;

use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class NewsletterSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('web')->group(base_path('routes/newsletter.php'));
        Route::getRoutes()->refreshNameLookups();
    }

    public function test_valid_email_is_normalized_and_persisted(): void
    {
        $this->from('/')->post(route('newsletter.store'), ['email' => '  Reader@Example.COM  '])
            ->assertRedirect('/')->assertSessionHas('newsletter_success');

        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'reader@example.com']);
        $this->assertNotNull(NewsletterSubscriber::firstOrFail()->created_at);
        $this->get('/')->assertOk()->assertSee('Alamat email berhasil didaftarkan.')
            ->assertSee('action="'.route('newsletter.store').'"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_duplicate_email_with_different_case_is_rejected(): void
    {
        NewsletterSubscriber::create(['email' => 'reader@example.com']);

        $this->from('/')->post(route('newsletter.store'), ['email' => 'READER@EXAMPLE.COM'])
            ->assertRedirect('/')->assertSessionHasErrors('email');

        $this->assertDatabaseCount('newsletter_subscribers', 1);
    }

    public function test_missing_invalid_and_oversized_email_are_rejected(): void
    {
        foreach ([[], ['email' => 'not-an-email'], ['email' => str_repeat('a', 250).'@example.com']] as $input) {
            $this->from('/')->post(route('newsletter.store'), $input)
                ->assertRedirect('/')->assertSessionHasErrors('email');
        }

        $this->assertDatabaseCount('newsletter_subscribers', 0);
    }

    public function test_route_throttles_repeated_submissions(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('newsletter.store'), ['email' => 'invalid'])->assertRedirect();
        }

        $this->post(route('newsletter.store'), ['email' => 'invalid'])->assertStatus(429);
    }
}
