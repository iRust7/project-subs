@extends('landing.layout.app')

@section('content')
    <main>
        <!-- Start Youtube -->
        <div class="youtube-area">
            <div class="container">
                <!-- Hot Aimated News Tittle-->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="trending-tittle">
                            <strong>Sedang Tren</strong>
                            <!-- <p>Rem ipsum dolor sit amet, consectetur adipisicing elit.</p> -->
                            <div class="trending-animated">
                                <ul id="js-news" class="js-hidden">
                                    <li class="news-item">Bangladesh, contoh teks pengisi tanpa informasi berita.</li>
                                    <li class="news-item">Spondon IT, contoh teks pengisi.......</li>
                                    <li class="news-item">Contoh teks pengisi tanpa informasi berita.</li>
                                </ul>
                            </div>
                            
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="video-items-active">
                            <div class="video-items text-center">
                                <iframe src="https://www.youtube.com/embed/CicQIuG8hBo" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                            <div class="video-items text-center">
                                <iframe  src="https://www.youtube.com/embed/rIz00N40bag" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                            <div class="video-items text-center">
                                <iframe src="https://www.youtube.com/embed/CONfhrASy44" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                            <div class="video-items text-center">
                                <iframe src="https://www.youtube.com/embed/lq6fL2ROWf8" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                            <div class="video-items text-center">
                                <iframe src="https://www.youtube.com/embed/0VxlQlacWV4" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="video-info">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="video-caption">
                                <div class="top-caption">
                                    <span class="color1">Politik</span>
                                </div>
                                <div class="bottom-caption">
                                    <h2>Selamat Datang di Kontes Pemenang Model Terbaik Look of the Year</h2>
                                    <p>Teks pengisi tanpa informasi berita. Teks pengisi tanpa informasi berita. Teks pengisi tanpa informasi berita.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="testmonial-nav text-center">
                                <div class="single-video">
                                    <iframe  src="https://www.youtube.com/embed/CicQIuG8hBo" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                    <div class="video-intro">
                                        <h4>Selamat Datang di Kontes Pemenang Model Terbaik</h4>
                                    </div>
                                </div>
                                <div class="single-video">
                                    <iframe  src="https://www.youtube.com/embed/rIz00N40bag" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                    <div class="video-intro">
                                        <h4>Selamat Datang di Kontes Pemenang Model Terbaik</h4>
                                    </div>
                                </div>
                                <div class="single-video">
                                    <iframe src="https://www.youtube.com/embed/CONfhrASy44" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                    <div class="video-intro">
                                        <h4>Selamat Datang di Kontes Pemenang Model Terbaik</h4>
                                    </div>
                                </div>
                                <div class="single-video">
                                    <iframe src="https://www.youtube.com/embed/lq6fL2ROWf8" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                    <div class="video-intro">
                                        <h4>Selamat Datang di Kontes Pemenang Model Terbaik</h4>
                                    </div>
                                </div>
                                <div class="single-video">
                                    <iframe src="https://www.youtube.com/embed/0VxlQlacWV4" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                    <div class="video-intro">
                                        <h4>Selamat Datang di Kontes Pemenang Model Terbaik</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
         <!-- End Start youtube -->
        <!-- About US Start -->
        <div class="about-area">
            <div class="container">
                    <!-- Hot Aimated News Tittle-->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="trending-tittle">
                                <strong>Sedang Tren</strong>
                                <!-- <p>Rem ipsum dolor sit amet, consectetur adipisicing elit.</p> -->
                                <div class="trending-animated">
                                    <ul id="js-news" class="js-hidden">
                                        <li class="news-item">Bangladesh, contoh teks pengisi tanpa informasi berita.</li>
                                        <li class="news-item">Spondon IT, contoh teks pengisi.......</li>
                                        <li class="news-item">Contoh teks pengisi tanpa informasi berita.</li>
                                    </ul>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                   <div class="row">
                        <div class="col-lg-8">
                            <!-- Trending Tittle -->
                            <div class="about-right mb-90">
                                @if ($posts->isNotEmpty())
                                    @foreach ($posts as $post)
                                        <div class="section-tittle mb-30 pt-30">
                                            @if ($post->premium) <span class="color1">Eksklusif INS</span> @endif
                                            <h3><a href="{{ route('articles.show', $post->slug) }}">{{ $post->title }}</a></h3>
                                        </div>
                                    @endforeach
                                @else
                                <div class="about-img">
                                     <img src="{{ asset('news-assets/assets/img/trending/trending_top.jpg') }}" alt="">
                                </div>
                                <div class="section-tittle mb-30 pt-30">
                                    <h3>Para Ibu Hadir di Luar Angkasa</h3>
                                </div>
                                <div class="about-prea">
                                    <p class="about-pera1 mb-25">Ibu itu seperti…kancing? Ibu seperti lem. Ibu seperti pinggiran piza. Ibulah yang memastikan semuanya berjalan—sejak kelahiran hingga bekal sekolah.</p>
                                    <p class="about-pera1 mb-25">Ibu itu seperti…kancing? Ibu seperti lem. Ibu seperti pinggiran piza. Ibulah yang memastikan semuanya berjalan—sejak kelahiran hingga bekal sekolah.</p>
                                    <p class="about-pera1 mb-25">
                                        Pahlawanku saat kecil adalah ibuku. Begitu pula bagi semua orang yang kukenal. Para ibu begitu istimewa. Mereka anggun, cerdas, cantik, baik hati…semua yang ingin kita teladani. Pada usia 29 tahun, pujian favoritku adalah ketika orang mengatakan aku mirip ibuku. Melihat diriku menyerupainya, seperti putri di atas, membuatku bangga atas perjalanan hidupku dan bersyukur atas asal-usulku.
                                        Teleskop refraktor menggunakan lensa cembung untuk memfokuskan cahaya pada lensa okuler.
                                        Teleskop reflektor memiliki lensa cekung; teks sumber terpotong pada bagian ini. Dudukan adalah tripod itu sendiri dan baji adalah alat untuk memasang teleskop pada dudukan.
                                        Ibu itu seperti…kancing? Ibu seperti lem. Ibu seperti pinggiran piza. Ibulah yang memastikan semuanya berjalan—sejak kelahiran hingga bekal sekolah.</p>
                                </div> 
                                <div class="section-tittle">
                                    <h3>Gaya Daftar Tanpa Nomor?</h3>
                                </div>
                                <div class="social-share pt-30">
                                    <div class="section-tittle">
                                        <h3 class="mr-20">Bagikan:</h3>
                                        <ul>
                                             <li><a href="#"><img src="{{ asset('news-assets/assets/img/news/icon-ins.png') }}" alt=""></a></li>
                                             <li><a href="#"><img src="{{ asset('news-assets/assets/img/news/icon-fb.png') }}" alt=""></a></li>
                                             <li><a href="#"><img src="{{ asset('news-assets/assets/img/news/icon-tw.png') }}" alt=""></a></li>
                                             <li><a href="#"><img src="{{ asset('news-assets/assets/img/news/icon-yo.png') }}" alt=""></a></li>
                                        </ul>
                                    </div>
                                </div>
                                @endif
                            </div>
                            <!-- From -->
                            <div class="row">
                                <div class="col-lg-8">
                                    <form class="form-contact mb-80" onsubmit="return false" novalidate="novalidate">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <textarea class="form-control w-100 error" name="message" id="message" cols="30" rows="9" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Tulis pesan'" placeholder="Tulis pesan"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <input class="form-control error" name="name" id="name" type="text" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Masukkan nama'" placeholder="Masukkan nama">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <input class="form-control error" name="email" id="email" type="email" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Masukkan alamat email'" placeholder="Email">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <input class="form-control error" name="subject" id="subject" type="text" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Masukkan subjek'" placeholder="Masukkan subjek">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group mt-3">
                                            <button type="submit" class="button button-contactForm boxed-btn" disabled title="Formulir kontak tidak tersedia">Kirim</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <!-- Section Tittle -->
                            <div class="section-tittle mb-40">
                                <h3>Ikuti Kami</h3>
                            </div>
                            <!-- Flow Socail -->
                            <div class="single-follow mb-45">
                                <div class="single-box">
                                    <div class="follow-us d-flex align-items-center">
                                        <div class="follow-social">
                                             <a href="#"><img src="{{ asset('news-assets/assets/img/news/icon-fb.png') }}" alt=""></a>
                                        </div>
                                        <div class="follow-count">  
                                            <span>8,045</span>
                                            <p>Penggemar</p>
                                        </div>
                                    </div> 
                                    <div class="follow-us d-flex align-items-center">
                                        <div class="follow-social">
                                             <a href="#"><img src="{{ asset('news-assets/assets/img/news/icon-tw.png') }}" alt=""></a>
                                        </div>
                                        <div class="follow-count">
                                            <span>8,045</span>
                                            <p>Penggemar</p>
                                        </div>
                                    </div>
                                        <div class="follow-us d-flex align-items-center">
                                        <div class="follow-social">
                                             <a href="#"><img src="{{ asset('news-assets/assets/img/news/icon-ins.png') }}" alt=""></a>
                                        </div>
                                        <div class="follow-count">
                                            <span>8,045</span>
                                            <p>Penggemar</p>
                                        </div>
                                    </div>
                                    <div class="follow-us d-flex align-items-center">
                                        <div class="follow-social">
                                             <a href="#"><img src="{{ asset('news-assets/assets/img/news/icon-yo.png') }}" alt=""></a>
                                        </div>
                                        <div class="follow-count">
                                            <span>8,045</span>
                                            <p>Penggemar</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- New Poster -->
                            <div class="news-poster d-none d-lg-block">
                                 <img src="{{ asset('news-assets/assets/img/news/news_card.jpg') }}" alt="">
                            </div>
                        </div>
                   </div>
            </div>
        </div>
        <!-- About US End -->
    </main>
@endsection
