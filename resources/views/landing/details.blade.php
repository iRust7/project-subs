@extends('landing.layout.app')

@section('content')
    <main>
        <div class="about-area pt-50">
            <div class="container">
                <div class="row justify-content-center">
                    <article class="col-lg-9 about-right mb-90">
                        <div class="section-tittle mb-30">
                            @if ($categoryLabel)<a class="text-dark" href="{{ route('categori', ['category' => $post->category]) }}">{{ $categoryLabel }}</a>@endif
                            @if ($post->premium)<span class="color1">Eksklusif INS</span>@endif
                            <h1>{{ $post->title }}</h1>
                            <p class="text-muted mb-2">
                                @if ($post->author_name)<span class="mr-3">{{ $bylineRole }}: <strong>{{ $post->author_name }}</strong></span>@endif
                                <span><i class="far fa-eye mr-1" aria-hidden="true"></i> {{ number_format($post->view_count, 0, ',', '.') }} dilihat</span>
                            </p>
                            <details class="mb-3">
                                <summary class="text-dark font-weight-bold">Bagikan artikel</summary>
                                <a href="{{ $shareUrl }}" class="genric-btn primary-border small my-2" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                                <label class="sr-only" for="article-share-url">Tautan artikel</label>
                                <div class="input-group">
                                    <input id="article-share-url" class="form-control" type="url" readonly value="{{ $articleUrl }}">
                                    <div class="input-group-append"><button class="genric-btn primary small" type="button" id="copy-article-url">Salin tautan</button></div>
                                </div>
                                <p id="article-share-status" class="small mb-0" role="status"></p>
                            </details>
                        </div>
                        @if ($post->image)
                            <div class="about-img mb-30"><img src="{{ asset($post->image) }}" alt=""></div>
                        @endif
                        <div class="about-prea">
                            @if (isset($preview))
                                <p class="about-pera1 mb-25 ins-article-text">{{ $preview }}</p>
                                <section class="card mb-30" aria-labelledby="paywall-title">
                                    <div class="bg-light text-muted border-bottom px-4" aria-hidden="true">
                                        <svg class="d-block w-100" width="100%" height="88" viewBox="0 0 600 88" preserveAspectRatio="none">
                                            <defs><filter id="article-lock-blur"><feGaussianBlur stdDeviation="3"/></filter></defs>
                                            <g fill="currentColor" opacity=".45" filter="url(#article-lock-blur)">
                                                <rect x="5" y="18" width="570" height="7" rx="3"/>
                                                <rect x="5" y="40" width="530" height="7" rx="3"/>
                                                <rect x="5" y="62" width="430" height="7" rx="3"/>
                                            </g>
                                        </svg>
                                    </div>
                                    <div class="card-body p-md-4">
                                        <span class="badge badge-warning mb-2"><i class="fas fa-lock mr-1" aria-hidden="true"></i> Terkunci</span>
                                        <h2 class="h4" id="paywall-title">Artikel Eksklusif INS</h2>
                                        <p>Lanjutkan membaca artikel lengkap dengan akses INS Premium yang aktif.</p>
                                        @guest
                                            <a href="{{ route('login') }}" class="genric-btn primary mb-2">Masuk untuk membaca</a>
                                            <a href="{{ route('register') }}" class="genric-btn primary-border mb-2">Daftar pembaca</a>
                                        @else
                                            <a href="{{ route('subscribe.show') }}" class="genric-btn primary mb-2">Lihat paket dan akses pengenalan</a>
                                        @endguest
                                        @guest
                                            <p class="small mb-0"><a href="{{ route('subscribe.show') }}" class="text-dark">Lihat paket dan akses pengenalan</a></p>
                                        @endguest
                                    </div>
                                </section>
                            @else
                                @foreach ($content as $block)
                                    @if (isset($block['image']))
                                        <figure class="about-img mb-25">
                                            <img src="{{ asset($block['image']) }}" alt="{{ $block['text'] }}" loading="lazy">
                                            @if ($block['text'])<figcaption>{{ $block['text'] }}</figcaption>@endif
                                        </figure>
                                    @elseif (isset($block['heading']))
                                        <h2 class="h4 mb-20">{{ $block['heading'] }}</h2>
                                    @else
                                        <p class="about-pera1 mb-25 ins-article-text">@foreach ($block['text'] as $part)@if ($part['format'] === 'bold')<strong>{{ $part['value'] }}</strong>@elseif ($part['format'] === 'italic')<em>{{ $part['value'] }}</em>@elseif ($part['format'] === 'color')<span class="{{ $part['color'] }}">{{ $part['value'] }}</span>@elseif ($part['format'] === 'link')<a class="text-primary" href="{{ $part['url'] }}" rel="nofollow"><u>{{ $part['value'] }}</u></a>@else{{ $part['value'] }}@endif{{ '' }}@endforeach</p>
                                    @endif
                                @endforeach
                                @if ($post->body_image)
                                    <figure class="about-img mb-25"><img src="{{ asset($post->body_image) }}" alt="Gambar pendukung artikel" loading="lazy"></figure>
                                @endif
                                @if ($post->premium)
                                    <p><a class="text-dark" href="{{ route('membership.account') }}"><u>Lihat status akses di akun membership</u></a></p>
                                @endif
                            @endif
                        </div>
                        <a href="{{ route('latest_news') }}" class="genric-btn primary-border">Kembali ke Berita Terbaru</a>
                        <section class="border-top mt-4 pt-4" id="komentar" aria-labelledby="comment-heading">
                            <h2 class="h4" id="comment-heading">Komentar <span class="badge badge-light">{{ $comments->total() }}</span></h2>
                            @if (session('comment_status'))<div class="alert alert-info" role="status">{{ session('comment_status') }}</div>@endif
                            @auth
                                <form method="POST" action="{{ route('articles.comments.store', $postId) }}" class="mb-4">
                                    @csrf
                                    <label for="comment-body">Tulis komentar</label>
                                    <textarea class="form-control" name="body" id="comment-body" rows="3" maxlength="1500" required>{{ old('body') }}</textarea>
                                    @error('body')<p class="text-danger" role="alert">{{ $message }}</p>@enderror
                                    <button type="submit" class="genric-btn primary mt-2">Kirim komentar</button>
                                </form>
                            @else
                                <p><a class="text-dark" href="{{ route('login') }}"><u>Masuk untuk berkomentar</u></a>.</p>
                            @endauth
                            @if ($comments->isEmpty())<p class="text-muted">Belum ada komentar.</p>@endif
                            @foreach ($comments as $comment)
                                <article class="card mb-3" id="komentar-{{ $comment->id }}"><div class="card-body">
                                    <h3 class="h6">
                                        @if ($comment->profile_image)<img class="rounded-circle mr-2" width="32" height="32" src="{{ asset($comment->profile_image) }}" alt="" loading="lazy">@endif
                                        {{ $comment->name }}
                                    </h3>
                                    <p class="ins-article-text text-break mb-2">{{ $comment->body }}</p>
                                    @auth
                                        @if (auth()->id() != $comment->user_id)
                                            <form class="d-inline" method="POST" action="{{ route('articles.comments.report', [$postId, $comment->id]) }}">
                                                @csrf
                                                <button type="submit" class="genric-btn primary-border small">Laporkan</button>
                                            </form>
                                        @endif
                                        @can('manage-posts')
                                            <form class="d-inline" method="POST" action="{{ route('articles.comments.destroy', [$postId, $comment->id]) }}" onsubmit="return confirm('Hapus komentar ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="genric-btn primary-border small">Hapus komentar</button>
                                            </form>
                                        @endcan
                                    @endauth
                                </div></article>
                            @endforeach
                            {{ $comments->links('pagination::bootstrap-4') }}
                        </section>
                    </article>
                </div>
            </div>
        </div>
    </main>
    <script>
        document.getElementById('copy-article-url').addEventListener('click', async function () {
            const link = document.getElementById('article-share-url');
            const status = document.getElementById('article-share-status');
            try {
                await navigator.clipboard.writeText(link.value);
                status.textContent = 'Tautan disalin.';
            } catch (error) {
                link.focus();
                link.select();
                status.textContent = 'Tautan dipilih. Salin dengan Ctrl+C atau menu perangkat Anda.';
            }
        });
    </script>
@endsection
