@extends('landing.layout.app')

@section('content')
    <main>
        <section class="whats-news-area pt-50 pb-20" aria-labelledby="membership-title">
            <div class="container box_1170">
                <div class="section-tittle mb-30">
                    <h1 id="membership-title">Akun INS Premium</h1>
                    <p>Halo, {{ auth()->user()->name }}. Kelola akses dan lihat riwayat pesanan Anda.</p>
                </div>
                @if (filled(config('services.midtrans.server_key')))
                    <p role="status"><small>Lingkungan pembayaran pengujian aktif. Tidak ada transfer uang atau pembayaran produksi.</small></p>
                @endif
                <div class="row">
                    <div class="col-lg-8 col-md-7">
                        <div class="single-news mb-30">
                            <div class="whats-news-caption">
                                <h2>Status akses</h2>
                                @if (auth()->user()->hasPremiumAccess())
                                    <p role="status">Akses artikel Eksklusif INS aktif.</p>
                                @else
                                    <p role="status">Belum ada akses artikel Eksklusif INS aktif.</p>
                                @endif
                                <p>Akun: {{ auth()->user()->email }}</p>
                                @if (auth()->user()->demo_access_activated_at)
                                    <p>Akses pengenalan terpisah: {{ auth()->user()->demo_access_expires_at?->isFuture() ? 'aktif' : 'berakhir' }} · {{ auth()->user()->demo_access_activated_at->format('d M Y H:i') }} – {{ auth()->user()->demo_access_expires_at?->format('d M Y H:i') ?? 'tanggal akhir tidak tersedia' }}. Tanpa biaya atau transaksi.</p>
                                @else
                                    <p>Akses pengenalan belum diaktifkan.</p>
                                @endif
                                <div class="button-group-area">
                                    <a href="{{ route('subscribe.show') }}" class="genric-btn primary">Lihat paket INS Premium</a>
                                    <a href="{{ route('latest_news') }}" class="genric-btn primary-border">Baca berita terbaru</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-5">
                        <div class="single-defination mb-30">
                            <h2>Periode membership</h2>
                            @forelse ($subscriptions as $subscription)
                                <p>{{ $subscription->starts_at->format('d M Y H:i') }} – {{ $subscription->expires_at->format('d M Y H:i') }}<br>{{ $subscription->payment->status === 'refunded' ? 'Akses dicabut (dikembalikan)' : ($subscription->payment->status !== 'paid' ? 'Akses dicabut ('.strtoupper($subscription->payment->status).')' : ($subscription->starts_at->isFuture() ? 'Terjadwal' : ($subscription->expires_at->isFuture() ? 'Aktif' : 'Berakhir'))) }}</p>
                            @empty
                                <p>Belum ada periode membership.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="section-top-border">
                    <h2 class="mb-30">Manfaat INS Premium</h2>
                    <div class="row">
                        <div class="col-md-4 mb-30"><div class="single-defination"><h3 class="mb-20">Artikel lengkap</h3><p>Baca artikel Eksklusif INS selama akses aktif.</p></div></div>
                        <div class="col-md-4 mb-30"><div class="single-defination"><h3 class="mb-20">30 hari per pesanan</h3><p>Setiap pesanan yang dikonfirmasi server memberi 30 hari akses, tanpa perpanjangan otomatis.</p></div></div>
                        <div class="col-md-4 mb-30"><div class="single-defination"><h3 class="mb-20">Pilihan akses</h3><p>Akses pengenalan satu kali tanpa biaya terpisah dari pesanan. Berita gratis tetap tersedia; newsletter tidak memberi akses premium.</p></div></div>
                    </div>
                </div>

                <div class="section-top-border" aria-labelledby="orders-title">
                    <h2 id="orders-title" class="mb-30">Riwayat pesanan</h2>
                    @forelse ($payments as $payment)
                        <div class="single-defination mb-20">
                            <h3><a href="{{ route('membership.payment', $payment) }}">{{ $payment->order_id }}</a></h3>
                            <p>Status: {{ $payment->status === 'refunded' ? 'Dikembalikan — akses dari pesanan ini dicabut' : strtoupper($payment->status) }} · Rp{{ number_format($payment->amount, 0, ',', '.') }} · {{ $payment->created_at->format('d M Y H:i') }}</p>
                            <a href="{{ route('membership.payment', $payment) }}">Lihat detail dan status pesanan</a>
                        </div>
                    @empty
                        <p>Belum ada pesanan.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
@endsection
