@extends('layouts.app')

@section('title', 'Data Anggota')

@section('content')
    <x-page-header title="Data Anggota" subtitle="Kelola pendaftaran, verifikasi, dan status keanggotaan.">
        <a href="{{ route('anggota.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1" aria-hidden="true"></i>Tambah anggota</a>
    </x-page-header>

    <div class="card">
        <div class="card-filter">
            <form method="GET" class="row g-2 align-items-end" role="search">
                <div class="col-md-6">
                    <label for="q" class="form-label">Cari</label>
                    <input type="search" id="q" name="q" value="{{ $filter['q'] ?? '' }}" class="form-control" placeholder="Nama, no. anggota, atau NIK">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\Anggota::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected(($filter['status'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-auto d-flex gap-2 ms-md-auto">
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                    <a href="{{ route('anggota.index') }}" class="btn btn-nm">Reset</a>
                </div>
            </form>
        </div>

        @if ($anggota->isEmpty())
            <x-empty-state icon="bi-people" message="Tidak ada anggota yang cocok dengan filter." />
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <caption class="visually-hidden">Daftar anggota</caption>
                    <thead>
                        <tr>
                            <th scope="col">No. Anggota</th>
                            <th scope="col">Nama</th>
                            <th scope="col">No. HP</th>
                            <th scope="col">Bergabung</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($anggota as $a)
                            <tr>
                                <td class="fw-semibold">{{ $a->no_anggota ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('anggota.show', $a) }}" class="fw-semibold">{{ $a->nama }}</a>
                                    <div class="small text-muted">{{ $a->pekerjaan }}</div>
                                </td>
                                <td>{{ $a->no_hp }}</td>
                                <td>{{ $a->tanggal_bergabung?->translatedFormat('d M Y') ?? '-' }}</td>
                                <td><x-status-badge :status="$a->status" :label="$a->statusLabel()" /></td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('anggota.show', $a) }}" class="btn btn-nm btn-sm">
                                        {{ $a->status === 'pending' ? 'Verifikasi' : 'Detail' }}
                                    </a>
                                    <a href="{{ route('anggota.edit', $a) }}" class="btn btn-nm btn-sm" aria-label="Ubah data {{ $a->nama }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($anggota->hasPages())
                <div class="card-footer">{{ $anggota->links() }}</div>
            @endif
        @endif
    </div>
@endsection
