    <!-- Preloader Start -->
    <!-- <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    INS
                </div>
            </div>
        </div>
    </div> -->
    <!-- Preloader Start -->

    <header>
        <!-- Header Start -->
       <div class="header-area">
            <div class="main-header ">
                <div class="header-top black-bg d-none d-md-block">
                   <div class="container">
                       <div class="col-xl-12">
                            <div class="row d-flex justify-content-between align-items-center">
                                <div class="header-info-left">
                                    <ul>
                                        <li><img src="{{ asset('news-assets/assets/img/icon/header_icon1.png') }}" alt="">34ºc, Cerah </li>
                                        <li><img src="{{ asset('news-assets/assets/img/icon/header_icon1.png') }}" alt="">Selasa, 18 Juni 2019</li>
                                    </ul>
                                </div>
                                <div class="header-info-right">
                                    <ul class="header-social">
                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                       <li> <a href="#"><i class="fab fa-pinterest-p"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                       </div>
                   </div>
                </div>
                <div class="header-mid d-none d-md-block">
                   <div class="container">
                        <div class="row d-flex align-items-center">
                            <!-- Logo -->
                            <div class="col-xl-3 col-lg-3 col-md-3">
                                <div class="logo">
                                     <a href="{{ route('home') }}" title="Indonesia News Special"><img src="{{ asset('news-assets/assets/img/logo/logo.png') }}" alt="Indonesia News Special"> <span>INS</span></a>
                                </div>
                            </div>
                            <div class="col-xl-9 col-lg-9 col-md-9">
                                <div class="header-banner f-right ">
                                    <img src="{{ asset('news-assets/assets/img/hero/header_card.jpg') }}" alt="">
                                </div>
                            </div>
                        </div>
                   </div>
                </div>
               <div class="header-bottom header-sticky">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-xl-10 col-lg-10 col-md-12 header-flex">
                                <!-- sticky -->
                                    <div class="sticky-logo">
                                          <a href="{{ route('home') }}" title="Indonesia News Special"><img src="{{ asset('news-assets/assets/img/logo/logo.png') }}" alt="Indonesia News Special"> <span>INS</span></a>
                                    </div>
                                <!-- Main-menu -->
                                <div class="main-menu d-none d-md-block">
                                    <nav>
                                        <ul id="navigation">
                                            <li><a href="{{ route('home') }}">Beranda</a></li>
                                             <li><a href="{{ route('categori') }}">Kategori</a></li>
                                             <li><a href="{{ route('about') }}">Tentang</a></li>
                                             <li><a href="{{ route('latest_news') }}">Berita Terbaru</a></li>
                                             <li><a href="{{ route('contact') }}">Kontak</a></li>
                                            <li><a href="#">Halaman</a>
                                                <ul class="submenu">
                                                      <li><a href="{{ route('subscribe.show') }}">INS Premium</a></li>
                                                      @auth <li><a href="{{ route('membership.account') }}">Akun Membership</a></li> @endauth
                                                      <li><a href="{{ route('admin.index') }}">Kelola Berita</a></li>
                                                     <li><a href="{{ route('blog') }}">Blog</a></li>
                                                     <li><a href="{{ route('single-blog') }}">Detail Blog</a></li>
                                                     <li><a href="{{ route('details') }}">Detail Kategori</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-2 col-md-4">
                                <div class="header-right-btn f-right d-none d-lg-block">
                                    <i class="fas fa-search special-tag"></i>
                                    <div class="search-box">
                                        <form action="#">
                                            <input type="text" placeholder="Cari">

                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- Mobile Menu -->
                            <div class="col-12">
                                <div class="mobile_menu d-block d-md-none"></div>
                            </div>
                        </div>
                    </div>
               </div>
            </div>
       </div>
        <!-- Header End -->
    </header>
