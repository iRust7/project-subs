@extends('landing.layout.app')

@section('content')
    <main>
        <section class="whats-news-area pt-50 pb-20"><div class="container"><div class="row"><div class="col-lg-8">
            <div class="section-tittle mb-30"><h3>Pesanan INS Premium</h3></div>
            <div class="single-news mb-30"><div class="whats-news-caption">
                <p role="status"><strong>MIDTRANS SANDBOX — transaksi uji coba, bukan pembayaran sungguhan.</strong></p>
                <h4>{{ $payment->order_id }}</h4>
                <p>Rp{{ number_format($payment->amount, 0, ',', '.') }} · Status: <strong>{{ strtoupper($payment->status) }}</strong></p>
                @if ($payment->status === 'pending' && $payment->checkout_url)
                    <p>Checkout dilakukan di Midtrans. Kembali ke halaman ini untuk memeriksa status; redirect dari browser tidak mengaktifkan akses.</p>
                    <a href="{{ $payment->checkout_url }}" class="boxed-btn" rel="noopener noreferrer">Buka checkout SANDBOX</a>
                @endif
                @if ($payment->status === 'paid' && $payment->paid_at)
                    <p>Konfirmasi pembayaran SANDBOX: {{ $payment->paid_at->format('d M Y H:i') }}.</p>
                @endif
                @if (session('status')) <p role="status">{{ session('status') }}</p> @endif
                @error('payment') <p role="alert">{{ $message }}</p> @enderror
                <form method="POST" action="{{ route('membership.refresh', $payment) }}">@csrf
                    <button type="submit" class="boxed-btn">Periksa status di Midtrans</button>
                </form>
                <a href="{{ route('membership.account') }}" class="boxed-btn">Kembali ke akun membership</a>
            </div></div>
        </div></div></div></section>
    </main>
@endsection
