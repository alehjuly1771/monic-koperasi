@extends('layouts.app')

@php($baru = ! $pengguna->exists)

@section('title', $baru ? 'Tambah Staf' : 'Ubah Akun')

@section('content')
    <x-page-header :title="$baru ? 'Tambah akun staf' : 'Ubah akun staf'" :subtitle="$baru ? 'Buat akun admin atau petugas.' : $pengguna->email"
                   :back="route('pengguna.index')" back-label="Pengguna" />

    <form method="POST" action="{{ $baru ? route('pengguna.store') : route('pengguna.update', $pengguna) }}" class="needs-validation" data-once>
        @csrf
        @unless ($baru) @method('PUT') @endunless

        <section class="card" style="max-width: 720px" aria-label="Form akun staf">
            <div class="card-body">
                <div class="row">
                    <x-form.input class="col-md-6 mb-3" name="name" label="Nama" :value="$pengguna->name" required maxlength="255" />
                    <x-form.input class="col-md-6 mb-3" name="email" type="email" label="Email" :value="$pengguna->email" required autocomplete="off" />
                    <x-form.select class="col-md-6 mb-3" name="role" label="Peran" :options="[\App\Models\User::ROLE_ADMIN => 'Admin', \App\Models\User::ROLE_PETUGAS => 'Petugas']"
                                   :value="$pengguna->role" required help="Admin dapat menyetujui pinjaman dan mengelola pengguna." />
                </div>
                <div class="row">
                    <x-form.input class="col-md-6 mb-3" name="password" type="password" :label="$baru ? 'Kata sandi' : 'Kata sandi baru'"
                                  :required="$baru" minlength="8" autocomplete="new-password"
                                  :help="$baru ? 'Minimal 8 karakter, berisi huruf dan angka.' : 'Kosongkan bila tidak diganti.'" />
                    <x-form.input class="col-md-6 mb-3" name="password_confirmation" type="password" label="Ulangi kata sandi" :required="$baru" autocomplete="new-password" />
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('pengguna.index') }}" class="btn btn-nm">Batal</a>
                <button type="submit" class="btn btn-primary">{{ $baru ? 'Buat akun' : 'Simpan perubahan' }}</button>
            </div>
        </section>
    </form>
@endsection
