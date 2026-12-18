@extends('layouts.app')

@section('title', 'Bukti '.$simpanan->kode_transaksi)

@section('content')
    <x-page-header title="Bukti transaksi" :subtitle="$simpanan->kode_transaksi" :back="route('simpanan.index')" back-label="Simpanan">
        <button type="button" class="btn btn-primary" data-print><i class="bi bi-printer me-1" aria-hidden="true"></i>Cetak</button>
    </x-page-header>

    <section class="card" style="max-width: 560px" aria-label="Bukti transaksi simpanan">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <div class="fw-bold">{{ config('koperasi.nama') }}</div>
                    <div class="small text-muted">{{ $simpanan->tipeLabel() }} {{ strtolower($simpanan->jenisLabel()) }}</div>
                </div>
                <x-status-badge :status="$simpanan->tipe" :label="$simpanan->tipeLabel()" />
            </div>

            <div class="figure-block mb-4">
                <div class="figure-label">Jumlah</div>
                <div class="figure-value">@rupiah($simpanan->jumlah)</div>
            </div>

            <dl class="receipt-rows">
                <div><dt>Tanggal</dt><dd>{{ $simpanan->tanggal->translatedFormat('d F Y') }}</dd></div>
                <div><dt>Anggota</dt><dd>{{ $simpanan->anggota->nama }}<span class="cell-sub">{{ $simpanan->anggota->no_anggota }}</span></dd></div>
                <div><dt>Saldo {{ strtolower($simpanan->jenisLabel()) }}</dt><dd class="text-money">@rupiah($simpanan->saldo_setelah)</dd></div>
                @if ($simpanan->keterangan)
                    <div><dt>Keterangan</dt><dd>{{ $simpanan->keterangan }}</dd></div>
                @endif
                <div><dt>Petugas</dt><dd>{{ $simpanan->petugas->name }}</dd></div>
                <div><dt>Dicatat</dt><dd>{{ $simpanan->created_at->translatedFormat('d F Y, H:i') }}</dd></div>
            </dl>
        </div>
    </section>
@endsection
