@extends('landing.layout.app')

@section('content')
    <main>
        <section class="whats-news-area pt-50 pb-20" aria-labelledby="order-title">
            <div class="container box_1170">
                <div class="section-tittle mb-30"><h1 id="order-title">Pesanan INS Premium</h1></div>
                <p role="status"><small>Lingkungan pembayaran pengujian Midtrans. Tidak ada transfer uang atau pembayaran produksi.</small></p>
                @if (session('status')) <p role="status">{{ session('status') }}</p> @endif
                @error('payment') <p role="alert">{{ $message }}</p> @enderror
                <div class="row">
                    <div class="col-lg-8 col-md-7">
                        <div class="single-news mb-30"><div class="whats-news-caption">
                            <h2>Status pesanan</h2>
                            @if ($payment->status === 'pending')
                                <p role="status"><strong>Menunggu konfirmasi pembayaran SANDBOX.</strong> Akses belum aktif dari pesanan ini.</p>
                                <p>Periksa status di server setelah checkout. Redirect browser saja tidak mengaktifkan akses.</p>
                                @if ($payment->checkout_url)
                                    <p>Checkout menggunakan lingkungan Midtrans SANDBOX. Jangan gunakan dana atau rekening sungguhan.</p>
                                    <div class="button-group-area"><a href="{{ $payment->checkout_url }}" class="genric-btn primary" rel="noopener noreferrer">Buka checkout pengujian</a></div>
                                @endif
                            @elseif ($payment->status === 'paid')
                                <p role="status"><strong>Pesanan SANDBOX dikonfirmasi server.</strong> Lihat periode akses di akun membership.</p>
                                @if ($payment->paid_at)
                                    <p>Konfirmasi status SANDBOX: {{ $payment->paid_at->format('d M Y H:i') }}. Tidak ada pembayaran produksi.</p>
                                @endif
                            @elseif ($payment->status === 'refunded')
                                <p role="status"><strong>Dikembalikan.</strong> Akses dari pesanan ini dicabut; akses lain yang masih berlaku tetap tercatat di akun membership.</p>
                            @else
                                <p role="status">Status SANDBOX: {{ strtoupper($payment->status) }}. Pesanan ini tidak memberikan akses aktif.</p>
                            @endif
                            <form method="POST" action="{{ route('membership.refresh', $payment) }}">
                                @csrf
                                <button type="submit" class="genric-btn primary-border">Periksa status Midtrans SANDBOX</button>
                            </form>
                            <p class="mt-20"><a href="{{ route('membership.account') }}">Kembali ke akun membership</a></p>
                        </div></div>
                    </div>
                    <div class="col-lg-4 col-md-5">
                        <div class="single-defination mb-30">
                            <h2>Ringkasan pesanan</h2>
                            <p>Nomor: {{ $payment->order_id }}</p>
                            <p>INS Premium · 30 hari</p>
                            <p>Jumlah simulasi: Rp{{ number_format($payment->amount, 0, ',', '.') }}</p>
                            <p>Dibuat: {{ $payment->created_at->format('d M Y H:i') }}</p>
                            <p>Status: <strong>{{ strtoupper($payment->status) }}</strong></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
