@extends('layouts.app')

@php($staf = auth()->user()->isStaff())

@section('title', 'Ajukan Pinjaman')
@section('page', 'pinjaman-create')

@section('content')
    <x-page-header title="Pengajuan pinjaman"
                   :subtitle="'Bunga flat '.config('koperasi.bunga_pinjaman').'% per bulan, tenor maksimal '.config('koperasi.tenor_maks').' bulan.'" :back="route('pinjaman.index')" back-label="Pinjaman" />

    @if ($pinjamanAktif)
        <div class="alert alert-warning d-flex gap-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill alert-icon" aria-hidden="true"></i>
            <div>
                Anda masih memiliki pinjaman <a href="{{ route('pinjaman.show', $pinjamanAktif) }}">{{ $pinjamanAktif->kode_pinjaman }}</a>
                berstatus {{ strtolower($pinjamanAktif->statusLabel()) }}. Pengajuan baru dapat dilakukan setelah pinjaman tersebut selesai.
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-xl-6">
            <form method="POST" action="{{ route('pinjaman.store') }}" id="formPinjaman" class="card needs-validation" data-once
                  data-simulasi-url="{{ route('pinjaman.simulasi') }}"
                  data-confirm="Kirim pengajuan pinjaman ini untuk ditinjau pengurus?">
                @csrf
                <div class="card-body">
                    @if ($staf)
                        <x-member-picker :selected="$terpilih" />
                        <div id="infoAnggota" aria-live="polite" class="mb-3"></div>
                    @else
                        <div class="member-selected mb-3">
                            <div><i class="bi bi-person-check me-2 text-success" aria-hidden="true"></i><span class="fw-semibold">{{ $terpilih->nama }} ({{ $terpilih->no_anggota }})</span></div>
                        </div>
                    @endif

                    <x-form.money name="jumlah_pinjaman" label="Jumlah pinjaman" required
                                  :help="'Antara Rp '.number_format(config('koperasi.plafon_min'), 0, ',', '.').' dan Rp '.number_format(config('koperasi.plafon_maks'), 0, ',', '.').'.'" />

                    <x-form.input name="tenor_bulan" type="number" label="Tenor (bulan)" required
                                  min="{{ config('koperasi.tenor_min') }}" max="{{ config('koperasi.tenor_maks') }}" step="1" value="12" />

                    <x-form.textarea name="tujuan" label="Tujuan penggunaan" required minlength="10" maxlength="1000" rows="3"
                                     help="Jelaskan secara singkat penggunaan dana (minimal 10 karakter)." />
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('pinjaman.index') }}" class="btn btn-nm">Batal</a>
                    <button type="submit" class="btn btn-primary" @disabled($pinjamanAktif)><i class="bi bi-send me-1" aria-hidden="true"></i>Kirim pengajuan</button>
                </div>
            </form>
        </div>

        <div class="col-xl-6">
            <section class="card" aria-labelledby="judulSimulasi">
                <div class="card-header"><h2 class="card-title" id="judulSimulasi">Simulasi angsuran</h2></div>
                <div class="card-body">
                    <div id="simulasiRingkasan" aria-live="polite">
                        <p class="text-muted small mb-0">Isi jumlah pinjaman dan tenor untuk melihat simulasi.</p>
                    </div>
                    <div id="simulasiJadwal" class="mt-3"></div>
                    <p class="small text-muted mt-3 mb-0">
                        Simulasi dihitung oleh sistem dengan metode bunga flat. Keterlambatan pembayaran dikenai denda
                        {{ config('koperasi.denda_per_hari') }}% dari nilai angsuran per hari.
                    </p>
                </div>
            </section>
        </div>
    </div>
@endsection
