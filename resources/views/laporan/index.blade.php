@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <x-page-header title="Laporan" subtitle="Rekap transaksi koperasi per periode. Dapat dicetak atau diekspor ke CSV.">
        <button type="button" class="btn btn-nm" data-print><i class="bi bi-printer me-1" aria-hidden="true"></i>Cetak</button>
        <a href="{{ route('laporan.export', request()->only(['jenis', 'dari', 'sampai'])) }}" class="btn btn-primary">
            <i class="bi bi-download me-1" aria-hidden="true"></i>Ekspor CSV
        </a>
    </x-page-header>

    <section class="card mb-4 d-print-none" aria-label="Filter laporan">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-lg-4">
                    <label for="jenis" class="form-label">Jenis laporan</label>
                    <select id="jenis" name="jenis" class="form-select">
                        @foreach ($daftarJenis as $value => $label)
                            <option value="{{ $value }}" @selected($jenis === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <label for="dari" class="form-label">Dari tanggal</label>
                    <input type="date" id="dari" name="dari" value="{{ $dari->format('Y-m-d') }}" class="form-control">
                </div>
                <div class="col-sm-6 col-lg-3">
                    <label for="sampai" class="form-label">Sampai tanggal</label>
                    <input type="date" id="sampai" name="sampai" value="{{ $sampai->format('Y-m-d') }}" class="form-control">
                </div>
                <div class="col-lg-auto ms-lg-auto">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>
            @if ($jenis === 'anggota')
                <p class="form-text mb-0 mt-2">Rekap saldo anggota menampilkan posisi saat ini dan tidak dipengaruhi periode.</p>
            @endif
        </div>
    </section>

    <h2 class="h5 mb-0">{{ $laporan['judul'] }}</h2>
    <p class="text-muted mb-3">
        @if ($jenis === 'anggota')
            Posisi per {{ now()->translatedFormat('d F Y') }}
        @else
            Periode {{ $dari->translatedFormat('d F Y') }} s.d. {{ $sampai->translatedFormat('d F Y') }}
        @endif
    </p>

    <x-summary-strip :cols="count($laporan['ringkasan'])">
        @foreach ($laporan['ringkasan'] as $label => $nilai)
            <x-summary-item :label="$label" :value="is_float($nilai) ? 'Rp '.number_format($nilai, 0, ',', '.') : number_format($nilai, 0, ',', '.')"
                            :tone="$loop->last && is_float($nilai) ? ($nilai < 0 ? 'danger' : 'success') : null" />
        @endforeach
    </x-summary-strip>

    <section class="card" aria-label="Tabel laporan">
        @if ($laporan['baris']->isEmpty())
            <x-empty-state icon="bi-file-earmark-x" message="Tidak ada data pada periode ini." />
        @else
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <caption class="visually-hidden">{{ $laporan['judul'] }}</caption>
                    <thead>
                        <tr>
                            @foreach ($laporan['kolom'] as $kolom)
                                <th scope="col" @class(['text-end' => in_array($kolom['tipe'], ['uang', 'angka'])])>{{ $kolom['label'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($laporan['baris'] as $baris)
                            <tr>
                                @foreach ($laporan['kolom'] as $kunci => $kolom)
                                    @switch($kolom['tipe'])
                                        @case('uang')
                                            <td class="text-end text-money">
                                                @if ((float) $baris[$kunci] == 0)<span class="text-muted">-</span>@else @rupiah($baris[$kunci]) @endif
                                            </td>
                                            @break
                                        @case('tanggal')
                                            <td class="text-nowrap">{{ $baris[$kunci]?->format('d/m/Y') }}</td>
                                            @break
                                        @case('angka')
                                            <td class="text-end">{{ $baris[$kunci] }}</td>
                                            @break
                                        @default
                                            <td>{{ $baris[$kunci] }}</td>
                                    @endswitch
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
