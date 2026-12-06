@extends('landing.layout.app')

@section('content')
    <main>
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
                                <div class="about-img">
                                      <img src="{{ asset($post->image ?? 'news-assets/assets/img/trending/trending_top.jpg') }}" alt="">
                                </div>
                                <div class="section-tittle mb-30 pt-30">
                                     @if (isset($post) && $post->premium) <span class="color1">Eksklusif INS</span> @endif
                                     <h3>{{ $post->title ?? 'Para Ibu di Luar Angkasa' }}</h3>
                                </div>
                                <div class="about-prea">
                                      @if (isset($preview))
                                     <p class="about-pera1 mb-25" style="white-space: pre-line">{{ $preview }}</p>
                                     <div class="single-news mb-30">
                                         <div class="whats-news-caption">
                                                <h4>Artikel Eksklusif INS</h4>
                                                <p>Lanjutkan membaca dengan akses INS Premium. Lingkungan pembayaran pengujian tidak memindahkan uang; akses pengenalan tersedia terpisah tanpa biaya. Newsletter tidak membuka akses premium.</p>
                                                @guest
                                                    <a href="{{ route('login') }}" class="boxed-btn">Masuk untuk membaca</a>
                                                    <a href="{{ route('register') }}" class="boxed-btn">Daftar pembaca</a>
                                                @else
                                                    <a href="{{ route('subscribe.show') }}" class="boxed-btn">Lihat paket dan akses pengenalan</a>
                                                @endguest
                                         </div>
                                     </div>
                                     @elseif (isset($post))
                                    <p class="about-pera1 mb-25" style="white-space: pre-line">{{ $post->body }}</p>
                                    @if ($post->premium)
                                        <p><a href="{{ route('membership.account') }}">Lihat status akses di akun membership</a></p>
                                    @endif
                                    @else
                                    <p class="about-pera1 mb-25">Ibu itu seperti…kancing? Ibu seperti lem. Ibu seperti pinggiran piza. Ibulah yang memastikan semuanya berjalan—sejak kelahiran hingga bekal sekolah.</p>
                                    <p class="about-pera1 mb-25">Ibu itu seperti…kancing? Ibu seperti lem. Ibu seperti pinggiran piza. Ibulah yang memastikan semuanya berjalan—sejak kelahiran hingga bekal sekolah.</p>
                                    <p class="about-pera1 mb-25">
                                        Pahlawanku saat kecil adalah ibuku. Begitu pula bagi semua orang yang kukenal. Para ibu begitu istimewa. Mereka anggun, cerdas, cantik, baik hati…semua yang ingin kita teladani. Pada usia 29 tahun, pujian favoritku adalah ketika orang mengatakan aku mirip ibuku. Melihat diriku menyerupainya, seperti putri di atas, membuatku bangga atas perjalanan hidupku dan bersyukur atas asal-usulku.
                                        Teleskop refraktor menggunakan lensa cembung untuk memfokuskan cahaya pada lensa okuler.
                                        Teleskop reflektor memiliki lensa cekung, yang berarti melengkung ke dalam. Teleskop ini menggunakan cermin untuk memfokuskan gambar yang akhirnya Anda lihat.
                                        Kolimasi adalah istilah untuk ketepatan penyetelan teleskop agar menghasilkan gambar yang jelas dari objek yang Anda amati. Kolimasi yang baik diperlukan agar gambar benda langit tidak keliru.
                                        Apertur adalah istilah untuk ukuran lensa teleskop. Istilah ini penting karena ukuran apertur lensa menentukan kekuatan teleskop. Pembesaran tidak berpengaruh; semuanya bergantung pada apertur.
                                        Pemfokus adalah dudukan yang menjaga lensa okuler teleskop, tempat Anda melihat, tetap pada posisinya. Pemfokus harus stabil dan dalam kondisi baik agar gambar dapat diandalkan.
                                        Dudukan dan baji. Keduanya merujuk pada tripod tempat teleskop berdiri. Dudukan adalah tripod itu sendiri, sedangkan baji adalah alat untuk memasang teleskop pada dudukan.
                                        Ibu itu seperti…kancing? Ibu seperti lem. Ibu seperti pinggiran piza. Ibulah yang memastikan semuanya berjalan—sejak kelahiran hingga bekal sekolah.</p>
                                    @endif
                                </div> 
                                @if (! isset($post))
                                <div class="section-tittle">
                                     <h3>Gaya Daftar Tanpa Nomor?</h3>
                                </div>
                                <div class="about-prea">
                                    <p class="about-pera1 mb-25">Teleskop refraktor menggunakan lensa cembung untuk memfokuskan cahaya pada lensa okuler.
                                        Teleskop reflektor memiliki lensa cekung, yang berarti melengkung ke dalam. Teleskop ini menggunakan cermin untuk memfokuskan gambar yang akhirnya Anda lihat.</p>
                                    <p class="about-pera1 mb-25">Kolimasi adalah istilah untuk ketepatan penyetelan teleskop agar menghasilkan gambar yang jelas dari objek yang Anda amati. Kolimasi yang baik diperlukan agar gambar benda langit tidak keliru.</p>
                                    <p class="about-pera1 mb-25">
                                        Pahlawanku saat kecil adalah ibuku. Begitu pula bagi semua orang yang kukenal. Para ibu begitu istimewa. Mereka anggun, cerdas, cantik, baik hati…semua yang ingin kita teladani. Pada usia 29 tahun, pujian favoritku adalah ketika orang mengatakan aku mirip ibuku. Melihat diriku menyerupainya, seperti putri di atas, membuatku bangga atas perjalanan hidupku dan bersyukur atas asal-usulku.
                                        Teleskop refraktor menggunakan lensa cembung untuk memfokuskan cahaya pada lensa okuler.
                                        Teleskop reflektor memiliki lensa cekung, yang berarti melengkung ke dalam. Teleskop ini menggunakan cermin untuk memfokuskan gambar yang akhirnya Anda lihat.
                                        Kolimasi adalah istilah untuk
                                        Ibu itu seperti…kancing? Ibu seperti lem. Ibu seperti pinggiran piza. Ibulah yang memastikan semuanya berjalan—sejak kelahiran hingga bekal sekolah.</p> 
                                        <p class="about-pera1 mb-25">
                                        Dudukan dan baji. Keduanya merujuk pada tripod tempat teleskop berdiri. Dudukan adalah tripod itu sendiri, sedangkan baji adalah alat untuk memasang teleskop pada dudukan.
                                        Ibu itu seperti…kancing? Ibu seperti lem. Ibu seperti pinggiran piza. Ibulah yang memastikan semuanya berjalan—sejak kelahiran hingga bekal sekolah.</p>
                                        <p class="about-pera1 mb-25">
                                        Dudukan dan baji. Keduanya merujuk pada tripod tempat teleskop berdiri. Dudukan adalah tripod itu sendiri, sedangkan baji adalah alat untuk memasang teleskop pada dudukan.
                                        Ibu itu seperti…kancing? Ibu seperti lem. Ibu seperti pinggiran piza. Ibulah yang memastikan semuanya berjalan—sejak kelahiran hingga bekal sekolah.</p>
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
