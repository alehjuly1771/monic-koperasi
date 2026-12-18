@extends('layouts.app')

@section('title', 'Dashboard')
@section('page', 'dashboard')

@section('content')
    <x-page-header title="Dashboard" :subtitle="now()->translatedFormat('l, d F Y')">
        <a href="{{ route('laporan.index') }}" class="btn btn-nm"><i class="bi bi-file-earmark-text me-1" aria-hidden="true"></i>Laporan</a>
        <a href="{{ route('pinjaman.index', ['status' => 'diajukan']) }}" class="btn btn-primary">Tinjau pengajuan</a>
    </x-page-header>

    <x-dashboard-staf :statistik="$statistik" :pendaftar-baru="$pendaftarBaru" :pengajuan-baru="$pengajuanBaru" :jatuh-tempo="$jatuhTempo" />
@endsection
