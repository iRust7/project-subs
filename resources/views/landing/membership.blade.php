@extends('landing.layout.app')

@section('content')
    <main>
        <section class="whats-news-area pt-50 pb-20">
            <div class="container"><div class="row"><div class="col-lg-8">
                <div class="section-tittle mb-30"><h3>Akun INS Premium</h3></div>
                <div class="single-news mb-30"><div class="whats-news-caption">
                    <p role="status"><strong>MIDTRANS SANDBOX — seluruh transaksi di bawah adalah uji coba, bukan pembayaran sungguhan.</strong></p>
                    <h4>{{ auth()->user()->name }}</h4><p>{{ auth()->user()->email }}</p>
                    <p>Manfaat: artikel premium lengkap, akses selama 30 hari per pesanan berhasil, tanpa perpanjangan otomatis. Berita gratis dan newsletter tetap terpisah.</p>
                    @if (auth()->user()->hasPremiumAccess())
                        <p role="status">Akses premium aktif.</p>
                    @else
                        <p role="status">Belum ada akses premium aktif.</p>
                    @endif
                    @if (auth()->user()->demo_access_expires_at)
                        <p>Akses TEST terpisah: {{ auth()->user()->demo_access_expires_at->isFuture() ? 'aktif sampai' : 'berakhir pada' }} {{ auth()->user()->demo_access_expires_at->format('d M Y H:i') }}.</p>
                    @endif
                    <h4>Periode membership SANDBOX</h4>
                    @forelse ($subscriptions as $subscription)
                         <p>{{ $subscription->starts_at->format('d M Y H:i') }} – {{ $subscription->expires_at->format('d M Y H:i') }} · {{ $subscription->payment->status !== 'paid' ? 'Akses dicabut ('.strtoupper($subscription->payment->status).')' : ($subscription->starts_at->isFuture() ? 'Terjadwal' : ($subscription->expires_at->isFuture() ? 'Aktif' : 'Berakhir')) }}</p>
                    @empty
                        <p>Belum ada periode membership dari transaksi SANDBOX.</p>
                    @endforelse
                    <h4>Riwayat pesanan</h4>
                    @forelse ($payments as $payment)
                        <p><a href="{{ route('membership.payment', $payment) }}">{{ $payment->order_id }}</a> · Rp{{ number_format($payment->amount, 0, ',', '.') }} · {{ strtoupper($payment->status) }} · {{ $payment->created_at->format('d M Y H:i') }}</p>
                    @empty
                        <p>Belum ada pesanan.</p>
                    @endforelse
                    <a href="{{ route('subscribe.show') }}" class="boxed-btn">Lihat paket INS Premium</a>
                </div></div>
            </div></div></div>
        </section>
    </main>
@endsection
