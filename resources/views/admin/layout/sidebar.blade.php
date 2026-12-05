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
        <div class="menu-group"><div class="nav-header"><span>Apps</span></div><ul class="navbar-nav flex-column">
            <li class="nav-item {{ request()->routeIs('admin.index', 'admin.posts.*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.index') }}" @if(request()->routeIs('admin.index', 'admin.posts.*')) aria-current="page" @endif><span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="file-text"></i></span></span><span class="nav-link-text">Blog · Posts</span></a></li>
            <li class="nav-item {{ request()->routeIs('admin.members') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.members') }}" @if(request()->routeIs('admin.members')) aria-current="page" @endif><span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="users"></i></span></span><span class="nav-link-text">Members</span></a></li>
            <li class="nav-item {{ request()->routeIs('admin.payments') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.payments') }}" @if(request()->routeIs('admin.payments')) aria-current="page" @endif><span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="credit-card"></i></span></span><span class="nav-link-text">Payments</span></a></li>
            <li class="nav-item {{ request()->routeIs('admin.newsletter') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin.newsletter') }}" @if(request()->routeIs('admin.newsletter')) aria-current="page" @endif><span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="inbox"></i></span></span><span class="nav-link-text">Newsletter</span></a></li>
        </ul></div>
    </div></div>
    <!-- /Main Menu -->
</div>
<div id="hk_menu_backdrop" class="hk-menu-backdrop"></div>
<!-- /Vertical Nav -->
