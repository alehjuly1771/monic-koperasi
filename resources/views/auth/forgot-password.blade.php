@extends('layouts.guest')

@section('title', 'Lupa Kata Sandi')

@section('content')
    <a href="{{ route('login') }}" class="page-back"><i class="bi bi-arrow-left" aria-hidden="true"></i>Kembali ke halaman masuk</a>
    <h1>Lupa kata sandi</h1>
    <p class="text-muted mb-4">Masukkan email akun Anda. Kami kirimkan tautan untuk membuat kata sandi baru.</p>

    <form method="POST" action="{{ route('password.email') }}" class="needs-validation" data-once>
        @csrf
        <x-form.input name="email" type="email" label="Email" required autofocus autocomplete="email" />
        <button type="submit" class="btn btn-primary w-100 py-2">Kirim tautan reset</button>
    </form>
@endsection
