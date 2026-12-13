@extends('admin.layout.auth')

@section('title', 'Daftar pembaca')

@section('content')
    <h1 class="h4 mb-2">Daftar akun pembaca</h1>
    <p class="text-muted mb-4">Buat akun gratis untuk menyimpan akses dan melanjutkan bacaan. Pendaftaran tidak mengaktifkan akses artikel Eksklusif.</p>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert"><ul class="mb-0">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul></div>
    @endif
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="form-group">
            <label for="name">Nama</label>
            <input id="name" name="name" class="form-control" value="{{ old('name') }}" type="text" required maxlength="255" autocomplete="name">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" class="form-control" value="{{ old('email') }}" type="email" required maxlength="255" autocomplete="email">
        </div>
        <div class="form-group">
            <label for="password">Kata sandi</label>
            <input id="password" name="password" class="form-control" placeholder="Minimal 8 karakter" type="password" required minlength="8" autocomplete="new-password">
        </div>
        <div class="form-group">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" class="form-control" type="password" required autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Buat akun</button>
    </form>
    <p class="text-center text-muted mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
