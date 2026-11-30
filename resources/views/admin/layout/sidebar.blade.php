<!-- Vertical Nav -->
<div class="hk-menu">
    <!-- Brand -->
    <div class="menu-header"><span>
        <a class="navbar-brand" href="{{ route('admin.index') }}">
             <img class="brand-img img-fluid" src="{{ asset('jampack-assets/dist/img/brand-sm.svg') }}" alt="" />
             <span class="brand-img">INS</span>
        </a>
        <button class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover navbar-toggle" type="button" aria-label="Toggle menu"><span class="icon"><span class="feather-icon"><i data-feather="arrow-left"></i></span></span></button>
    </span></div>
    <!-- /Brand -->
    <!-- Main Menu -->
    <div data-simplebar class="nicescroll-bar"><div class="menu-content-wrap">
        <div class="menu-group"><ul class="navbar-nav flex-column"><li class="nav-item"><a class="nav-link" href="{{ route('home') }}"><span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="home"></i></span></span><span class="nav-link-text">Public home</span></a></li></ul></div>
        <div class="menu-gap"></div>
        <div class="menu-group"><div class="nav-header"><span>Apps</span></div><ul class="navbar-nav flex-column"><li class="nav-item active"><a class="nav-link" href="{{ route('admin.index') }}" aria-current="page"><span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="file-text"></i></span></span><span class="nav-link-text">Blog · Posts</span></a></li></ul></div>
    </div></div>
    <!-- /Main Menu -->
</div>
<div id="hk_menu_backdrop" class="hk-menu-backdrop"></div>
<!-- /Vertical Nav -->
