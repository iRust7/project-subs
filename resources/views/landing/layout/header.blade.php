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
                            <div class="col-12 py-2 text-left">
                                <a class="d-inline-block" href="{{ route('home') }}" title="Indonesia News Special">
                                    <img class="img-fluid" width="220" src="{{ asset('news-assets/assets/img/logo/indonews-special-editorial-masthead.png') }}" alt="Indonesia News Special">
                                </a>
                            </div>
                        </div>
                   </div>
                </div>
               <div class="header-bottom header-sticky">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-12 header-flex">
                                <!-- sticky -->
                                    <div class="sticky-logo">
                                          <a href="{{ route('home') }}" title="Indonesia News Special"><img src="{{ asset('news-assets/assets/img/logo/logo.png') }}" alt="Indonesia News Special"> <span>INS</span></a>
                                    </div>
                                <!-- Main-menu -->
                                <div class="main-menu d-none d-md-block">
                                    <nav>
                                        <ul id="navigation">
                                            <li><a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" class="font-weight-bold" @endif>Beranda</a></li>
                                             <li><a href="{{ route('latest_news') }}" @if (request()->routeIs('latest_news')) aria-current="page" class="font-weight-bold" @endif>Berita Terbaru</a></li>
                                             <li><a href="{{ route('categori') }}" @if (request()->routeIs('categori')) aria-current="page" class="font-weight-bold" @endif>Kategori</a></li>
                                             <li><a href="{{ route('subscribe.show') }}" @if (request()->routeIs('subscribe.show')) aria-current="page" class="font-weight-bold" @endif>INS Premium</a></li>
                                             <li><a href="{{ route('about') }}">Tentang INS</a>
                                                 <ul class="submenu">
                                                     <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                                                      <li><a href="{{ route('blog') }}">Blog</a></li>
                                                     <li><a href="{{ route('contact') }}">Kontak</a></li>
                                                 </ul>
                                             </li>
                                             @guest
                                                 <li><a href="{{ route('login') }}">Masuk</a></li>
                                             @else
                                                 <li><a href="{{ route('membership.account') }}" aria-label="Akun {{ auth()->user()->name }}">Akun Saya</a></li>
                                                 @can('manage-posts') <li><a href="{{ route('admin.index') }}">Kelola Berita</a></li> @endcan
                                                 <li><form method="POST" action="{{ route('logout') }}">@csrf <button type="submit" class="genric-btn primary-border">Keluar</button></form></li>
                                             @endguest
                                        </ul>
                                    </nav>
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
