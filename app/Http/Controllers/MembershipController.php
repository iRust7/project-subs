<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Post;
use App\Models\Subscription;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MembershipController extends Controller
{
    private const PRICE = 29000;

    private const CHANNELS = [
        'qris' => ['other_qris'],
        'ewallet' => ['gopay', 'shopeepay', 'dana', 'ovo'],
        'bank' => ['bca_va', 'bni_va', 'bri_va', 'echannel', 'permata_va'],
    ];

    public function account(Request $request): View
    {
        $hasPremiumAccess = $request->user()->hasPremiumAccess();

        return view('landing.membership', [
            'payments' => $request->user()->payments()->latest()->get(),
            'subscriptions' => $request->user()->subscriptions()->with('payment')->latest()->get(),
            'hasPremiumAccess' => $hasPremiumAccess,
            'exclusivePosts' => Post::query()
                ->select(['id', 'title', 'slug', 'image'])
                ->where('published', true)
                ->where('premium', true)
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }

    public function checkout(Request $request): RedirectResponse
    {
        $data = $request->validate(['channel' => ['required', 'in:qris,ewallet,bank']]);
        if ($request->except('_token', 'channel') !== []) {
            return back()->withErrors(['payment' => 'Checkout tidak menerima harga atau parameter tambahan dari browser.']);
        }

        $key = config('services.midtrans.server_key');
        if (! is_string($key) || trim($key) === '') {
            return back()->withErrors(['payment' => 'Checkout belum tersedia. Silakan coba lagi nanti.']);
        }

        $payment = $request->user()->payments()->create([
            'order_id' => 'INS-'.Str::uuid(),
            'amount' => self::PRICE,
            'status' => 'pending',
        ]);

        try {
            $response = Http::withBasicAuth($key, '')->acceptJson()->timeout(10)->withoutRedirecting()
                ->post('https://app.sandbox.midtrans.com/snap/v1/transactions', [
                    'transaction_details' => ['order_id' => $payment->order_id, 'gross_amount' => self::PRICE],
                    'customer_details' => ['first_name' => $request->user()->name, 'email' => $request->user()->email],
                    'item_details' => [['id' => 'ins-premium-30d', 'price' => self::PRICE, 'quantity' => 1, 'name' => 'INS Premium 30 hari']],
                    'enabled_payments' => self::CHANNELS[$data['channel']],
                ]);
        } catch (ConnectionException $exception) {
            return redirect()->route('membership.payment', $payment)
                ->withErrors(['payment' => 'Respons Midtrans tidak diterima. Periksa status pesanan sebelum mencoba checkout baru.']);
        }

        $url = $response->json('redirect_url');
        if (! $response->successful() || ! is_string($url) || ! self::safeCheckoutUrl($url)) {
            return redirect()->route('membership.payment', $payment)
                ->withErrors(['payment' => 'Checkout tidak tersedia. Periksa status pesanan sebelum mencoba lagi.']);
        }

        $payment->update(['checkout_url' => $url]);

        return redirect()->route('membership.payment', $payment);
    }

    public function payment(Request $request, Payment $payment): View
    {
        abort_unless($payment->user_id === $request->user()->id, 403);

        return view('landing.payment', compact('payment'));
    }

    public function refresh(Request $request, Payment $payment): RedirectResponse
    {
        abort_unless($payment->user_id === $request->user()->id, 403);

        return $this->refreshFromGateway($payment);
    }

    public function adminRefresh(Payment $payment): RedirectResponse
    {
        return $this->refreshFromGateway($payment);
    }

    private function refreshFromGateway(Payment $payment): RedirectResponse
    {
        $key = config('services.midtrans.server_key');
        if (! is_string($key) || trim($key) === '') {
            return back()->withErrors(['payment' => 'Layanan pembayaran belum dikonfigurasi.']);
        }

        try {
            $response = Http::withBasicAuth($key, '')->acceptJson()->timeout(10)->withoutRedirecting()
                ->get('https://api.sandbox.midtrans.com/v2/'.rawurlencode($payment->order_id).'/status');
        } catch (ConnectionException $exception) {
            return back()->withErrors(['payment' => 'Status pembayaran belum dapat diperiksa. Coba lagi nanti.']);
        }

        if (! $response->successful() || ! $this->applyStatus($payment, $response->json())) {
            return back()->withErrors(['payment' => 'Status pembayaran belum tersedia atau tidak dapat diverifikasi.']);
        }

        return back()->with('status', 'Status pembayaran diperiksa melalui Midtrans.');
    }

    public function webhook(Request $request): Response
    {
        $data = $request->json()->all();
        $key = config('services.midtrans.server_key');
        if (! is_string($key) || trim($key) === '' || ! is_array($data)
            || ! is_string($data['order_id'] ?? null) || ! is_string($data['status_code'] ?? null)
            || ! is_string($data['gross_amount'] ?? null) || ! is_string($data['signature_key'] ?? null)
            || ! hash_equals(hash('sha512', $data['order_id'].$data['status_code'].$data['gross_amount'].$key), $data['signature_key'])) {
            return response('Invalid signature', 403);
        }

        $payment = Payment::where('order_id', $data['order_id'])->first();
        if (! $payment) {
            return response('Unknown order', 404);
        }

        if (! $this->applyStatus($payment, $data)) {
            return response('Invalid payment status', 422);
        }

        return response('OK');
    }

    private static function safeCheckoutUrl(string $url): bool
    {
        $parts = parse_url($url);

        return is_array($parts) && ($parts['scheme'] ?? null) === 'https'
            && ($parts['host'] ?? null) === 'app.sandbox.midtrans.com'
            && ! isset($parts['port']) && ! isset($parts['user']) && ! isset($parts['pass'])
            && str_starts_with($parts['path'] ?? '', '/snap/');
    }

    private function applyStatus(Payment $payment, mixed $data): bool
    {
        if (! is_array($data) || ($data['order_id'] ?? null) !== $payment->order_id
            || ! is_string($data['status_code'] ?? null) || ! preg_match('/^[0-9]{3}$/D', $data['status_code'])
            || ! is_string($data['gross_amount'] ?? null)
            || ! preg_match('/^[0-9]+(?:\.[0-9]{1,2})?$/D', $data['gross_amount'])
            || (float) $data['gross_amount'] !== (float) $payment->amount
            || (isset($data['currency']) && $data['currency'] !== 'IDR')
            || ! is_string($data['transaction_status'] ?? null)) {
            return false;
        }

        $status = $data['transaction_status'];
        $fraud = $data['fraud_status'] ?? null;
        if ($fraud !== null && ! in_array($fraud, ['accept', 'challenge', 'deny'], true)) {
            return false;
        }

        $next = match ($status) {
            'settlement' => $data['status_code'] === '200' && ! in_array($fraud, ['deny', 'challenge'], true) ? 'paid' : null,
            'capture' => $data['status_code'] === '200' && $fraud === 'accept' ? 'paid' : null,
            'refund', 'partial_refund', 'chargeback', 'partial_chargeback' => $data['status_code'] === '200' ? 'refunded' : null,
            'pending', 'authorize' => 'pending',
            'expire' => 'expired',
            'cancel', 'deny', 'failure' => 'failed',
            default => null,
        };
        if ($next === null) {
            return false;
        }

        DB::transaction(function () use ($payment, $next, $status): void {
            $locked = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            if ($locked->status === 'paid' && $status === 'deny') {
                $next = 'refunded';
            }

            if ($locked->status === $next || $locked->status === 'refunded'
                || ($locked->status === 'paid' && $next !== 'refunded')
                || (in_array($locked->status, ['failed', 'expired'], true) && $next !== 'refunded')
                || ($next === 'refunded' && $locked->status !== 'paid')) {
                return;
            }

            if ($next === 'paid') {
                $start = now();
                $previousEnd = Subscription::where('user_id', $locked->user_id)
                    ->whereHas('payment', fn ($query) => $query->where('status', 'paid'))
                    ->max('expires_at');
                if ($previousEnd && $start->lt($previousEnd)) {
                    $start = Carbon::parse($previousEnd);
                }

                $locked->update(['status' => 'paid', 'paid_at' => now()]);
                Subscription::create(['user_id' => $locked->user_id, 'payment_id' => $locked->id,
                    'starts_at' => $start, 'expires_at' => $start->copy()->addDays(30)]);
            } else {
                $locked->update(['status' => $next]);
            }
        });

        return true;
    }
}
