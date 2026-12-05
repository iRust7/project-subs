<!-- Top Navbar -->
<nav class="hk-navbar navbar navbar-expand-xl navbar-light fixed-top">
    <div class="container-fluid">
        <!-- Start Nav -->
        <div class="nav-start-wrap">
            <button class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover navbar-toggle d-xl-none" type="button" aria-label="Toggle menu"><span class="icon"><span class="feather-icon"><i data-feather="align-left"></i></span></span></button>
            <span class="ms-3">{{ auth()->user()->name }}</span>
        </div>
        <!-- /Start Nav -->
        <!-- End Nav -->
        <div class="nav-end-wrap"><ul class="navbar-nav flex-row"><li class="nav-item"><a class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover" href="{{ route('home') }}" aria-label="Public home"><span class="icon"><span class="feather-icon"><i data-feather="home"></i></span></span></a></li><li class="nav-item"><form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="btn btn-link">Logout</button></form></li></ul></div>
        <!-- /End Nav -->
    </div>
</nav>
<!-- /Top Navbar -->
