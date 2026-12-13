@extends('landing.layout.app')

@section('content')
    <main>
        <div class="about-area pt-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 about-right mb-90">
                        <div class="section-tittle mb-30"><h3>Tentang Kami</h3></div>
                        <div class="about-prea">
                            <p class="about-pera1 mb-25">Indonesia News Special (INS) menyajikan berita Internasional, Lifestyle, Travel, Fashion, dan Sports.</p>
                            <a href="{{ route('latest_news') }}" class="genric-btn primary">Baca Berita Terbaru</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
