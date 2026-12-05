@extends('landing.layout.app')

@section('content')
    <main>
        <section class="whats-news-area pt-50 pb-20">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="section-tittle mb-30"><h3>Premium Indonesia News Special</h3></div>
                        <div class="single-news mb-30">
                            <div class="whats-news-caption">
                                <h4>INS Premium — Rp29.000 / 30 hari</h4>
                                <p role="status"><strong>MIDTRANS SANDBOX: transaksi uji coba, bukan pembayaran uang sungguhan.</strong> Tanpa perpanjangan otomatis. Akses dimulai hanya setelah pembayaran dikonfirmasi Midtrans di server.</p>
                                <ul>
                                    <li>Baca artikel premium lengkap selama 30 hari setelah transaksi SANDBOX berhasil.</li>
                                    <li>Berita gratis tetap tersedia untuk semua pengunjung.</li>
                                    <li>Newsletter berita terpisah; pendaftaran newsletter tidak memberi akses premium.</li>
                                    <li>Perpanjang kapan saja dengan pesanan SANDBOX baru; masa aktif bertambah 30 hari.</li>
                                </ul>
                                <h4>Checkout Midtrans SANDBOX</h4>
                                <p>Pilih QRIS, e-wallet, atau transfer bank di halaman Midtrans SANDBOX. Jangan menggunakan dana atau rekening sungguhan. Status transaksi diperiksa melalui notifikasi dan API Midtrans, bukan dari halaman selesai.</p>
                                @if (session('status')) <p role="status">{{ session('status') }}</p> @endif
                                @error('activation') <p role="alert">{{ $message }}</p> @enderror
                                @error('payment') <p role="alert">{{ $message }}</p> @enderror
                                @guest
                                    <p>Masuk atau buat akun pembaca sebelum checkout SANDBOX atau menggunakan akses TEST.</p>
                                    <a href="{{ route('login') }}" class="boxed-btn">Masuk untuk berlangganan</a>
                                    <a href="{{ route('register') }}" class="boxed-btn">Daftar pembaca</a>
                                @else
                                    <form method="POST" action="{{ route('membership.checkout') }}">
                                        @csrf
                                        <button type="submit" class="boxed-btn">Lanjut ke checkout SANDBOX · Rp29.000</button>
                                    </form>
                                    <a href="{{ route('membership.account') }}" class="boxed-btn">Akun membership dan pesanan</a>
                                    <h4 class="mt-30">Akses TEST terpisah</h4>
                                    <p>Akses TEST satu kali selama 30 hari tanpa transaksi. Ini bukan pembayaran ataupun membership berbayar.</p>
                                    @if (auth()->user()->demo_access_activated_at)
                                        @if (auth()->user()->demo_access_expires_at?->isFuture())
                                            <p role="status">Akses TEST aktif sampai {{ auth()->user()->demo_access_expires_at->format('d M Y H:i') }}. Tidak ada pembayaran atau transaksi.</p>
                                        @else
                                            <p role="status">Akses TEST berakhir pada {{ auth()->user()->demo_access_expires_at?->format('d M Y H:i') }}. Tidak dapat diulang; tidak ada tagihan.</p>
                                        @endif
                                    @else
                                        <form method="POST" action="{{ route('subscribe.activate') }}">
                                            @csrf
                                            <p>Konfirmasi aktivasi akses TEST sekali saja. Tidak ada pembayaran atau transaksi; jangan memasukkan data pembayaran.</p>
                                            <button type="submit" class="boxed-btn">Aktifkan akses TEST tanpa pembayaran</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('logout') }}">@csrf <button type="submit" class="boxed-btn">Keluar</button></form>
                                @endguest
                                <a href="{{ route('latest_news') }}" class="boxed-btn">Lihat berita terbaru</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
