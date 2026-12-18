@extends('layouts.app')

@section('title', 'Angsuran')

@section('content')
    <x-page-header title="Angsuran" subtitle="Tagihan angsuran berjalan dan riwayat pembayaran." />

    <nav class="segmented mb-4" aria-label="Tampilan angsuran">
        <a href="{{ route('angsuran.index', ['tab' => 'tagihan']) }}" @class(['nav-link', 'active' => $tab === 'tagihan']) @if ($tab === 'tagihan') aria-current="page" @endif>
            Tagihan berjalan
        </a>
        <a href="{{ route('angsuran.index', ['tab' => 'riwayat']) }}" @class(['nav-link', 'active' => $tab === 'riwayat']) @if ($tab === 'riwayat') aria-current="page" @endif>
            Riwayat pembayaran
        </a>
    </nav>

    <div class="card">
        <div class="card-filter">
            <form method="GET" class="row g-2 align-items-end" role="search">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="col-md-6">
                    <label for="q" class="form-label">Cari</label>
                    <input type="search" id="q" name="q" value="{{ $filter['q'] ?? '' }}" class="form-control" placeholder="Kode pinjaman / nama / no. anggota">
                </div>
                @if ($tab === 'tagihan')
                    <div class="col-md-3">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="terlambat" name="terlambat" value="1" @checked($filter['terlambat'] ?? false)>
                            <label class="form-check-label" for="terlambat">Hanya yang terlambat</label>
                        </div>
                    </div>
                @endif
                <div class="col-md-auto d-flex gap-2 ms-md-auto">
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                    <a href="{{ route('angsuran.index', ['tab' => $tab]) }}" class="btn btn-nm">Reset</a>
                </div>
            </form>
        </div>

        @if ($angsuran->isEmpty())
            <x-empty-state icon="bi-calendar-check" :message="$tab === 'tagihan' ? 'Tidak ada tagihan angsuran.' : 'Belum ada pembayaran angsuran.'" />
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <caption class="visually-hidden">{{ $tab === 'tagihan' ? 'Tagihan angsuran' : 'Riwayat pembayaran angsuran' }}</caption>
                    <thead>
                        <tr>
                            <th scope="col">Anggota</th>
                            <th scope="col">Pinjaman</th>
                            <th scope="col">Ke</th>
                            @if ($tab === 'tagihan')
                                <th scope="col">Jatuh tempo</th>
                                <th scope="col" class="text-end">Angsuran</th>
                                <th scope="col" class="text-end">Aksi</th>
                            @else
                                <th scope="col">Tgl bayar</th>
                                <th scope="col" class="text-end">Denda</th>
                                <th scope="col" class="text-end">Total dibayar</th>
                                <th scope="col">Petugas</th>
                                <th scope="col" class="text-end"><span class="visually-hidden">Aksi</span></th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($angsuran as $a)
                            <tr>
                                <td>{{ $a->pinjaman->anggota->nama }}<div class="small text-muted">{{ $a->pinjaman->anggota->no_anggota }}</div></td>
                                <td><a href="{{ route('pinjaman.show', $a->pinjaman_id) }}" class="fw-semibold">{{ $a->pinjaman->kode_pinjaman }}</a></td>
                                <td>{{ $a->angsuran_ke }}</td>
                                @if ($tab === 'tagihan')
                                    <td class="text-nowrap">
                                        {{ $a->jatuh_tempo->translatedFormat('d M Y') }}
                                        @if ($a->isTerlambat())
                                            <x-status-badge status="terlambat" :label="'Terlambat '.(int) $a->jatuh_tempo->diffInDays(today()).' hari'" />
                                        @endif
                                    </td>
                                    <td class="text-end text-money">@rupiah($a->jumlah)</td>
                                    <td class="text-end"><a href="{{ route('pinjaman.show', $a->pinjaman_id) }}#judulBayar" class="btn btn-primary btn-sm">Terima bayar</a></td>
                                @else
                                    <td class="text-nowrap">{{ $a->tanggal_bayar->translatedFormat('d M Y') }}</td>
                                    <td class="text-end text-money">@rupiah($a->denda)</td>
                                    <td class="text-end text-money fw-semibold">@rupiah($a->total_bayar)</td>
                                    <td>{{ $a->petugas?->name ?? '-' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('angsuran.show', $a) }}" class="btn btn-nm btn-sm" aria-label="Bukti bayar {{ $a->kode_transaksi }}"><i class="bi bi-receipt" aria-hidden="true"></i></a>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($angsuran->hasPages())
                <div class="card-footer">{{ $angsuran->links() }}</div>
            @endif
        @endif
    </div>
@endsection
