@extends('layouts.app')

@php($staf = auth()->user()->isStaff())

@section('title', $staf ? 'Pinjaman' : 'Pinjaman Saya')

@section('content')
    <x-page-header :title="$staf ? 'Pinjaman' : 'Pinjaman Saya'"
                   :subtitle="$staf ? 'Pengajuan, persetujuan, pencairan, dan pemantauan pinjaman.' : 'Riwayat pengajuan dan status pinjaman Anda.'">
        @can('create', \App\Models\Pinjaman::class)
            <a href="{{ route('pinjaman.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Ajukan pinjaman</a>
        @endcan
    </x-page-header>

    <div class="card">
        <div class="card-filter">
            <form method="GET" class="row g-2 align-items-end" role="search">
                @if ($staf)
                    <div class="col-md-5">
                        <label for="q" class="form-label">Cari</label>
                        <input type="search" id="q" name="q" value="{{ $filter['q'] ?? '' }}" class="form-control" placeholder="Kode pinjaman / nama / no. anggota">
                    </div>
                @endif
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\Pinjaman::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected(($filter['status'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-auto d-flex gap-2 ms-md-auto">
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                    <a href="{{ route('pinjaman.index') }}" class="btn btn-nm">Reset</a>
                </div>
            </form>
        </div>

        @if ($pinjaman->isEmpty())
            <x-empty-state icon="bi-cash-coin" message="Belum ada data pinjaman." />
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <caption class="visually-hidden">Daftar pinjaman</caption>
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            @if ($staf)<th scope="col">Anggota</th>@endif
                            <th scope="col">Diajukan</th>
                            <th scope="col" class="text-end">Pokok</th>
                            <th scope="col">Tenor</th>
                            <th scope="col" class="text-end">Angsuran/bln</th>
                            <th scope="col" class="text-end">Sisa kewajiban</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pinjaman as $p)
                            <tr>
                                <td><a href="{{ route('pinjaman.show', $p) }}" class="fw-semibold">{{ $p->kode_pinjaman }}</a></td>
                                @if ($staf)
                                    <td>{{ $p->anggota->nama }}<div class="small text-muted">{{ $p->anggota->no_anggota }}</div></td>
                                @endif
                                <td class="text-nowrap">{{ $p->tanggal_pengajuan->translatedFormat('d M Y') }}</td>
                                <td class="text-end text-money">@rupiah($p->jumlah_pinjaman)</td>
                                <td>{{ $p->tenor_bulan }} bln</td>
                                <td class="text-end text-money">@rupiah($p->angsuran_per_bulan)</td>
                                <td class="text-end text-money">@rupiah($p->sisa_kewajiban)</td>
                                <td><x-status-badge :status="$p->status" :label="$p->statusLabel()" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($pinjaman->hasPages())
                <div class="card-footer">{{ $pinjaman->links() }}</div>
            @endif
        @endif
    </div>
@endsection
