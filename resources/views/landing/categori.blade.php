@extends('landing.layout.app')

@section('content')
    <main>
        <section class="whats-news-area pt-50 pb-50">
            <div class="container">
                <div class="section-tittle mb-30"><h3>Kabar Terbaru{{ $category ? ' — '.$categories[$category] : '' }}</h3></div>
                <nav class="mb-30" aria-label="Kategori berita">
                    <a class="genric-btn {{ $category === null ? 'primary' : 'primary-border' }} mb-10" href="{{ route('categori') }}" @if ($category === null) aria-current="page" @endif>Semua</a>
                    @foreach ($categories as $value => $label)
                        <a class="genric-btn {{ $category === $value ? 'primary' : 'primary-border' }} mb-10" href="{{ route('categori', ['category' => $value]) }}" @if ($category === $value) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                </nav>
                @if ($posts->isEmpty())<p>Belum ada kabar terbaru.</p>@endif
                <div class="row">
                    @foreach ($posts as $post)
                        <div class="col-md-6 col-lg-4 mb-30">
                            <article class="single-news">
                                @if ($post->image)
                                    <div class="whats-news-img"><img class="ins-news-card-image" src="{{ asset($post->image) }}" alt="" loading="lazy"></div>
                                @endif
                                <div class="whats-news-caption pt-15">
                                    <span class="color1">{{ $categories[$post->category] ?? 'Berita' }}{{ $post->premium ? ' · Eksklusif INS' : '' }}</span>
                                    <h4><a class="text-dark" href="{{ route('articles.show', $post->slug) }}">{{ $post->title }}</a></h4>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                <nav class="d-flex justify-content-between" aria-label="Halaman berita">
                    @if ($posts->previousPageUrl())<a class="genric-btn primary-border" href="{{ $posts->previousPageUrl() }}">Sebelumnya</a>@endif
                    @if ($posts->nextPageUrl())<a class="genric-btn primary-border ml-auto" href="{{ $posts->nextPageUrl() }}">Berikutnya</a>@endif
                </nav>
            </div>
        </section>
    </main>
@endsection
