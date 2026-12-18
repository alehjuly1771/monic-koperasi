<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body>
    <main class="auth-panel" style="min-height: 100dvh">
        <div class="auth-form">
            <i class="bi @yield('icon', 'bi-exclamation-circle') d-block mb-3 text-muted" style="font-size: 2rem" aria-hidden="true"></i>
            <h1 class="h3 mb-2">@yield('title')</h1>
            <p class="text-muted mb-4">@yield('message') <span class="d-block small mt-1">Kode galat @yield('code')</span></p>
            <a href="{{ url('/dashboard') }}" class="btn btn-primary">Kembali ke beranda</a>
        </div>
    </main>
</body>
</html>
