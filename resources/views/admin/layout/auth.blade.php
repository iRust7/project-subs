<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Indonesia News Special</title>
    <link rel="shortcut icon" href="{{ asset('drezoc-assets/images/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('drezoc-assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('drezoc-assets/css/theme.min.css') }}">
</head>
<body class="bg-primary">
    <main class="container">
        <div class="d-flex align-items-center min-vh-100">
            <div class="w-100 bg-white shadow-lg rounded my-5">
                <div class="row no-gutters">
                    <div class="col-lg-5 d-none d-lg-flex flex-column align-items-center justify-content-center bg-light rounded-left p-4 text-center">
                        <a href="{{ route('home') }}"><img class="img-fluid" width="240" src="{{ asset('news-assets/assets/img/logo/indonews-special-editorial-masthead.png') }}" alt="Indonesia News Special"></a>
                        <p class="text-muted mt-3 mb-0">Berita Terkini Indonesia</p>
                    </div>
                    <div class="col-lg-7 p-4 p-md-5">
                        <div class="d-lg-none text-center mb-4">
                            <a href="{{ route('home') }}"><img class="img-fluid" width="200" src="{{ asset('news-assets/assets/img/logo/indonews-special-editorial-masthead.png') }}" alt="Indonesia News Special"></a>
                        </div>
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
