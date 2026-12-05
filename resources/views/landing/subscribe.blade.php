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
                                        <p>Akses dimulai setelah status pesanan SANDBOX dikonfirmasi server. Pesanan berikutnya menambah 30 hari.</p>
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
                            <p>Pilih QRIS, e-wallet, atau transfer bank pada halaman Midtrans SANDBOX. Semua pilihan hanya simulasi; jangan gunakan dana atau rekening sungguhan. Redirect browser tidak mengaktifkan akses: status diperiksa melalui notifikasi dan API Midtrans di server.</p>
                            <p>Newsletter terpisah dan tidak memberikan akses premium.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-5 mt-sm-30">
                        <div class="single-news mb-30">
                            <div class="whats-news-caption">
                                <h2>Ringkasan pesanan</h2>
                                <p>INS Premium · 30 hari</p>
                                <h3>Rp29.000 <small>/ 30 hari</small></h3>
                                <p role="status"><strong>MIDTRANS SANDBOX — transaksi uji coba, bukan pembayaran uang sungguhan.</strong></p>
                                <p>Tidak ada tagihan otomatis. Akses hanya dimulai setelah konfirmasi server.</p>
                                @guest
                                    <p>Masuk atau buat akun pembaca untuk melanjutkan checkout SANDBOX.</p>
                                    <div class="button-group-area">
                                        <a href="{{ route('login') }}" class="genric-btn primary">Masuk untuk checkout SANDBOX</a>
                                        <a href="{{ route('register') }}" class="genric-btn primary-border">Daftar pembaca</a>
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('membership.checkout') }}">
                                        @csrf
                                        <button type="submit" class="genric-btn primary">Checkout SANDBOX · Rp29.000</button>
                                    </form>
                                    <div class="button-group-area mt-10">
                                        <a href="{{ route('membership.account') }}" class="genric-btn primary-border">Akun membership dan pesanan</a>
                                    </div>
                                @endguest
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section-top-border" aria-labelledby="test-access-title">
                    <h2 id="test-access-title" class="mb-20">Alternatif: akses TEST satu kali</h2>
                    <p>Uji akses artikel selama 30 hari tanpa pembayaran atau transaksi. Ini bukan membership berbayar dan tidak dapat diulang.</p>
                    @guest
                        <p><a href="{{ route('login') }}">Masuk</a> atau <a href="{{ route('register') }}">daftar</a> untuk menggunakan akses TEST.</p>
                    @else
                        @if (auth()->user()->demo_access_activated_at)
                            @if (auth()->user()->demo_access_expires_at?->isFuture())
                                <p role="status">Akses TEST aktif sampai {{ auth()->user()->demo_access_expires_at->format('d M Y H:i') }}. Tidak ada pembayaran atau transaksi.</p>
                            @else
                                <p role="status">Akses TEST berakhir pada {{ auth()->user()->demo_access_expires_at?->format('d M Y H:i') ?? 'tanggal tidak tersedia' }}. Tidak dapat diulang; tidak ada tagihan.</p>
                            @endif
                        @else
                            <form method="POST" action="{{ route('subscribe.activate') }}">
                                @csrf
                                <p>Konfirmasi aktivasi akses TEST sekali saja. Jangan masukkan data pembayaran.</p>
                                <button type="submit" class="genric-btn primary-border">Aktifkan akses TEST tanpa pembayaran</button>
                            </form>
                        @endif
                    @endguest
                    <p class="mt-20"><a href="{{ route('latest_news') }}">Lihat berita terbaru</a></p>
                </div>
            </div>
        </section>
    </main>
@endsection
