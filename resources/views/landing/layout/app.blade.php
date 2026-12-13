<!doctype html>
<html class="no-js" lang="id">
    <head>
        {{-- Shared landing metadata and styles end at the head boundary. --}}
        @include('landing.layout.head')
    </head>
    <body>
        {{-- Page-specific markup belongs between the shared header and footer. --}}
        @include('landing.layout.header')
        @yield('content')
        @include('landing.layout.footer')
        {{-- Shared landing scripts load after page content. --}}
        @include('landing.layout.scripts')
    </body>
</html>
