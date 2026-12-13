@extends('admin.layout.auth')

@section('title', 'Login')

@section('content')
    <h1 class="h4 mb-2">Masuk ke akun Anda</h1>
    <p class="text-muted mb-4">Akses kembali bacaan tersimpan dan artikel Eksklusif INS yang sudah aktif di akun Anda.</p>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" class="form-control" placeholder="Alamat email" value="{{ old('email') }}" type="email" required autocomplete="username">
        </div>
        <div class="form-group">
            <label for="password">Kata sandi</label>
            <input id="password" name="password" class="form-control" type="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </form>
    <p class="text-center text-muted mt-4 mb-0">Belum punya akun pembaca? <a href="{{ route('register') }}">Daftar sekarang</a></p>
@endsection
