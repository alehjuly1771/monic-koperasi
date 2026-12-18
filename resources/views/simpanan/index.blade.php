@extends('layouts.app')

@php($staf = auth()->user()->isStaff())

@section('title', $staf ? 'Transaksi Simpanan' : 'Simpanan Saya')

@section('content')
    @if ($staf)
        <x-page-header title="Transaksi Simpanan" subtitle="Setoran dan penarikan simpanan pokok, wajib, dan sukarela.">
            <a href="{{ route('simpanan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Transaksi baru</a>
        </x-page-header>
    @else
        <x-page-header title="Simpanan Saya" subtitle="Buku simpanan dan riwayat mutasi Anda.">
            <button type="button" class="btn btn-nm" data-print><i class="bi bi-printer me-1" aria-hidden="true"></i>Cetak</button>
        </x-page-header>

        @if ($saldo)
            <x-summary-strip>
                @foreach (\App\Models\Simpanan::JENIS as $jenis => $label)
                    <x-summary-item :label="$label" :value="'Rp '.number_format($saldo[$jenis], 0, ',', '.')"
                                    :hint="$jenis === 'sukarela' ? 'Dapat ditarik' : null" />
                @endforeach
                <x-summary-item label="Total simpanan" :value="'Rp '.number_format($saldo['total'], 0, ',', '.')" tone="success" />
            </x-summary-strip>
        @endif
    @endif

    <div class="card">
        <div class="card-filter d-print-none">
            <form method="GET" class="row g-2 align-items-end" role="search">
                @if ($staf)
                    <div class="col-lg-3">
                        <label for="q" class="form-label">Cari</label>
                        <input type="search" id="q" name="q" value="{{ $filter['q'] ?? '' }}" class="form-control" placeholder="Kode / nama / no. anggota">
                    </div>
                @endif
                <div class="col-sm-6 col-lg-2">
                    <label for="jenis" class="form-label">Jenis</label>
                    <select id="jenis" name="jenis" class="form-select">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Simpanan::JENIS as $value => $label)
                            <option value="{{ $value }}" @selected(($filter['jenis'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label for="tipe" class="form-label">Transaksi</label>
                    <select id="tipe" name="tipe" class="form-select">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Simpanan::TIPE as $value => $label)
                            <option value="{{ $value }}" @selected(($filter['tipe'] ?? '') === $value)>{{ $label }}</option>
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
                <div class="col-md-auto d-flex gap-2 ms-md-auto">
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                    <a href="{{ route('simpanan.index') }}" class="btn btn-nm">Reset</a>
                </div>
            </form>
        </div>

        @if ($simpanan->isEmpty())
            <x-empty-state icon="bi-receipt" message="Belum ada transaksi simpanan untuk filter ini." />
        @else
            @include('simpanan._tabel', ['simpanan' => $simpanan, 'tampilkanAnggota' => $staf])
            @if ($simpanan->hasPages())
                <div class="card-footer">{{ $simpanan->links() }}</div>
            @endif
        @endif
    </div>
@endsection
