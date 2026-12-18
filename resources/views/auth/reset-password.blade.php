@extends('layouts.guest')

@section('title', 'Atur Ulang Kata Sandi')

@section('content')
    <h1>Buat kata sandi baru</h1>
    <p class="text-muted mb-4">Setelah disimpan, masuk kembali dengan kata sandi baru.</p>

    <form method="POST" action="{{ route('password.store') }}" class="needs-validation" data-once>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <x-form.input name="email" type="email" label="Email" :value="$email" required autocomplete="username" />
        <x-form.input name="password" type="password" label="Kata sandi baru" required minlength="8" autocomplete="new-password"
                      help="Minimal 8 karakter, berisi huruf dan angka." />
        <x-form.input name="password_confirmation" type="password" label="Ulangi kata sandi baru" required autocomplete="new-password" />

        <button type="submit" class="btn btn-primary w-100 py-2">Simpan kata sandi</button>
    </form>
@endsection
