@extends('layouts.app')

@section('title', 'Dashboard')
@section('page', 'dashboard')

@section('content')
    <x-page-header title="Dashboard" :subtitle="now()->translatedFormat('l, d F Y')">
        <a href="{{ route('angsuran.index') }}" class="btn btn-nm"><i class="bi bi-calendar2-check me-1" aria-hidden="true"></i>Terima angsuran</a>
        <a href="{{ route('simpanan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Transaksi simpanan</a>
    </x-page-header>

    <x-dashboard-staf :statistik="$statistik" :pendaftar-baru="$pendaftarBaru" :pengajuan-baru="$pengajuanBaru" :jatuh-tempo="$jatuhTempo" />
@endsection
