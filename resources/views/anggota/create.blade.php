@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
    <x-page-header title="Tambah anggota" subtitle="Anggota yang didaftarkan petugas langsung berstatus aktif." :back="route('anggota.index')" back-label="Data anggota" />

    <form method="POST" action="{{ route('anggota.store') }}" class="needs-validation" data-once>
        @csrf
        <div class="row g-4">
            <div class="col-xl-8">
                <section class="card" aria-labelledby="judulDataDiri">
                    <div class="card-header"><h2 class="card-title" id="judulDataDiri">Data diri</h2></div>
                    <div class="card-body">
                        @include('anggota._fields', ['anggota' => null])
                    </div>
                </section>
            </div>
            <div class="col-xl-4">
                <section class="card mb-4" aria-labelledby="judulAkun">
                    <div class="card-header"><h2 class="card-title" id="judulAkun">Akun login</h2></div>
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="buat_akun" name="buat_akun" value="1" data-reveal="#fieldAkun" @checked(old('buat_akun'))>
                            <label class="form-check-label" for="buat_akun">Buatkan akun agar anggota dapat masuk</label>
                        </div>
                        <div id="fieldAkun">
                            <x-form.input name="email" type="email" label="Email" required autocomplete="off" />
                            <x-form.input name="password" type="password" label="Kata sandi awal" required minlength="8" autocomplete="new-password"
                                          help="Minimal 8 karakter, berisi huruf dan angka." />
                            <x-form.input name="password_confirmation" type="password" label="Ulangi kata sandi" required autocomplete="new-password" />
                        </div>
                    </div>
                </section>

                <section class="card mb-4" aria-labelledby="judulPokok">
                    <div class="card-header"><h2 class="card-title" id="judulPokok">Simpanan pokok</h2></div>
                    <div class="card-body">
                        <div class="form-check">
                            <input type="hidden" name="catat_simpanan_pokok" value="0">
                            <input class="form-check-input" type="checkbox" id="catat_simpanan_pokok" name="catat_simpanan_pokok" value="1" @checked(old('catat_simpanan_pokok', true))>
                            <label class="form-check-label" for="catat_simpanan_pokok">
                                Catat setoran simpanan pokok @rupiah(config('koperasi.simpanan_pokok')) hari ini
                            </label>
                        </div>
                    </div>
                </section>

                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg me-1" aria-hidden="true"></i>Simpan anggota</button>
            </div>
        </div>
    </form>
@endsection
