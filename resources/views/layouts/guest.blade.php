<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-page="@yield('page')">
    <div class="auth-split">
        <aside class="auth-brand" aria-label="Tentang {{ config('app.name') }}">
            <a href="{{ route('login') }}" class="app-brand">
                <span class="app-brand-mark" aria-hidden="true"><i class="bi bi-bank2"></i></span>
                <span>
                    <span class="app-brand-name d-block">{{ config('app.name') }}</span>
                    <span class="app-brand-sub">{{ config('koperasi.nama') }}</span>
                </span>
            </a>

            <div>
                <h2>Simpanan dan pinjaman anggota, tercatat rapi.</h2>
                <p class="mt-3">Pantau saldo simpanan, ajukan pinjaman, dan lihat jadwal angsuran Anda kapan saja.</p>
            </div>

            {{-- Ketentuan nyata dari config/koperasi.php --}}
            <dl class="auth-facts">
                <div>
                    <dt>Simpanan pokok</dt>
                    <dd>@rupiah(config('koperasi.simpanan_pokok'))</dd>
                </div>
                <div>
                    <dt>Wajib per bulan</dt>
                    <dd>@rupiah(config('koperasi.simpanan_wajib'))</dd>
                </div>
                <div>
                    <dt>Bunga pinjaman</dt>
                    <dd>{{ str_replace('.', ',', (string) config('koperasi.bunga_pinjaman')) }}% flat/bln</dd>
                </div>
            </dl>
        </aside>

        <main class="auth-panel" id="konten">
            <div class="auth-form @yield('form-class')">
                <a href="{{ route('login') }}" class="app-brand auth-mobile-brand">
                    <span class="app-brand-mark" aria-hidden="true"><i class="bi bi-bank2"></i></span>
                    <span>
                        <span class="app-brand-name d-block">{{ config('app.name') }}</span>
                        <span class="app-brand-sub">Koperasi Simpan Pinjam</span>
                    </span>
                </a>

                <x-flash :show-errors="false" />

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
