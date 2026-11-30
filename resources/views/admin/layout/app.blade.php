<!DOCTYPE html>
<!--
Jampack
Author: Hencework
Contact: contact@hencework.com
-->
<html lang="en">
@include('admin.layout.head')
<body>
    <!-- Wrapper -->
    <div class="hk-wrapper" data-layout="vertical" data-layout-style="collapsed" data-menu="light" data-footer="simple" data-hover="active">
        @include('admin.layout.topbar')
        @include('admin.layout.sidebar')
        <!-- Main Content -->
        <div class="hk-pg-wrapper pb-0"><div class="hk-pg-body py-0">
            @yield('content')
        </div><!-- /Page Body --></div>
        <!-- /Main Content -->
    </div>
    <!-- /Wrapper -->
    @include('admin.layout.scripts')
</body>
</html>
