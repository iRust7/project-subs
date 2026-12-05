<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login | Indonesia News Special</title><link href="{{ asset('jampack-assets/dist/css/style.css') }}" rel="stylesheet"><link href="{{ asset('jampack-assets/dist/css/charcoal.css') }}" rel="stylesheet"></head>
<body>
<div class="hk-wrapper hk-pg-auth" data-footer="simple"><div class="hk-pg-wrapper py-0"><div class="hk-pg-body py-0"><div class="container-fluid"><div class="row auth-split">
    <div class="col-xl-5 col-lg-6 col-md-7 position-relative mx-auto"><div class="auth-content flex-column pt-8 pb-md-8 pb-13">
        <div class="text-center mb-7"><a class="navbar-brand me-0" href="{{ route('home') }}" title="Indonesia News Special"><span class="brand-img d-inline-block">INS</span></a></div>
        <form class="w-100" method="POST" action="{{ route('login.store') }}">@csrf<div class="row"><div class="col-xl-7 col-sm-10 mx-auto">
            <div class="text-center mb-4"><h4>Sign in to your account</h4></div>
            @if ($errors->any()) <div class="alert alert-danger" role="alert">Invalid credentials.</div> @endif
            <div class="row gx-3"><div class="form-group col-lg-12"><div class="form-label-group"><label for="email">Email</label></div><input id="email" name="email" class="form-control" placeholder="Enter email" value="{{ old('email') }}" type="email" required autocomplete="username"></div>
            <div class="form-group col-lg-12"><div class="form-label-group"><label for="password">Password</label></div><div class="input-group password-check"><span class="input-affix-wrapper affix-wth-text"><input id="password" name="password" class="form-control" placeholder="Enter your password" type="password" required autocomplete="current-password"></span></div></div></div>
            <button type="submit" class="btn btn-primary btn-uppercase btn-block">Login</button>
            <p class="p-xs mt-2 text-center">Belum punya akun pembaca? <a href="{{ route('register') }}">Daftar</a></p>
        </div></div></form>
    </div></div>
    <div class="col-xl-7 col-lg-6 col-md-5 col-sm-10 d-md-block d-none position-relative bg-primary-light-5"><div class="auth-content flex-column text-center py-8"></div></div>
</div></div></div></div></div>
</body></html>
