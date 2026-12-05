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
                                        <li>Berita Terkini Indonesia</li>
                                        <li>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</li>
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
                                             <li><a href="{{ route('subscribe.show') }}">INS Premium</a></li>
                                             <li><a href="{{ route('blog') }}">Halaman</a>
                                                 <ul class="submenu">
                                                       @auth <li><a href="{{ route('membership.account') }}">Akun Membership</a></li> @endauth
                                                        @guest
                                                            <li><a href="{{ route('login') }}">Masuk</a></li>
                                                            <li><a href="{{ route('register') }}">Daftar pembaca</a></li>
                                                        @endguest
                                                       @can('manage-posts') <li><a href="{{ route('admin.index') }}">Kelola Berita</a></li> @endcan
                                                     <li><a href="{{ route('blog') }}">Blog</a></li>
                                                     <li><a href="{{ route('single-blog') }}">Detail Blog</a></li>
                                                     <li><a href="{{ route('details') }}">Detail Kategori</a></li>
                                                 </ul>
                                             </li>
                                             @auth
                                                 <li><a href="{{ route('membership.account') }}">{{ auth()->user()->name }}</a></li>
                                                 <li><form method="POST" action="{{ route('logout') }}">@csrf <button type="submit" class="genric-btn primary-border">Keluar</button></form></li>
                                             @endauth
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                             <div class="col-xl-2 col-lg-2 col-md-4 d-none d-lg-block">
                                 <div class="button-group-area">
                                     @guest
                                         <a href="{{ route('login') }}" class="genric-btn primary-border">Masuk</a>
                                         <a href="{{ route('register') }}" class="genric-btn primary-border">Daftar</a>
                                     @else
                                         <a href="{{ route('membership.account') }}" class="genric-btn primary-border">Membership</a>
                                     @endguest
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
