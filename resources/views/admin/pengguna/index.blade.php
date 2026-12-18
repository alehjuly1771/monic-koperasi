@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
    <x-page-header title="Pengguna" :subtitle="$tab === 'staf'
            ? 'Akun admin dan petugas yang mengelola koperasi.'
            : 'Akun login anggota. Status akun mengikuti status keanggotaan.'">
        @if ($tab === 'staf')
            <a href="{{ route('pengguna.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1" aria-hidden="true"></i>Tambah staf</a>
        @endif
    </x-page-header>

    <nav class="segmented mb-4" aria-label="Jenis akun">
        <a href="{{ route('pengguna.index', ['tab' => 'staf']) }}" @class(['nav-link', 'active' => $tab === 'staf']) @if ($tab === 'staf') aria-current="page" @endif>
            Staf <span class="count-pill ms-1">{{ (int) $jumlah->staf }}</span>
        </a>
        <a href="{{ route('pengguna.index', ['tab' => 'anggota']) }}" @class(['nav-link', 'active' => $tab === 'anggota']) @if ($tab === 'anggota') aria-current="page" @endif>
            Akun anggota <span class="count-pill ms-1">{{ (int) $jumlah->anggota }}</span>
        </a>
    </nav>

    <div class="card">
        <div class="card-filter">
            <form method="GET" class="row g-2 align-items-end" role="search">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="col-lg-6">
                    <label for="q" class="form-label">Cari</label>
                    <input type="search" id="q" name="q" value="{{ $filter['q'] ?? '' }}" class="form-control" placeholder="Nama atau email">
                </div>
                @if ($tab === 'staf')
                    <div class="col-lg-3">
                        <label for="role" class="form-label">Peran</label>
                        <select id="role" name="role" class="form-select">
                            <option value="">Admin dan petugas</option>
                            <option value="admin" @selected(($filter['role'] ?? '') === 'admin')>Admin</option>
                            <option value="petugas" @selected(($filter['role'] ?? '') === 'petugas')>Petugas</option>
                        </select>
                    </div>
                @endif
                <div class="col-lg-auto d-flex gap-2 ms-lg-auto">
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                    <a href="{{ route('pengguna.index', ['tab' => $tab]) }}" class="btn btn-nm">Reset</a>
                </div>
            </form>
        </div>

        @if ($pengguna->isEmpty())
            <x-empty-state icon="bi-person" :message="$tab === 'staf' ? 'Tidak ada akun staf yang cocok.' : 'Tidak ada akun anggota yang cocok.'" />
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <caption class="visually-hidden">{{ $tab === 'staf' ? 'Daftar akun staf' : 'Daftar akun anggota' }}</caption>
                    <thead>
                        <tr>
                            <th scope="col">Nama</th>
                            @if ($tab === 'staf')
                                <th scope="col">Peran</th>
                                <th scope="col">Status akun</th>
                            @else
                                <th scope="col">No. anggota</th>
                                <th scope="col">Keanggotaan</th>
                            @endif
                            <th scope="col">Login terakhir</th>
                            <th scope="col" class="text-end"><span class="visually-hidden">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengguna as $p)
                            <tr>
                                <td>
                                    <span class="fw-semibold">{{ $p->name }}</span>
                                    @if ($p->is(auth()->user()))<span class="small text-muted">(Anda)</span>@endif
                                    <span class="cell-sub">{{ $p->email }}</span>
                                </td>

                                @if ($tab === 'staf')
                                    <td>{{ $p->roleLabel() }}</td>
                                    <td><x-status-badge :status="$p->is_active ? 'aktif' : 'nonaktif'" :label="$p->is_active ? 'Aktif' : 'Nonaktif'" /></td>
                                @else
                                    <td>{{ $p->anggota?->no_anggota ?? '-' }}</td>
                                    <td>
                                        @if ($p->anggota)
                                            <x-status-badge :status="$p->anggota->status" :label="$p->anggota->statusLabel()" />
                                        @else
                                            <span class="small text-muted">Tidak terhubung</span>
                                        @endif
                                    </td>
                                @endif

                                <td class="small">{{ $p->last_login_at?->diffForHumans() ?? 'Belum pernah' }}</td>
                                <td class="text-end text-nowrap">
                                    @if ($tab === 'staf')
                                        <a href="{{ route('pengguna.edit', $p) }}" class="btn btn-nm btn-sm">Ubah</a>
                                        @unless ($p->is(auth()->user()))
                                            <form method="POST" action="{{ route('pengguna.status', $p) }}" class="d-inline"
                                                  data-confirm="{{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $p->name }}?"
                                                  data-confirm-variant="{{ $p->is_active ? 'danger' : 'primary' }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-nm btn-sm">{{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                            </form>
                                        @endunless
                                    @elseif ($p->anggota)
                                        <a href="{{ route('anggota.show', $p->anggota) }}" class="btn btn-nm btn-sm">Data anggota</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($pengguna->hasPages())
                <div class="card-footer">{{ $pengguna->links() }}</div>
            @endif
        @endif
    </div>
@endsection
