@extends('layouts.app')

@section('title', 'Ubah Data Anggota')

@section('content')
    <x-page-header title="Ubah data anggota" :subtitle="$anggota->nama" :back="route('anggota.show', $anggota)" :back-label="$anggota->nama" />

    <form method="POST" action="{{ route('anggota.update', $anggota) }}" class="needs-validation" data-once>
        @csrf
        @method('PUT')
        <section class="card" aria-label="Form data anggota">
            <div class="card-body">
                @include('anggota._fields', ['anggota' => $anggota])
            </div>
            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('anggota.show', $anggota) }}" class="btn btn-nm">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan perubahan</button>
            </div>
        </section>
    </form>
@endsection
