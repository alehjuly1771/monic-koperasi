@extends('layouts.app')

@section('title', 'Bukti '.$angsuran->kode_transaksi)

@section('content')
    @php($pinjaman = $angsuran->pinjaman)

    <x-page-header title="Bukti pembayaran angsuran" :subtitle="$angsuran->kode_transaksi" :back="route('pinjaman.show', $pinjaman)" :back-label="'Pinjaman '.$pinjaman->kode_pinjaman">
        <button type="button" class="btn btn-primary" data-print><i class="bi bi-printer me-1" aria-hidden="true"></i>Cetak</button>
    </x-page-header>

    <section class="card" style="max-width: 560px" aria-label="Bukti pembayaran angsuran">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <div class="fw-bold">{{ config('koperasi.nama') }}</div>
                    <div class="small text-muted">Angsuran ke-{{ $angsuran->angsuran_ke }} dari {{ $pinjaman->tenor_bulan }}</div>
                </div>
                <x-status-badge status="lunas" label="Lunas" />
            </div>

            <div class="figure-block mb-4">
                <div class="figure-label">Total dibayar</div>
                <div class="figure-value">@rupiah($angsuran->total_bayar)</div>
            </div>

            <dl class="receipt-rows">
                <div><dt>Tanggal bayar</dt><dd>{{ $angsuran->tanggal_bayar->translatedFormat('d F Y') }}</dd></div>
                <div><dt>Anggota</dt><dd>{{ $pinjaman->anggota->nama }}<span class="cell-sub">{{ $pinjaman->anggota->no_anggota }}</span></dd></div>
                <div><dt>Pinjaman</dt><dd>{{ $pinjaman->kode_pinjaman }}</dd></div>
                <div><dt>Jatuh tempo</dt><dd>{{ $angsuran->jatuh_tempo->translatedFormat('d F Y') }}</dd></div>
                <div><dt>Pokok</dt><dd class="text-money">@rupiah($angsuran->pokok)</dd></div>
                <div><dt>Bunga</dt><dd class="text-money">@rupiah($angsuran->bunga)</dd></div>
                <div><dt>Denda keterlambatan</dt><dd class="text-money">@rupiah($angsuran->denda)</dd></div>
                @if ($angsuran->keterangan)
                    <div><dt>Keterangan</dt><dd>{{ $angsuran->keterangan }}</dd></div>
                @endif
                <div><dt>Petugas</dt><dd>{{ $angsuran->petugas?->name ?? '-' }}</dd></div>
            </dl>
        </div>
    </section>
@endsection
