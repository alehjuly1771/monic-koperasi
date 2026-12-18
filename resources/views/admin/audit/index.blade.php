@extends('layouts.app')

@section('title', 'Audit Log')

@section('content')
    <x-page-header title="Audit log" subtitle="Jejak aktivitas penting: login, perubahan data, dan transaksi keuangan." />

    <div class="card">
        <div class="card-filter">
            <form method="GET" class="row g-2 align-items-end" role="search">
                <div class="col-lg">
                    <label for="q" class="form-label">Cari</label>
                    <input type="search" id="q" name="q" value="{{ $filter['q'] ?? '' }}" class="form-control" placeholder="Deskripsi atau nama pengguna">
                </div>
                <div class="col-lg-3">
                    <label for="aksi" class="form-label">Aktivitas</label>
                    <select id="aksi" name="aksi" class="form-select">
                        <option value="">Semua aktivitas</option>
                        @foreach (\App\Models\AuditLog::AKSI as $modul => $daftar)
                            <optgroup label="{{ $modul }}">
                                @foreach ($daftar as $kode => $label)
                                    <option value="{{ $kode }}" @selected(($filter['aksi'] ?? '') === $kode)>{{ $label }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label for="dari" class="form-label">Dari</label>
                    <input type="date" id="dari" name="dari" value="{{ $filter['dari'] ?? '' }}" class="form-control">
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label for="sampai" class="form-label">Sampai</label>
                    <input type="date" id="sampai" name="sampai" value="{{ $filter['sampai'] ?? '' }}" class="form-control">
                </div>
                <div class="col-lg-auto d-flex gap-2 ms-lg-auto">
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                    <a href="{{ route('audit.index') }}" class="btn btn-nm">Reset</a>
                </div>
            </form>
        </div>

        @if ($log->isEmpty())
            <x-empty-state icon="bi-journal" message="Tidak ada aktivitas untuk filter ini." />
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <caption class="visually-hidden">Audit log</caption>
                    <thead>
                        <tr>
                            <th scope="col">Waktu</th>
                            <th scope="col">Pengguna</th>
                            <th scope="col">Aktivitas</th>
                            <th scope="col">Keterangan</th>
                            <th scope="col"><span class="visually-hidden">Detail</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($log as $item)
                            <tr>
                                <td class="text-nowrap">
                                    {{ $item->created_at->translatedFormat('d M Y') }}
                                    <span class="cell-sub">{{ $item->created_at->format('H:i') }}</span>
                                </td>
                                <td class="text-nowrap">
                                    {{ $item->user?->name ?? 'Sistem' }}
                                    <span class="cell-sub">{{ $item->user?->roleLabel() ?? 'Otomatis' }}</span>
                                </td>
                                <td class="text-nowrap">
                                    <span class="fw-semibold">{{ $item->aksiLabel() }}</span>
                                    <span class="cell-sub">{{ $item->modul() }}</span>
                                </td>
                                <td style="min-width: 260px">{{ $item->deskripsi }}</td>
                                <td class="text-end">
                                    <a href="{{ route('audit.show', $item) }}" class="btn btn-nm btn-sm" aria-label="Detail aktivitas {{ $item->aksiLabel() }} {{ $item->created_at->format('d/m/Y H:i') }}">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($log->hasPages())
                <div class="card-footer">{{ $log->links() }}</div>
            @endif
        @endif
    </div>
@endsection
