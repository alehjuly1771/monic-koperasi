@extends('layouts.app')

@section('title', 'Transaksi Simpanan')
@section('page', 'simpanan-create')

@section('content')
    <x-page-header title="Transaksi simpanan" subtitle="Catat setoran atau penarikan simpanan anggota." :back="route('simpanan.index')" back-label="Simpanan" />

    <div class="row g-4">
        <div class="col-xl-8">
            <form method="POST" action="{{ route('simpanan.store') }}" id="formSimpanan" class="card needs-validation" data-once
                  data-nominal-pokok="{{ (int) config('koperasi.simpanan_pokok') }}" data-nominal-wajib="{{ (int) config('koperasi.simpanan_wajib') }}"
                  data-confirm="Simpan transaksi simpanan ini? Transaksi yang sudah tercatat tidak dapat dihapus.">
                @csrf
                <div class="card-body">
                    <x-member-picker :selected="$terpilih" />

                    <fieldset class="mb-3">
                        <legend class="form-label">Jenis transaksi <span class="text-danger" aria-hidden="true">*</span></legend>
                        <div class="segmented">
                            @foreach (\App\Models\Simpanan::TIPE as $value => $label)
                                <div>
                                    <input type="radio" class="btn-check" name="tipe" id="tipe_{{ $value }}" value="{{ $value }}" @checked(old('tipe', 'setor') === $value) required>
                                    <label for="tipe_{{ $value }}">
                                        <i class="bi {{ $value === 'setor' ? 'bi-box-arrow-in-down' : 'bi-box-arrow-up' }} me-1" aria-hidden="true"></i>{{ $label }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </fieldset>

                    <div class="row">
                        <x-form.select class="col-md-6 mb-3" name="jenis" label="Jenis simpanan" :options="\App\Models\Simpanan::JENIS"
                                       :value="old('jenis', 'wajib')" required />
                        <x-form.money class="col-md-6 mb-3" name="jumlah" label="Jumlah" :value="config('koperasi.simpanan_wajib')" required
                                      data-default="{{ (int) config('koperasi.simpanan_wajib') }}" />
                    </div>
                    <p class="form-text mt-n2 mb-3" id="hintJenis" aria-live="polite"></p>

                    <div class="row">
                        <x-form.input class="col-md-6 mb-3" name="tanggal" type="date" label="Tanggal transaksi" :value="today()->format('Y-m-d')"
                                      required max="{{ today()->format('Y-m-d') }}" />
                        <x-form.input class="col-md-6 mb-3" name="keterangan" label="Keterangan" maxlength="255" placeholder="Opsional" />
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('simpanan.index') }}" class="btn btn-nm">Batal</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1" aria-hidden="true"></i>Simpan transaksi</button>
                </div>
            </form>
        </div>

        <div class="col-xl-4">
            <section class="card mb-4" aria-labelledby="judulSaldo">
                <div class="card-header"><h2 class="card-title" id="judulSaldo">Saldo anggota</h2></div>
                <div class="card-body" id="panelSaldo" aria-live="polite">
                    <p class="text-muted mb-0 small">Pilih anggota untuk melihat saldo simpanannya.</p>
                </div>
            </section>
            <section class="card" aria-labelledby="judulKetentuan">
                <div class="card-header"><h2 class="card-title" id="judulKetentuan">Ketentuan</h2></div>
                <div class="card-body small">
                    <ul class="ps-3 mb-0">
                        <li>Simpanan pokok @rupiah(config('koperasi.simpanan_pokok')), dibayar sekali saat bergabung.</li>
                        <li>Simpanan wajib @rupiah(config('koperasi.simpanan_wajib')) per bulan.</li>
                        <li>Simpanan sukarela dapat disetor dan ditarik kapan saja.</li>
                        <li>Simpanan pokok dan wajib tidak dapat ditarik selama keanggotaan aktif.</li>
                    </ul>
                </div>
            </section>
        </div>
    </div>
@endsection
