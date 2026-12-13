@extends('landing.layout.app')

@section('content')
    <main class="bg-light">
        <section class="pt-50 pb-50" aria-labelledby="order-title">
            <div class="container box_1170">
                <a class="d-inline-block text-dark mb-3" href="{{ route('membership.account') }}">&larr; Kembali ke Akun Saya</a>
                <div class="bg-dark rounded p-4 mb-4">
                    <span class="badge badge-warning mb-2">INS PREMIUM</span>
                    <h1 class="h2 text-white" id="order-title">Pesanan INS Premium</h1>
                    <p class="text-white mb-0">Pantau pesanan dan konfirmasi pembayaran Anda.</p>
                </div>
                @if (session('status')) <div class="alert alert-info" role="status">{{ session('status') }}</div> @endif
                @error('payment') <div class="alert alert-danger" role="alert">{{ $message }}</div> @enderror

                <div class="row">
                    <div class="col-lg-8 col-md-7 mb-4">
                        <div class="card">
                            <div class="card-body p-md-4">
                                <h2 class="h4 mb-3">Status pesanan</h2>
                                @if ($payment->status === 'pending')
                                    <div class="alert alert-warning" role="status"><strong>Menunggu konfirmasi pembayaran.</strong> Akses belum aktif dari pesanan ini.</div>
                                    @if ($payment->checkout_url)
                                        <ol class="ordered-list pl-0 mb-3">
                                            <li>Buka checkout Midtrans. Jangan gunakan rekening atau dana sungguhan.</li>
                                            <li>Kembali ke halaman ini, lalu periksa status pesanan.</li>
                                        </ol>
                                        <a href="{{ $payment->checkout_url }}" class="genric-btn primary mb-3" rel="noopener noreferrer">Buka checkout Midtrans</a>
                                    @else
                                        <p>Tautan checkout belum tersedia. Periksa status pesanan ini sebelum membuat pesanan baru.</p>
                                    @endif
                                    <p class="small">Akses diberikan setelah konfirmasi dari Midtrans.</p>
                                @elseif ($payment->status === 'paid')
                                    <div class="alert alert-success" role="status"><strong>Pesanan dikonfirmasi oleh Midtrans.</strong> Lihat periode akses di akun membership.</div>
                                    @if ($payment->paid_at)
                                        <p>Dikonfirmasi pada {{ $payment->paid_at->format('d M Y H:i') }}.</p>
                                    @endif
                                @elseif ($payment->status === 'refunded')
                                    <div class="alert alert-secondary" role="status"><strong>Dikembalikan.</strong> Akses dari pesanan ini dicabut; periode lain tetap tercatat di akun membership.</div>
                                @else
                                    <div class="alert alert-secondary" role="status">Status pesanan: <strong>{{ strtoupper($payment->status) }}</strong>. Pesanan ini tidak memberikan akses aktif.</div>
                                @endif
                                <form method="POST" action="{{ route('membership.refresh', $payment) }}">
                                    @csrf
                                    <button type="submit" class="genric-btn primary-border radius">Periksa status Midtrans</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-5 mb-4">
                        <div class="card">
                            <div class="card-header bg-white"><h2 class="h5 mb-0">Ringkasan pesanan</h2></div>
                            <div class="card-body">
                                <p class="small text-muted mb-1">INS Premium · 30 hari</p>
                                <p class="mb-1">Jumlah pesanan</p>
                                <p class="h3 text-dark mb-3">Rp{{ number_format($payment->amount, 0, ',', '.') }}</p>
                                <dl class="border-top pt-3 mb-0">
                                    <dt class="small text-muted">Nomor pesanan</dt>
                                    <dd class="small">{{ $payment->order_id }}</dd>
                                    <dt class="small text-muted">Dibuat</dt>
                                    <dd class="mb-0">{{ $payment->created_at->format('d M Y H:i') }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
