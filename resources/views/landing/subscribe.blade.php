@extends('landing.layout.app')

@section('content')
    <main class="bg-light">
        <section class="pt-50 pb-50" aria-labelledby="premium-title">
            <div class="container box_1170">
                <div class="bg-dark rounded p-4 mb-4">
                    <span class="badge badge-warning mb-2">EKSKLUSIF INS</span>
                    <h1 class="h2 text-white" id="premium-title">INS Premium</h1>
                    <p class="text-white mb-0">Baca liputan eksklusif secara lengkap. Satu pesanan memberi akses 30 hari, tanpa perpanjangan otomatis.</p>
                </div>

                @if (session('status')) <div class="alert alert-success" role="status">{{ session('status') }}</div> @endif
                @error('activation') <div class="alert alert-danger" role="alert">{{ $message }}</div> @enderror
                @error('payment') <div class="alert alert-danger" role="alert">{{ $message }}</div> @enderror

                <div class="row">
                    <div class="col-lg-8 col-md-7 order-md-1 order-2">
                        <div class="card card-body p-md-4 mb-4">
                            <h2 class="h4 mb-3">Apa yang Anda dapatkan?</h2>
                            <div class="row">
                                <div class="col-lg-4 col-md-12 col-sm-6 mb-30">
                                    <div class="single-defination">
                                        <h3 class="h6">Cerita lengkap</h3>
                                        <p>Baca artikel Eksklusif INS selama akses aktif, tanpa terhenti di pratinjau.</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-12 col-sm-6 mb-30">
                                    <div class="single-defination">
                                        <h3 class="h6">30 hari akses</h3>
                                        <p>Akses dimulai setelah status pesanan dikonfirmasi server. Pesanan berikutnya menambah 30 hari.</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-12 col-sm-6 mb-30">
                                    <div class="single-defination">
                                        <h3 class="h6">Tanpa tagihan otomatis</h3>
                                        <p>Tanpa perpanjangan otomatis. Berita gratis tetap bisa dibaca tanpa berlangganan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card card-body p-md-4 mb-4">
                            <h2 class="h4 mb-3">Cara kerja checkout</h2>
                            <ol class="ordered-list pl-0 mb-3">
                                <li>Pilih metode pada ringkasan pesanan.</li>
                                <li>Selesaikan langkah checkout di Midtrans.</li>
                                <li>Kembali ke detail pesanan dan periksa status. Akses diberikan setelah konfirmasi server.</li>
                            </ol>
                            <p class="small mb-0">Newsletter terpisah dan tidak memberikan akses premium.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-5 order-md-2 order-1 mb-4">
                        <div class="card border-dark">
                            <div class="card-header bg-dark"><h2 class="h5 text-white mb-0">Ringkasan pesanan</h2></div>
                            <div class="card-body">
                                <p class="small mb-1">INS Premium · 30 hari</p>
                                <p class="h3 text-dark mb-2">Rp29.000 <small class="text-muted">/ 30 hari</small></p>
                                <p class="small">Checkout ini tidak menarik dana. Tidak ada tagihan otomatis.</p>
                                @guest
                                    <p>Masuk atau buat akun pembaca untuk melanjutkan checkout.</p>
                                    <div class="button-group-area">
                                        <a href="{{ route('login') }}" class="genric-btn primary radius d-block text-center px-2">Masuk untuk checkout</a>
                                        <a href="{{ route('register') }}" class="genric-btn primary-border radius d-block text-center px-2">Daftar pembaca</a>
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('membership.checkout') }}">
                                        @csrf
                                        <fieldset class="mb-3">
                                            <legend class="h6 mb-2">Pilih metode pembayaran</legend>
                                            <div class="form-check border-bottom py-2">
                                                <input class="form-check-input" type="radio" id="channel-qris" name="channel" value="qris" required {{ old('channel', 'qris') === 'qris' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="channel-qris">QRIS</label>
                                            </div>
                                            <div class="form-check border-bottom py-2">
                                                <input class="form-check-input" type="radio" id="channel-ewallet" name="channel" value="ewallet" required {{ old('channel') === 'ewallet' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="channel-ewallet">Dompet digital<br><small class="text-muted">GoPay, ShopeePay, DANA, OVO</small></label>
                                            </div>
                                            <div class="form-check border-bottom py-2">
                                                <input class="form-check-input" type="radio" id="channel-bank" name="channel" value="bank" required {{ old('channel') === 'bank' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="channel-bank">Transfer bank / virtual account</label>
                                            </div>
                                        </fieldset>
                                        @error('channel') <p class="text-danger" role="alert">{{ $message }}</p> @enderror
                                        <button type="submit" class="genric-btn primary radius w-100 px-2">Lanjut ke checkout</button>
                                    </form>
                                    <div class="mt-3 text-center">
                                        <a class="text-dark small" href="{{ route('membership.account') }}"><u>Akun Saya dan pesanan</u></a>
                                    </div>
                                @endguest
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-body p-md-4" aria-labelledby="intro-access-title">
                    <h2 id="intro-access-title" class="h4">Akses pengenalan satu kali</h2>
                    <p>Coba akses artikel selama 30 hari tanpa biaya atau transaksi. Ini bukan membership berbayar dan tidak dapat diulang.</p>
                    @guest
                        <p><a class="text-dark" href="{{ route('login') }}"><u>Masuk</u></a> atau <a class="text-dark" href="{{ route('register') }}"><u>daftar</u></a> untuk menggunakan akses pengenalan.</p>
                    @else
                        @if (auth()->user()->demo_access_activated_at)
                            @if (auth()->user()->demo_access_expires_at?->isFuture())
                                <div class="alert alert-success" role="status">Akses pengenalan aktif sampai {{ auth()->user()->demo_access_expires_at->format('d M Y H:i') }}. Tidak ada biaya atau transaksi.</div>
                            @else
                                <div class="alert alert-secondary" role="status">Akses pengenalan berakhir pada {{ auth()->user()->demo_access_expires_at?->format('d M Y H:i') ?? 'tanggal tidak tersedia' }}. Tidak dapat diulang; tidak ada tagihan.</div>
                            @endif
                        @else
                            <form method="POST" action="{{ route('subscribe.activate') }}">
                                @csrf
                                <p>Konfirmasi aktivasi akses pengenalan sekali saja. Tidak ada biaya atau data pembayaran.</p>
                                <button type="submit" class="genric-btn primary-border">Aktifkan akses pengenalan tanpa biaya</button>
                            </form>
                        @endif
                    @endguest
                    <p class="mt-3 mb-0"><a class="text-dark" href="{{ route('latest_news') }}"><u>Lihat berita terbaru</u></a></p>
                </div>
            </div>
        </section>
    </main>
@endsection
