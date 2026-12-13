<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MembershipPaymentTest extends TestCase
{
    use RefreshDatabase;

    private function notification(Payment $payment, string $status = 'settlement', array $changes = []): array
    {
        $data = array_replace(['order_id' => $payment->order_id, 'status_code' => '200', 'gross_amount' => '29000.00', 'currency' => 'IDR', 'transaction_status' => $status], $changes);
        $data['signature_key'] = hash('sha512', $data['order_id'].$data['status_code'].$data['gross_amount'].'sandbox-test-key');

        return $data;
    }

    public function test_checkout_requires_auth_credentials_and_server_pricing(): void
    {
        config(['services.midtrans.server_key' => null]);
        $this->post(route('membership.checkout'))->assertRedirect(route('login'));
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('membership.checkout'), ['channel' => 'qris'])->assertSessionHasErrors('payment');
        $this->assertDatabaseCount('payments', 0);
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        Http::fake(['app.sandbox.midtrans.com/*' => Http::response(['redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/token'], 201)]);
        $this->post(route('membership.checkout'), ['channel' => 'free'])->assertSessionHasErrors('channel');
        $this->post(route('membership.checkout'), ['channel' => 'qris', 'amount' => 0])->assertSessionHasErrors('payment');
        $this->post(route('membership.checkout'), ['channel' => 'qris'])->assertRedirect();
        $payment = Payment::firstOrFail();
        $this->assertSame(29000, $payment->amount);
        $this->assertSame('pending', $payment->status);
        $this->assertDatabaseCount('subscriptions', 0);
        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Basic '.base64_encode('sandbox-test-key:'))
            && $request['transaction_details']['gross_amount'] === 29000 && $request['transaction_details']['order_id'] === $payment->order_id
            && $request['enabled_payments'] === ['other_qris']);
        $this->get(route('membership.payment', $payment))->assertOk()->assertSee('Jangan gunakan rekening atau dana sungguhan.')->assertSee('Buka checkout');
    }

    public function test_unsafe_checkout_response_never_creates_order_or_redirects(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        $this->actingAs(User::factory()->create());
        foreach (['https://app.sandbox.midtrans.com.evil.test/snap/x', 'http://app.sandbox.midtrans.com/snap/x', 'https://app.sandbox.midtrans.com:444/snap/x', 'https://app.sandbox.midtrans.com@evil.test/snap/x'] as $index => $url) {
            Http::fake(['app.sandbox.midtrans.com/*' => Http::response(['redirect_url' => $url], 201)]);
            $this->post(route('membership.checkout'), ['channel' => 'bank'])->assertSessionHasErrors('payment');
            $this->assertDatabaseCount('payments', $index + 1);
            $this->assertNull(Payment::latest('id')->firstOrFail()->checkout_url);
        }
    }

    public function test_selected_payment_groups_limit_midtrans_methods_without_changing_price(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        $this->actingAs(User::factory()->create());
        Http::fake(['app.sandbox.midtrans.com/*' => Http::response(['redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/token'], 201)]);

        foreach (['ewallet' => ['gopay', 'shopeepay', 'dana', 'ovo'], 'bank' => ['bca_va', 'bni_va', 'bri_va', 'echannel', 'permata_va']] as $channel => $methods) {
            $this->post(route('membership.checkout'), ['channel' => $channel])->assertRedirect();
            Http::assertSent(fn ($request) => $request['enabled_payments'] === $methods);
            $this->assertSame(29000, Payment::latest('id')->firstOrFail()->amount);
        }
    }

    public function test_webhook_rejects_invalid_payload_and_activates_only_verified_payment_once(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        $user = User::factory()->create();
        $payment = $user->payments()->create(['order_id' => 'INS-test-order', 'amount' => 29000, 'status' => 'pending']);
        $post = Post::factory()->create(['premium' => true, 'published' => true, 'body' => str_repeat('Preview ', 30).'SECRET CONTENT']);
        $this->actingAs($user)->get(route('articles.show', $post->slug))->assertDontSee('SECRET CONTENT');
        $invalid = $this->notification($payment);
        $invalid['signature_key'] = str_repeat('0', 128);
        $this->postJson(route('membership.webhook'), $invalid)->assertForbidden();
        foreach ([['gross_amount' => '29001.00'], ['currency' => 'USD'], ['order_id' => 'other'], ['transaction_status' => 'capture', 'fraud_status' => 'challenge'], ['transaction_status' => 'settlement', 'fraud_status' => 'deny'], ['status_code' => '202']] as $changes) {
            $response = $this->postJson(route('membership.webhook'), $this->notification($payment, 'settlement', $changes));
            $this->assertContains($response->status(), [404, 422]);
            $this->assertDatabaseCount('subscriptions', 0);
        }
        $this->postJson(route('membership.webhook'), $this->notification($payment, 'pending'))->assertOk();
        $this->assertDatabaseCount('subscriptions', 0);
        $this->postJson(route('membership.webhook'), $this->notification($payment))->assertOk();
        $this->postJson(route('membership.webhook'), $this->notification($payment))->assertOk();
        $this->postJson(route('membership.webhook'), $this->notification($payment, 'pending'))->assertOk();
        $this->postJson(route('membership.webhook'), $this->notification($payment, 'failure', ['status_code' => '202']))->assertOk();
        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertDatabaseCount('subscriptions', 1);
        $this->actingAs($user)->get(route('articles.show', $post->slug))->assertSee('SECRET CONTENT');
        $this->postJson(route('membership.webhook'), $this->notification($payment, 'refund'))->assertOk();
        $this->assertSame('refunded', $payment->fresh()->status);
        $this->get(route('articles.show', $post->slug))->assertDontSee('SECRET CONTENT');
        $this->postJson(route('membership.webhook'), $this->notification($payment))->assertOk();
        $this->assertSame('refunded', $payment->fresh()->status);
    }

    public function test_owner_refreshes_server_status_and_expiry_revokes_access(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        $owner = User::factory()->create();
        $payment = $owner->payments()->create(['order_id' => 'INS-owner', 'amount' => 29000, 'status' => 'pending']);
        $other = User::factory()->create();
        $this->actingAs($other)->get(route('membership.payment', $payment))->assertForbidden();
        $this->post(route('membership.refresh', $payment))->assertForbidden();
        Http::fake(['api.sandbox.midtrans.com/*' => Http::response($this->notification($payment), 200)]);
        $this->actingAs($owner)->post(route('membership.refresh', $payment))->assertSessionHas('status');
        $this->assertTrue($owner->hasPremiumAccess());
        $this->travel(31)->days();
        $this->assertFalse($owner->hasPremiumAccess());
        $this->get(route('membership.account'))->assertOk()->assertSee('Berakhir')->assertSee('INS-owner');
        Http::assertSent(fn ($request) => $request->url() === 'https://api.sandbox.midtrans.com/v2/INS-owner/status'
            && $request->hasHeader('Authorization', 'Basic '.base64_encode('sandbox-test-key:')));
    }

    public function test_capture_requires_accept_and_refund_does_not_revoke_separate_test_access(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        $user = User::factory()->create(['demo_access_expires_at' => now()->addDays(30)]);
        $payment = $user->payments()->create(['order_id' => 'INS-capture', 'amount' => 29000, 'status' => 'pending']);
        $this->postJson(route('membership.webhook'), $this->notification($payment, 'capture'))->assertUnprocessable();
        $this->postJson(route('membership.webhook'), $this->notification($payment, 'capture', ['fraud_status' => 'accept']))->assertOk();
        $this->postJson(route('membership.webhook'), $this->notification($payment, 'partial_refund'))->assertOk();
        $this->assertTrue($user->hasPremiumAccess());
        $this->travel(31)->days();
        $this->assertFalse($user->hasPremiumAccess());
    }

    public function test_new_payment_extends_existing_active_subscription(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        $user = User::factory()->create();
        $first = $user->payments()->create(['order_id' => 'INS-first', 'amount' => 29000, 'status' => 'pending']);
        $second = $user->payments()->create(['order_id' => 'INS-second', 'amount' => 29000, 'status' => 'pending']);
        $this->postJson(route('membership.webhook'), $this->notification($first))->assertOk();
        $this->postJson(route('membership.webhook'), $this->notification($second))->assertOk();
        $this->assertEqualsWithDelta(now()->addDays(60)->timestamp, Carbon::parse($user->subscriptions()->max('expires_at'))->timestamp, 3);
        $this->assertDatabaseCount('subscriptions', 2);
        $this->postJson(route('membership.webhook'), $this->notification($first, 'refund'))->assertOk();
        $this->assertFalse($user->hasPremiumAccess());
        $this->travel(31)->days();
        $this->assertTrue($user->hasPremiumAccess());
    }

    public function test_reversal_denial_revokes_paid_access_but_late_failure_does_not_restore_it(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        $user = User::factory()->create();
        $payment = $user->payments()->create(['order_id' => 'INS-reversal', 'amount' => 29000, 'status' => 'pending']);
        $this->postJson(route('membership.webhook'), $this->notification($payment))->assertOk();
        $this->assertTrue($user->hasPremiumAccess());
        $this->postJson(route('membership.webhook'), $this->notification($payment, 'deny', ['status_code' => '202']))->assertOk();
        $this->assertSame('refunded', $payment->fresh()->status);
        $this->assertFalse($user->hasPremiumAccess());
        $this->postJson(route('membership.webhook'), $this->notification($payment))->assertOk();
        $this->assertFalse($user->hasPremiumAccess());
    }
}
