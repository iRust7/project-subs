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
                                <h4>Harga ilustrasi Rp29.000 / 30 hari — SIMULASI, tidak ditagih</h4>
                                <p>Ini hanya contoh paket; tidak ada pembayaran, tagihan, transaksi, atau perpanjangan otomatis. Akses TEST berlaku sekali selama 30 hari sejak aktivasi.</p>
                                <ul>
                                    <li>Baca artikel premium lengkap selama 30 hari TEST.</li>
                                    <li>Berita gratis tetap tersedia untuk semua pengunjung.</li>
                                    <li>Newsletter berita terpisah; pendaftaran newsletter tidak memberi akses premium.</li>
                                    <li>Sesudah 30 hari akses berakhir, tidak dapat diaktifkan ulang.</li>
                                </ul>
                                <h4>Opsi pembayaran (tampilan simulasi saja)</h4>
                                <p>QRIS, dompet digital (e-wallet), dan transfer bank hanya contoh pilihan. Tidak ada kode QR, rekening tujuan, instruksi transfer, maupun permintaan data pembayaran. Jangan melakukan pembayaran.</p>
                                @if (session('status')) <p role="status">{{ session('status') }}</p> @endif
                                @error('activation') <p role="alert">{{ $message }}</p> @enderror
                                @guest
                                    <p>Masuk atau buat akun pembaca sebelum mengaktifkan akses TEST. Aktivasi tersedia untuk semua akun, bukan pembayaran.</p>
                                    <a href="{{ route('login') }}" class="boxed-btn">Masuk untuk akses TEST</a>
                                    <a href="{{ route('register') }}" class="boxed-btn">Daftar pembaca</a>
                                @else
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
