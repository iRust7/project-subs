<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login | Indonesia News Special</title><link href="{{ asset('jampack-assets/dist/css/style.css') }}" rel="stylesheet"><link href="{{ asset('jampack-assets/dist/css/charcoal.css') }}" rel="stylesheet"></head>
<body>
<div class="hk-wrapper hk-pg-auth" data-footer="simple"><div class="hk-pg-wrapper py-0"><div class="hk-pg-body py-0"><div class="container-fluid"><div class="row auth-split">
    <div class="col-xl-5 col-lg-6 col-md-7 position-relative mx-auto"><div class="auth-content flex-column pt-8 pb-md-8 pb-13">
        <div class="text-center mb-7"><a class="navbar-brand me-0" href="{{ route('home') }}" title="Indonesia News Special"><img class="brand-img d-inline-block" src="{{ asset('news-assets/assets/img/logo/indonews-special-editorial-masthead.png') }}" alt="Indonesia News Special"></a></div>
        <form class="w-100" method="POST" action="{{ route('login.store') }}">@csrf
            <div class="row"><div class="col-xl-7 col-sm-10 mx-auto">
                <div class="text-center mb-4"><h4>Masuk ke akun Anda</h4><p>Akses kembali bacaan tersimpan dan artikel Eksklusif INS yang sudah aktif di akun Anda.</p></div>
                @if ($errors->any()) <div class="alert alert-danger" role="alert">Email atau kata sandi tidak sesuai.</div> @endif
                <div class="row gx-3">
                    <div class="form-group col-lg-12"><div class="form-label-group"><label for="email">Email</label></div><input id="email" name="email" class="form-control" placeholder="Alamat email" value="{{ old('email') }}" type="email" required autocomplete="username"></div>
                    <div class="form-group col-lg-12"><div class="form-label-group"><label for="password">Kata sandi</label></div><div class="input-group password-check"><span class="input-affix-wrapper affix-wth-text"><input id="password" name="password" class="form-control" placeholder="Masukkan kata sandi" type="password" required autocomplete="current-password"></span></div></div>
                </div>
                <button type="submit" class="btn btn-primary btn-uppercase btn-block">Masuk</button>
                <p class="p-xs mt-2 text-center">Belum punya akun pembaca? <a href="{{ route('register') }}"><u>Daftar sekarang</u></a></p>
            </div></div>
        </form>
    </div></div>
    <div class="col-xl-7 col-lg-6 col-md-5 col-sm-10 d-md-block d-none position-relative bg-primary-light-5"><div class="auth-content flex-column text-center py-8"><div class="row"><div class="col-xxl-7 col-xl-8 col-lg-11 mx-auto"><img class="img-fluid w-sm-40 w-50 mb-4" src="{{ asset('news-assets/assets/img/logo/indonews-special-editorial-masthead.png') }}" alt="Indonesia News Special"><h2 class="mb-4">Berita yang tetap bersama Anda</h2><p>Simpan akses akun untuk melanjutkan membaca, mengelola membership, dan menikmati artikel Eksklusif INS saat akses tersedia.</p></div></div></div></div>
</div></div></div></div></div>
</body></html>
