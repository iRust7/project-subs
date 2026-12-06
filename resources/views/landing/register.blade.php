<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Daftar pembaca | Indonesia News Special</title><link href="{{ asset('jampack-assets/dist/css/style.css') }}" rel="stylesheet"><link href="{{ asset('jampack-assets/dist/css/charcoal.css') }}" rel="stylesheet"></head>
<body>
<div class="hk-wrapper hk-pg-auth" data-footer="simple"><div class="hk-pg-wrapper py-0"><div class="hk-pg-body py-0"><div class="container-fluid"><div class="row auth-split">
    <div class="col-xl-5 col-lg-6 col-md-5 d-md-block d-none position-relative bg-primary-light-5"><div class="auth-content py-8"><div class="row"><div class="col-xxl-8 mx-auto"><div class="text-center"><img class="img-fluid w-sm-40 w-50 mb-4" src="{{ asset('news-assets/assets/img/logo/indonews-special-editorial-masthead.png') }}" alt="Indonesia News Special"><h3 class="mb-2">Ruang baca untuk pembaca yang kembali</h3><p>Buat akun untuk menyimpan akses, melihat pesanan, dan mengelola artikel Eksklusif INS yang telah aktif.</p></div><ul class="list-icon mt-4"><li class="mb-1"><p><span>Akun pembaca untuk akses dan riwayat pesanan.</span></p></li><li class="mb-1"><p><span>Artikel Eksklusif tersedia hanya saat akses sudah aktif.</span></p></li></ul></div></div></div></div>
    <div class="col-xl-7 col-lg-6 col-md-7 col-sm-10 position-relative mx-auto"><div class="auth-content flex-column pt-8 pb-md-8 pb-13">
        <div class="text-center mb-7"><a class="navbar-brand me-0" href="{{ route('home') }}" title="Indonesia News Special"><img class="brand-img d-inline-block" src="{{ asset('news-assets/assets/img/logo/indonews-special-editorial-masthead.png') }}" alt="Indonesia News Special"></a></div>
        <form class="w-100" method="POST" action="{{ route('register.store') }}">@csrf
            <div class="row"><div class="col-xxl-5 col-xl-7 col-lg-10 mx-auto">
                <div class="text-center mb-4"><h4>Daftar akun pembaca</h4><p>Buat akun gratis untuk menyimpan akses dan melanjutkan bacaan. Pendaftaran tidak mengaktifkan akses artikel Eksklusif.</p></div>
                @if ($errors->any()) <div class="alert alert-danger" role="alert"><ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul></div> @endif
                <div class="row gx-3">
                    <div class="form-group col-lg-12"><label class="form-label" for="name">Nama</label><input id="name" name="name" class="form-control" placeholder="Nama Anda" value="{{ old('name') }}" type="text" required maxlength="255" autocomplete="name"></div>
                    <div class="form-group col-lg-12"><label class="form-label" for="email">Email</label><input id="email" name="email" class="form-control" placeholder="Alamat email" value="{{ old('email') }}" type="email" required maxlength="255" autocomplete="email"></div>
                    <div class="form-group col-lg-12"><label class="form-label" for="password">Kata sandi</label><div class="input-group password-check"><span class="input-affix-wrapper affix-wth-text"><input id="password" name="password" class="form-control" placeholder="Minimal 8 karakter" type="password" required minlength="8" autocomplete="new-password"></span></div></div>
                    <div class="form-group col-lg-12"><label class="form-label" for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" name="password_confirmation" class="form-control" type="password" required autocomplete="new-password"></div>
                </div>
                <button type="submit" class="btn btn-primary btn-rounded btn-uppercase btn-block">Buat akun</button>
                <p class="p-xs mt-2 text-center">Sudah punya akun? <a href="{{ route('login') }}"><u>Masuk</u></a></p>
            </div></div>
        </form>
    </div></div>
</div></div></div></div></div>
</body></html>
