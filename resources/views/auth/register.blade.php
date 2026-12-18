@extends('layouts.guest')

@section('title', 'Daftar Anggota')
@section('form-class', 'auth-form-wide')

@section('content')
    <h1>Daftar sebagai anggota</h1>
    <p class="text-muted mb-4">Petugas akan memverifikasi data Anda sebelum akun aktif.</p>

    <form method="POST" action="{{ route('register') }}" class="needs-validation" data-once>
        @csrf

        <div class="form-section">
            <h2 class="form-section-title">Data diri sesuai KTP</h2>
            @include('anggota._fields', ['anggota' => null])
        </div>

        <div class="form-section">
            <h2 class="form-section-title">Akun login</h2>
            <div class="row">
                <x-form.input class="col-12 mb-3" name="email" type="email" label="Email" required autocomplete="email" />
                <x-form.input class="col-md-6 mb-3" name="password" type="password" label="Kata sandi" required autocomplete="new-password"
                              minlength="8" help="Minimal 8 karakter, berisi huruf dan angka." />
                <x-form.input class="col-md-6 mb-3" name="password_confirmation" type="password" label="Ulangi kata sandi" required autocomplete="new-password" />
            </div>

            <div class="form-check mb-4">
                <input @class(['form-check-input', 'is-invalid' => $errors->has('persetujuan')]) type="checkbox" name="persetujuan" id="persetujuan" value="1" required @checked(old('persetujuan'))>
                <label class="form-check-label" for="persetujuan">
                    Saya bersedia membayar simpanan pokok @rupiah(config('koperasi.simpanan_pokok')) dan simpanan wajib
                    @rupiah(config('koperasi.simpanan_wajib')) per bulan.
                </label>
                <div class="invalid-feedback">{{ $errors->first('persetujuan') ?: 'Centang persetujuan untuk melanjutkan.' }}</div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">Kirim pendaftaran</button>
    </form>

    <p class="mt-4 mb-0 text-muted">
        Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold">Masuk</a>
    </p>
@endsection
