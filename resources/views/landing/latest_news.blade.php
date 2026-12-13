@extends('landing.layout.app')

@section('content')
    <main>
        <section class="weekly2-news-area pt-50 pb-50">
            <div class="container">
                <div class="section-tittle mb-30"><h3>{{ $heading }}</h3></div>
                @if ($posts->isEmpty())<p>Belum ada kabar terbaru.</p>@endif
                <div class="row">
                    @foreach ($posts as $post)
                        <div class="col-md-6 col-lg-4 mb-30">
                            <article class="weekly2-single">
                                @if ($post->image)
                                    <div class="weekly2-img"><img class="ins-news-card-image" src="{{ asset($post->image) }}" alt="" loading="lazy"></div>
                                @endif
                                <div class="weekly2-caption">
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
