@extends('landing.layout.app')

@section('content')
    <main>
        <section class="whats-news-area pt-50 pb-20" aria-labelledby="premium-title">
            <div class="container box_1170">
                <div class="section-tittle mb-30">
                    <h1 id="premium-title">INS Premium</h1>
                    <p>Jelajahi cerita Eksklusif INS secara lengkap. Pilih akses 30 hari sesuai kebutuhan Anda, tanpa perpanjangan otomatis.</p>
                </div>

                @if (session('status')) <p role="status">{{ session('status') }}</p> @endif
                @error('activation') <p role="alert">{{ $message }}</p> @enderror
                @error('payment') <p role="alert">{{ $message }}</p> @enderror

                <div class="row">
                    <div class="col-lg-8 col-md-7">
                        <div class="section-top-border">
                            <h2 class="mb-30">Apa yang Anda dapatkan?</h2>
                            <div class="row">
                                <div class="col-lg-4 col-md-12 col-sm-6 mb-30">
                                    <div class="single-defination">
                                        <h3 class="mb-20">Cerita lengkap</h3>
                                        <p>Baca artikel Eksklusif INS selama akses aktif, tanpa terhenti di pratinjau.</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-12 col-sm-6 mb-30">
                                    <div class="single-defination">
                                        <h3 class="mb-20">30 hari akses</h3>
                                        <p>Akses dimulai setelah status pesanan dikonfirmasi server. Pesanan berikutnya menambah 30 hari.</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-12 col-sm-6 mb-30">
                                    <div class="single-defination">
                                        <h3 class="mb-20">Tetap fleksibel</h3>
                                        <p>Tanpa perpanjangan otomatis. Berita gratis tetap bisa dibaca tanpa berlangganan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="section-top-border">
                            <h2 class="mb-20">Cara kerja checkout</h2>
                            <p>Pilih metode pada ringkasan pesanan. Akses dimulai setelah status dikonfirmasi server, bukan setelah browser kembali.</p>
                            @if (filled(config('services.midtrans.server_key')))
                                <p class="mb-0"><small>Lingkungan pembayaran pengujian aktif. Tidak ada transfer uang atau pembayaran produksi.</small></p>
                            @endif
                            <p>Newsletter terpisah dan tidak memberikan akses premium.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-5 mt-sm-30">
                        <div class="single-news mb-30">
                            <div class="whats-news-caption">
                                <h2>Ringkasan pesanan</h2>
                                <p>INS Premium · 30 hari</p>
                                <h3>Rp29.000 <small>/ 30 hari</small></h3>
                                <p>Tidak ada tagihan otomatis. Akses hanya dimulai setelah konfirmasi server.</p>
                                @guest
                                    <p>Masuk atau buat akun pembaca untuk melanjutkan checkout.</p>
                                    <div class="button-group-area">
                                        <a href="{{ route('login') }}" class="genric-btn primary">Masuk untuk checkout</a>
                                        <a href="{{ route('register') }}" class="genric-btn primary-border">Daftar pembaca</a>
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('membership.checkout') }}">
                                        @csrf
                                        <fieldset class="mb-20">
                                            <legend class="mb-10">Pilih metode pembayaran</legend>
                                            <div class="switch-wrap d-flex justify-content-between"><label for="channel-qris">QRIS</label><div class="primary-radio"><input type="radio" id="channel-qris" name="channel" value="qris" required {{ old('channel', 'qris') === 'qris' ? 'checked' : '' }}><label for="channel-qris"></label></div></div>
                                            <div class="switch-wrap d-flex justify-content-between"><label for="channel-ewallet">Dompet digital (GoPay, ShopeePay, DANA, OVO)</label><div class="primary-radio"><input type="radio" id="channel-ewallet" name="channel" value="ewallet" required {{ old('channel') === 'ewallet' ? 'checked' : '' }}><label for="channel-ewallet"></label></div></div>
                                            <div class="switch-wrap d-flex justify-content-between"><label for="channel-bank">Transfer bank / virtual account</label><div class="primary-radio"><input type="radio" id="channel-bank" name="channel" value="bank" required {{ old('channel') === 'bank' ? 'checked' : '' }}><label for="channel-bank"></label></div></div>
                                        </fieldset>
                                        @error('channel') <p role="alert">{{ $message }}</p> @enderror
                                        <button type="submit" class="genric-btn primary">Lanjut ke checkout · Rp29.000</button>
                                    </form>
                                    <div class="button-group-area mt-10">
                                        <a href="{{ route('membership.account') }}" class="genric-btn primary-border">Akun membership dan pesanan</a>
                                    </div>
                                @endguest
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section-top-border" aria-labelledby="intro-access-title">
                    <h2 id="intro-access-title" class="mb-20">Akses pengenalan satu kali</h2>
                    <p>Coba akses artikel selama 30 hari tanpa biaya atau transaksi. Ini bukan membership berbayar dan tidak dapat diulang.</p>
                    @guest
                        <p><a href="{{ route('login') }}">Masuk</a> atau <a href="{{ route('register') }}">daftar</a> untuk menggunakan akses pengenalan.</p>
                    @else
                        @if (auth()->user()->demo_access_activated_at)
                            @if (auth()->user()->demo_access_expires_at?->isFuture())
                                <p role="status">Akses pengenalan aktif sampai {{ auth()->user()->demo_access_expires_at->format('d M Y H:i') }}. Tidak ada biaya atau transaksi.</p>
                            @else
                                <p role="status">Akses pengenalan berakhir pada {{ auth()->user()->demo_access_expires_at?->format('d M Y H:i') ?? 'tanggal tidak tersedia' }}. Tidak dapat diulang; tidak ada tagihan.</p>
                            @endif
                        @else
                            <form method="POST" action="{{ route('subscribe.activate') }}">
                                @csrf
                                <p>Konfirmasi aktivasi akses pengenalan sekali saja. Tidak ada biaya atau data pembayaran.</p>
                                <button type="submit" class="genric-btn primary-border">Aktifkan akses pengenalan tanpa biaya</button>
                            </form>
                        @endif
                    @endguest
                    <p class="mt-20"><a href="{{ route('latest_news') }}">Lihat berita terbaru</a></p>
                </div>
            </div>
        </section>
    </main>
@endsection
