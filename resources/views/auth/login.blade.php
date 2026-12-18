@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h1>Masuk</h1>
    <p class="text-muted mb-4">Gunakan email dan kata sandi akun koperasi Anda.</p>

    @error('email')
        <div class="alert alert-danger d-flex gap-2 align-items-start" role="alert">
            <i class="bi bi-exclamation-circle-fill alert-icon" aria-hidden="true"></i>
            <div>{{ $message }}</div>
        </div>
    @enderror

    <form method="POST" action="{{ route('login') }}" class="needs-validation" data-once>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="username">
            <div class="invalid-feedback">Masukkan alamat email yang valid.</div>
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-baseline">
                <label for="password" class="form-label">Kata sandi</label>
                <a href="{{ route('password.request') }}" class="small">Lupa kata sandi?</a>
            </div>
            <div class="input-group has-validation">
                <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password">
                <button type="button" class="btn btn-nm" data-password-toggle="#password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                    <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
                <div class="invalid-feedback">Kata sandi wajib diisi.</div>
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
            <label class="form-check-label" for="remember">Tetap masuk di perangkat ini</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
    </form>

    <p class="mt-4 mb-0 text-muted">
        Belum menjadi anggota? <a href="{{ route('register') }}" class="fw-semibold">Daftar</a>
    </p>
@endsection
