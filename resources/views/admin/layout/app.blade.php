<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Berita | Indonesia News Special</title>
    <link rel="shortcut icon" href="{{ asset('drezoc-assets/images/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('drezoc-assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('drezoc-assets/css/icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('drezoc-assets/css/theme.min.css') }}">
</head>
<body>
    <!-- Drezoc vertical layout -->
    <div id="layout-wrapper">
        <!-- Left Sidebar Start -->
        <aside class="vertical-menu">
            <div data-simplebar class="h-100">
                <div class="navbar-brand-box">
                    <a href="{{ route('admin.index') }}" class="logo">
                        <span><img src="{{ asset('news-assets/assets/img/logo/indonews-special-editorial-masthead.png') }}" alt="Indonesia News Special" height="32"></span>
                        <i class="text-dark font-weight-bold">INS</i>
                    </a>
                </div>
                <nav id="sidebar-menu" aria-label="Menu redaksi">
                    <ul class="metismenu list-unstyled" id="side-menu">
                        <li class="menu-title">Redaksi INS</li>
                        <li><a href="{{ route('admin.index') }}"><i class="feather-home" aria-hidden="true"></i><span>Dashboard</span></a></li>
                        <li><a href="{{ route('admin.posts.create') }}"><i class="feather-edit" aria-hidden="true"></i><span>Tulis Artikel</span></a></li>
                        <li class="menu-title">Pembaca dan Pesanan</li>
                        <li><a href="{{ route('admin.members') }}"><i class="feather-users" aria-hidden="true"></i><span>Pembaca</span></a></li>
                        <li><a href="{{ route('admin.payments') }}"><i class="feather-credit-card" aria-hidden="true"></i><span>Transaksi</span></a></li>
                        <li><a href="{{ route('admin.newsletter') }}"><i class="feather-mail" aria-hidden="true"></i><span>Buletin</span></a></li>
                        <li><a href="{{ route('home') }}"><i class="feather-external-link" aria-hidden="true"></i><span>Lihat Situs</span></a></li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Main content and top bar -->
        <div class="main-content">
            <header id="page-topbar">
                <div class="navbar-header">
                    <div class="d-flex align-items-center">
                        <button type="button" class="btn btn-sm mr-2 d-lg-none header-item" id="vertical-menu-btn" aria-label="Buka menu redaksi">
                            <i class="fa fa-fw fa-bars" aria-hidden="true"></i>
                        </button>
                        <div class="header-breadcumb">
                            <p class="header-pretitle d-none d-md-block">Redaksi INS</p>
                            <h1 class="header-title h4 mb-0">@yield('page-title', 'Dashboard')</h1>
                        </div>
                    </div>
                    <div class="dropdown ml-2">
                        <button type="button" class="btn header-item" id="page-header-user-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Menu akun">
                            <i class="mdi mdi-account-circle-outline align-middle" aria-hidden="true"></i>
                            <span class="d-none d-md-inline-block ml-1">{{ auth()->user()->name }}</span>
                            <i class="mdi mdi-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="page-header-user-dropdown">
                            <a class="dropdown-item" href="{{ route('home') }}">Lihat situs publik</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item" type="submit">Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            <main class="page-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </main>
            <footer class="footer"><div class="container-fluid">Indonesia News Special</div></footer>
        </div>
    </div>
    <div class="menu-overlay" aria-hidden="true"></div>

    <!-- Drezoc core scripts -->
    <script src="{{ asset('drezoc-assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('drezoc-assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('drezoc-assets/js/metismenu.min.js') }}"></script>
    <script src="{{ asset('drezoc-assets/js/waves.js') }}"></script>
    <script src="{{ asset('drezoc-assets/js/simplebar.min.js') }}"></script>
    <script src="{{ asset('drezoc-assets/js/theme.js') }}"></script>
</body>
</html>
