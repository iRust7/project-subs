@extends('landing.layout.app')

@section('content')
    <main>
        <!-- Lead stories -->
        <section class="trending-area fix pt-30">
            <div class="container">
                <div class="trending-main">
                    <div class="section-tittle mb-20"><h1 class="h3">Sorotan Berita</h1></div>
                    @if ($leadPost)
                        <div class="row">
                            <div class="col-lg-8 mb-30">
                                <article class="weekly2-single">
                                    @if ($leadPost->image)
                                        <a class="d-block weekly2-img" href="{{ route('articles.show', $leadPost->slug) }}" aria-label="{{ $leadPost->title }}">
                                            <img class="img-fluid w-100" src="{{ asset($leadPost->image) }}" alt="">
                                        </a>
                                    @endif
                                    <div class="weekly2-caption">
                                        <span class="color1">{{ $categories[$leadPost->category] ?? 'Berita' }}{{ $leadPost->premium ? ' · Eksklusif INS' : '' }}</span>
                                        <h2 class="h3"><a class="text-dark" href="{{ route('articles.show', $leadPost->slug) }}">{{ $leadPost->title }}</a></h2>
                                    </div>
                                </article>
                            </div>
                            @if ($headlines->isNotEmpty())
                                <div class="col-lg-4 trending-right mb-30">
                                    <div class="section-tittle mb-20"><h3 class="h5">Kabar Terkini</h3></div>
                                    @foreach ($headlines as $post)
                                        <article class="single-top mb-20">
                                            @if ($post->image)
                                                <div class="trend-right-img col-4 p-0">
                                                    <img class="img-fluid" src="{{ asset($post->image) }}" alt="" loading="lazy">
                                                </div>
                                            @endif
                                            <div class="trend-right-cap">
                                                <span class="color1">{{ $categories[$post->category] ?? 'Berita' }}{{ $post->premium ? ' · Eksklusif INS' : '' }}</span>
                                                <h4><a class="text-dark" href="{{ route('articles.show', $post->slug) }}">{{ $post->title }}</a></h4>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @else
                        <p>Belum ada kabar terbaru.</p>
                    @endif
                </div>
            </div>
        </section>

        <!-- What's new and Follow Us (AZ News) -->
        <section class="whats-news-area pt-50 pb-20">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mb-30">
                        <div class="section-tittle mb-20"><h3>Artikel Terbaru</h3></div>
                        <nav class="mb-20" aria-label="Kategori berita">
                            @foreach ($categories as $category => $label)
                                <a class="genric-btn primary-border mb-10" href="{{ route('categori', ['category' => $category]) }}">{{ $label }}</a>
                            @endforeach
                        </nav>
                        <div class="row">
                            @foreach ($latestPosts as $post)
                                <div class="col-sm-6 mb-30">
                                    <article class="single-news">
                                        @if ($post->image)
                                            <div class="whats-news-img"><img class="img-fluid w-100 rounded" src="{{ asset($post->image) }}" alt="" loading="lazy"></div>
                                        @endif
                                        <div class="whats-news-caption pt-15">
                                            <span class="color1">{{ $categories[$post->category] ?? 'Berita' }}{{ $post->premium ? ' · Eksklusif INS' : '' }}</span>
                                            <h4><a class="text-dark" href="{{ route('articles.show', $post->slug) }}">{{ $post->title }}</a></h4>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                        <a class="genric-btn primary" href="{{ route('latest_news') }}">Lihat semua berita terbaru</a>
                    </div>
                    <aside class="col-lg-4 mb-30">
                        <div class="section-tittle mb-20"><h3>Ikuti Kami</h3></div>
                        <div class="single-follow mb-30">
                            <div class="single-box">
                                @foreach ($socialChannels as $channel)
                                    <div class="follow-us d-flex align-items-center">
                                        <div class="follow-social"><img src="{{ asset('news-assets/assets/img/news/'.$channel['icon']) }}" alt=""></div>
                                        <div class="follow-count">
                                            @if ($channel['url'])
                                                <span><a class="text-dark" href="{{ $channel['url'] }}">{{ $channel['name'] }}</a></span>
                                            @else
                                                <span>{{ $channel['name'] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @if (! $hasSocialLinks)
                            <p>Tautan akun resmi belum tersedia.</p>
                        @endif
                        <a class="genric-btn primary-border" href="#newsletter-form-email">Daftar Buletin INS</a>
                        <!-- News poster placement from the AZ News homepage -->
                        <div class="card mt-4">
                            <div class="text-center bg-white py-2">
                                <img class="img-fluid px-2" width="190" src="{{ asset('news-assets/assets/img/logo/indonews-special-editorial-masthead.png') }}" alt="Indonesia News Special" loading="lazy">
                            </div>
                            <div class="card-body bg-dark rounded-bottom">
                                <span class="badge badge-warning mb-2">INS PREMIUM</span>
                                <h3 class="h5 text-white">Baca cerita eksklusif</h3>
                                <p class="text-white small mb-3">Ikuti liputan Internasional dan baca artikel lengkap dengan akses INS Premium.</p>
                                <a class="genric-btn primary-border radius" href="{{ route('subscribe.show') }}">Jelajahi INS Premium</a>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        @if ($categoryPosts)
            <section class="weekly2-news-area gray-bg pt-50 pb-20">
                <div class="container">
                    <div class="section-tittle mb-30"><h3>Pilihan per Kategori</h3></div>
                    <div class="row">
                        @foreach ($categoryPosts as $category => $post)
                            <div class="col-sm-6 col-md-4 col-lg mb-30">
                                <article class="weekly2-single h-100">
                                    @if ($post->image)
                                        <div class="weekly2-img"><img class="img-fluid w-100" src="{{ asset($post->image) }}" alt="" loading="lazy"></div>
                                    @endif
                                    <div class="weekly2-caption">
                                        <span class="color1"><a class="text-dark" href="{{ route('categori', ['category' => $category]) }}">{{ $categories[$category] }}</a></span>
                                        @if ($post->premium)<p>Eksklusif INS</p>@endif
                                        <h4><a class="text-dark" href="{{ route('articles.show', $post->slug) }}">{{ $post->title }}</a></h4>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if ($premiumPosts->isNotEmpty())
            <section class="recent-articles pt-50 pb-50">
                <div class="container">
                    <div class="section-tittle mb-20"><h3>Eksklusif INS</h3></div>
                    <div class="row">
                        @foreach ($premiumPosts as $post)
                            <div class="col-md-4 mb-30">
                                <article class="weekly2-single">
                                    @if ($post->image)
                                        <div class="weekly2-img"><img class="img-fluid w-100" src="{{ asset($post->image) }}" alt="" loading="lazy"></div>
                                    @endif
                                    <div class="weekly2-caption">
                                        <span class="color1">{{ $categories[$post->category] ?? 'Berita' }} · Eksklusif INS</span>
                                        <h4><a class="text-dark" href="{{ route('articles.show', $post->slug) }}">{{ $post->title }}</a></h4>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                    <a class="genric-btn primary-border" href="{{ route('subscribe.show') }}">Lihat INS Premium</a>
                </div>
            </section>
        @endif
    </main>
@endsection
