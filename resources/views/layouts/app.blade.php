<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-page="@yield('page')">
    <a href="#konten" class="skip-link">Lewati ke konten utama</a>

    @php($user = auth()->user())

    <div class="app-shell">
        <aside class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="sidebar" aria-label="Navigasi utama">
            <div class="d-flex align-items-center justify-content-between">
                <a href="{{ route('dashboard') }}" class="app-brand">
                    <span class="app-brand-mark" aria-hidden="true"><i class="bi bi-bank2"></i></span>
                    <span>
                        <span class="app-brand-name d-block">{{ config('app.name') }}</span>
                        <span class="app-brand-sub">Simpan Pinjam</span>
                    </span>
                </a>
                <button type="button" class="btn btn-nm btn-icon btn-sm d-lg-none me-3" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup menu">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>

            <nav class="app-nav">
                @if ($user->isStaff())
                    <x-nav-link route="dashboard" icon="bi-grid-1x2">Dashboard</x-nav-link>
                    <x-nav-link route="anggota.index" active="anggota.*" icon="bi-people">Anggota</x-nav-link>

                    <div class="app-nav-heading">Transaksi</div>
                    <x-nav-link route="simpanan.index" active="simpanan.*" icon="bi-piggy-bank">Simpanan</x-nav-link>
                    <x-nav-link route="pinjaman.index" active="pinjaman.*" icon="bi-cash-coin">Pinjaman</x-nav-link>
                    <x-nav-link route="angsuran.index" active="angsuran.*" icon="bi-calendar2-check">Angsuran</x-nav-link>
                    <x-nav-link route="laporan.index" active="laporan.*" icon="bi-file-earmark-text">Laporan</x-nav-link>

                    @can('kelola-pengguna')
                        <div class="app-nav-heading">Administrasi</div>
                        <x-nav-link route="pengguna.index" active="pengguna.*" icon="bi-person-gear">Pengguna</x-nav-link>
                        <x-nav-link route="audit.index" active="audit.*" icon="bi-journal-text">Audit log</x-nav-link>
                    @endcan
                @else
                    <x-nav-link route="dashboard" icon="bi-house">Beranda</x-nav-link>
                    <x-nav-link route="simpanan.index" active="simpanan.*" icon="bi-piggy-bank">Simpanan saya</x-nav-link>
                    <x-nav-link route="pinjaman.index" active="pinjaman.*" icon="bi-cash-coin">Pinjaman saya</x-nav-link>
                    <x-nav-link route="profil.edit" icon="bi-person">Profil</x-nav-link>
                @endif
            </nav>
        </aside>

        <div class="app-main">
            <header class="app-topbar">
                <button type="button" class="btn btn-nm btn-icon btn-sm d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>

                <div class="ms-auto d-flex align-items-center gap-2">
                    <div class="dropdown">
                        <button type="button" class="user-chip btn-icon position-relative justify-content-center p-0" data-bs-toggle="dropdown" aria-expanded="false"
                                aria-label="Notifikasi{{ $notifikasi->isNotEmpty() ? ', '.$notifikasi->count().' belum dibaca' : '' }}">
                            <i class="bi bi-bell fs-5" aria-hidden="true"></i>
                            @if ($notifikasi->isNotEmpty())
                                <span class="notif-count" aria-hidden="true">{{ $notifikasi->count() }}</span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end notif-menu">
                            <div class="d-flex align-items-center justify-content-between px-2 pb-2">
                                <span class="fw-bold">Notifikasi</span>
                                @if ($notifikasi->isNotEmpty())
                                    <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-link btn-sm p-0">Tandai semua dibaca</button>
                                    </form>
                                @endif
                            </div>
                            @forelse ($notifikasi as $item)
                                <a class="dropdown-item" href="{{ route('notifikasi.baca', $item->id) }}">
                                    <div class="small">{{ $item->data['pesan'] ?? 'Notifikasi baru' }}</div>
                                    <div class="small text-muted">{{ $item->created_at->diffForHumans() }}</div>
                                </a>
                            @empty
                                <div class="px-2 py-3 small text-muted text-center">Tidak ada notifikasi baru.</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="dropdown">
                        <button type="button" class="user-chip" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun {{ $user->name }}">
                            <span class="avatar" aria-hidden="true">{{ str($user->name)->substr(0, 1)->upper() }}</span>
                            <span class="d-none d-sm-block text-start lh-sm">
                                <span class="d-block small fw-bold">{{ str($user->name)->limit(24) }}</span>
                                <span class="d-block small text-muted">{{ $user->roleLabel() }}</span>
                            </span>
                            <i class="bi bi-chevron-down small text-muted" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profil.edit') }}"><i class="bi bi-person me-2" aria-hidden="true"></i>Profil saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main id="konten" class="app-content" tabindex="-1">
                <div class="print-only mb-3">
                    <strong>{{ config('koperasi.nama') }}</strong><br>
                    <small>Dicetak {{ now()->translatedFormat('d F Y H:i') }} oleh {{ $user->name }}</small>
                </div>

                <x-flash />

                @yield('content')
            </main>
        </div>
    </div>

    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="confirmModalTitle">Konfirmasi</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body"><p class="mb-0" data-confirm-message></p></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-nm" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" data-confirm-ok>Ya, lanjutkan</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
