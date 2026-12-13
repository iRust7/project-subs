@extends('landing.layout.app')

@section('content')
    <main class="bg-light">
        <section class="pt-50 pb-50" aria-labelledby="membership-title">
            <div class="container box_1170">
                <div class="bg-dark rounded p-4 mb-4">
                    <span class="badge badge-warning mb-2">AKUN PEMBACA</span>
                    <h1 class="h2 text-white" id="membership-title">Akun Saya</h1>
                    <p class="text-white mb-0">Halo, {{ auth()->user()->name }}. Kelola profil, akses premium, dan pesanan Anda.</p>
                </div>
                <section class="card mb-4" aria-labelledby="profile-title"><div class="card-body p-md-4">
                    <h2 class="h4 mb-3" id="profile-title">Profil Pembaca</h2>
                    @if (session('profile_status'))<div class="alert alert-success" role="status">{{ session('profile_status') }}</div>@endif
                    <form method="POST" action="{{ route('account.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                @if (auth()->user()->profile_image)
                                    <img class="rounded-circle d-block mb-3" width="80" height="80" src="{{ asset(auth()->user()->profile_image) }}" alt="Foto profil">
                                @else
                                    <div class="mb-3"><span class="fa-stack fa-2x text-secondary" role="img" aria-label="Belum ada foto profil"><i class="fas fa-circle fa-stack-2x text-light" aria-hidden="true"></i><i class="fas fa-user fa-stack-1x" aria-hidden="true"></i></span></div>
                                @endif
                                <label for="profile-image">Foto profil</label>
                                <input class="form-control-file" type="file" id="profile-image" name="profile_image" accept="image/jpeg,image/png,image/webp" aria-describedby="profile-image-help">
                                <small class="form-text text-muted" id="profile-image-help">JPG, PNG, atau WebP, maksimal 2 MB.</small>
                                @error('profile_image')<p class="text-danger" role="alert">{{ $message }}</p>@enderror
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="profile-name">Nama tampilan</label>
                                    <input class="form-control" id="profile-name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" maxlength="255" autocomplete="name" required>
                                    @error('name')<p class="text-danger" role="alert">{{ $message }}</p>@enderror
                                </div>
                                <div class="form-group">
                                    <label for="profile-email">Alamat email</label>
                                    <input class="form-control" id="profile-email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" maxlength="255" autocomplete="email" required>
                                    @error('email')<p class="text-danger" role="alert">{{ $message }}</p>@enderror
                                </div>
                                <div class="form-group">
                                    <label for="profile-password">Kata sandi saat ini (jika mengganti email)</label>
                                    <input class="form-control" id="profile-password" name="current_password" type="password" autocomplete="current-password">
                                    @error('current_password')<p class="text-danger" role="alert">{{ $message }}</p>@enderror
                                </div>
                                <button type="submit" class="genric-btn primary radius">Simpan perubahan</button>
                            </div>
                        </div>
                    </form>
                </div></section>
                <div class="row">
                    <div class="col-lg-8 col-md-7 mb-4">
                        <section class="card h-100" aria-labelledby="access-title">
                            <div class="card-body p-md-4">
                                <h2 class="h4" id="access-title">Akses INS Premium</h2>
                                @if ($hasPremiumAccess)
                                    <div class="alert alert-success" role="status"><strong>Akses artikel Eksklusif INS aktif.</strong></div>
                                @else
                                    <div class="alert alert-secondary" role="status">Belum ada akses artikel Eksklusif INS aktif.</div>
                                @endif
                                <dl>
                                    <dt class="small text-muted">Email akun</dt>
                                    <dd>{{ auth()->user()->email }}</dd>
                                    <dt class="small text-muted">Akses pengenalan</dt>
                                    @if (auth()->user()->demo_access_activated_at)
                                        <dd>Akses pengenalan terpisah: {{ auth()->user()->demo_access_expires_at?->isFuture() ? 'aktif' : 'berakhir' }} · {{ auth()->user()->demo_access_activated_at->format('d M Y H:i') }} – {{ auth()->user()->demo_access_expires_at?->format('d M Y H:i') ?? 'tanggal akhir tidak tersedia' }}. Tanpa biaya atau transaksi.</dd>
                                    @else
                                        <dd>Akses pengenalan belum diaktifkan.</dd>
                                    @endif
                                </dl>
                                @if ($hasPremiumAccess)
                                    <a href="#exclusive-posts-title" class="genric-btn primary mb-2">Baca artikel eksklusif</a>
                                    <a href="{{ route('subscribe.show') }}" class="genric-btn primary-border mb-2">Lihat paket INS Premium</a>
                                @else
                                    <a href="{{ route('subscribe.show') }}" class="genric-btn primary mb-2">Lihat paket INS Premium</a>
                                    <a href="{{ route('latest_news') }}" class="genric-btn primary-border mb-2">Baca berita terbaru</a>
                                @endif
                            </div>
                        </section>
                    </div>
                    <div class="col-lg-4 col-md-5 mb-4">
                        <section class="card h-100" aria-labelledby="period-title">
                            <div class="card-header bg-white"><h2 class="h5 mb-0" id="period-title">Periode membership</h2></div>
                            <ul class="list-group list-group-flush">
                                @forelse ($subscriptions as $subscription)
                                    <li class="list-group-item">
                                        @if ($subscription->payment->status === 'refunded')
                                            <span class="badge badge-secondary">Akses dicabut (dikembalikan)</span>
                                        @elseif ($subscription->payment->status !== 'paid')
                                            <span class="badge badge-secondary">Akses dicabut ({{ strtoupper($subscription->payment->status) }})</span>
                                        @elseif ($subscription->starts_at->isFuture())
                                            <span class="badge badge-info">Terjadwal</span>
                                        @elseif ($subscription->expires_at->isFuture())
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary">Berakhir</span>
                                        @endif
                                        <p class="small mt-2 mb-0">{{ $subscription->starts_at->format('d M Y H:i') }} – {{ $subscription->expires_at->format('d M Y H:i') }}</p>
                                    </li>
                                @empty
                                    <li class="list-group-item text-muted">Belum ada periode membership.</li>
                                @endforelse
                            </ul>
                        </section>
                    </div>
                </div>

                <section class="border-top pt-4 mb-4" aria-labelledby="exclusive-posts-title">
                    <h2 class="h4 mb-3" id="exclusive-posts-title">Pilihan Eksklusif INS</h2>
                    <div class="row">
                        @forelse ($exclusivePosts as $post)
                            <div class="col-md-4 mb-3">
                                <article class="card h-100">
                                    @if ($post->image)
                                        <img class="card-img-top img-fluid ins-news-card-image" src="{{ asset($post->image) }}" alt="" loading="lazy">
                                    @endif
                                    <div class="card-body">
                                        @if ($hasPremiumAccess)
                                            <span class="badge badge-success mb-2">Akses aktif</span>
                                            <h3 class="h5 mb-0"><a class="text-dark" href="{{ route('articles.show', $post->slug) }}">{{ $post->title }}</a></h3>
                                        @else
                                            <span class="badge badge-warning mb-2"><i class="fas fa-lock mr-1" aria-hidden="true"></i> Eksklusif INS</span>
                                            <h3 class="h5 mb-0">{{ $post->title }}</h3>
                                        @endif
                                    </div>
                                </article>
                            </div>
                        @empty
                            <div class="col-12"><p>Belum ada artikel Eksklusif INS untuk ditampilkan.</p></div>
                        @endforelse
                    </div>
                </section>

                <section class="card mb-4" aria-labelledby="orders-title">
                    <div class="card-header bg-white"><h2 class="h4 mb-0" id="orders-title">Riwayat pesanan</h2></div>
                    <ul class="list-group list-group-flush">
                        @forelse ($payments as $payment)
                            <li class="list-group-item d-sm-flex justify-content-between align-items-center">
                                <div class="mr-sm-3">
                                    @if ($payment->status === 'paid')
                                        <span class="badge badge-success">Dikonfirmasi</span>
                                    @elseif ($payment->status === 'pending')
                                        <span class="badge badge-warning">Menunggu konfirmasi</span>
                                    @elseif ($payment->status === 'refunded')
                                        <span class="small text-muted">Dikembalikan — akses dari pesanan ini dicabut</span>
                                    @else
                                        <span class="badge badge-secondary">{{ strtoupper($payment->status) }}</span>
                                    @endif
                                    <p class="small font-weight-bold text-dark my-1">{{ $payment->order_id }}</p>
                                    <p class="small mb-2 mb-sm-0">Rp{{ number_format($payment->amount, 0, ',', '.') }} · {{ $payment->created_at->format('d M Y H:i') }}</p>
                                </div>
                                <a href="{{ route('membership.payment', $payment) }}" class="genric-btn primary-border flex-shrink-0" aria-label="Lihat detail pesanan {{ $payment->order_id }}">Lihat detail</a>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">Belum ada pesanan.</li>
                        @endforelse
                    </ul>
                </section>

                <section class="border-top pt-4" aria-labelledby="benefits-title">
                    <h2 class="h4 mb-3" id="benefits-title">Manfaat INS Premium</h2>
                    <div class="row">
                        <div class="col-md-4"><h3 class="h6">Artikel lengkap</h3><p>Baca artikel Eksklusif INS selama akses aktif.</p></div>
                        <div class="col-md-4"><h3 class="h6">30 hari per pesanan</h3><p>Setiap pesanan yang dikonfirmasi server memberi 30 hari akses, tanpa perpanjangan otomatis.</p></div>
                        <div class="col-md-4"><h3 class="h6">Akses pengenalan</h3><p>Coba akses satu kali tanpa biaya. Buletin tidak memberi akses premium.</p></div>
                    </div>
                </section>
            </div>
        </section>
    </main>
@endsection
