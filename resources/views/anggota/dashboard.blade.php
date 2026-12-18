@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <x-page-header :title="'Halo, '.str(auth()->user()->name)->before(' ')"
                   :subtitle="$anggota?->no_anggota ? 'No. anggota '.$anggota->no_anggota : 'Ringkasan keanggotaan Anda'" />

    @if (! $anggota)
        <div class="alert alert-warning d-flex gap-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill alert-icon" aria-hidden="true"></i>
            <div>Akun Anda belum terhubung dengan data anggota. Hubungi petugas koperasi.</div>
        </div>
    @elseif ($anggota->status === \App\Models\Anggota::STATUS_PENDING)
        <section class="card" aria-labelledby="judulPending" style="max-width: 640px">
            <div class="card-body p-4">
                <x-status-badge status="pending" label="Menunggu verifikasi" />
                <h2 class="h5 mt-3 mb-2" id="judulPending">Pendaftaran Anda sedang diperiksa</h2>
                <p class="text-muted mb-3">
                    Petugas akan mencocokkan data dengan KTP Anda. Setelah disetujui, Anda mendapat nomor anggota dan dapat mengajukan pinjaman.
                </p>
                <div class="figure-block">
                    <div class="figure-label">Siapkan simpanan pokok</div>
                    <div class="figure-value">@rupiah(config('koperasi.simpanan_pokok'))</div>
                </div>
            </div>
        </section>
    @elseif ($anggota->status === \App\Models\Anggota::STATUS_DITOLAK)
        <div class="alert alert-danger d-flex gap-2" role="alert">
            <i class="bi bi-x-circle-fill alert-icon" aria-hidden="true"></i>
            <div>Pendaftaran Anda belum dapat disetujui. Silakan hubungi pengurus koperasi untuk informasi lebih lanjut.</div>
        </div>
    @elseif ($anggota->status === \App\Models\Anggota::STATUS_NONAKTIF)
        <div class="alert alert-warning d-flex gap-2" role="alert">
            <i class="bi bi-pause-circle-fill alert-icon" aria-hidden="true"></i>
            <div>Keanggotaan Anda sedang nonaktif. Hubungi pengurus koperasi untuk mengaktifkan kembali.</div>
        </div>
    @endif

    @if ($anggota && $anggota->isAktif())
        @php($sisaPinjaman = $pinjamanAktif?->isStatus('dicairkan') ? (float) $pinjamanAktif->sisa_kewajiban : 0)

        <x-summary-strip :cols="3">
            <x-summary-item label="Total simpanan" :value="'Rp '.number_format($saldo['total'], 0, ',', '.')"
                            :hint="'Sukarela Rp '.number_format($saldo['sukarela'], 0, ',', '.').' dapat ditarik'" :href="route('simpanan.index')" />
            <x-summary-item label="Sisa pinjaman" :value="'Rp '.number_format($sisaPinjaman, 0, ',', '.')"
                            :hint="$pinjamanAktif ? $pinjamanAktif->statusLabel() : 'Tidak ada pinjaman berjalan'" :href="route('pinjaman.index')" />
            <x-summary-item label="Anggota sejak" :value="$anggota->tanggal_bergabung?->translatedFormat('d M Y') ?? '-'" :hint="$anggota->no_anggota" />
        </x-summary-strip>

        <div class="row g-4">
            <div class="col-xl-5">
                <section class="card h-100" aria-labelledby="judulPinjaman">
                    <div class="card-header"><h2 class="card-title" id="judulPinjaman">Pinjaman</h2></div>
                    <div class="card-body">
                        @if ($pinjamanAktif)
                            @php($berikutnya = $pinjamanAktif->angsuranBerikutnya())
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <div class="fw-bold">{{ $pinjamanAktif->kode_pinjaman }}</div>
                                    <div class="small text-muted">@rupiah($pinjamanAktif->jumlah_pinjaman), {{ $pinjamanAktif->tenor_bulan }} bulan</div>
                                </div>
                                <x-status-badge :status="$pinjamanAktif->status" :label="$pinjamanAktif->statusLabel()" />
                            </div>
                            @if ($berikutnya)
                                <div class="figure-block mb-3">
                                    <div class="figure-label">Angsuran ke-{{ $berikutnya->angsuran_ke }}</div>
                                    <div class="figure-value">@rupiah($berikutnya->jumlah)</div>
                                    <div @class(['small', 'text-danger fw-semibold' => $berikutnya->isTerlambat(), 'text-muted' => ! $berikutnya->isTerlambat()])>
                                        {{ $berikutnya->isTerlambat() ? 'Terlambat, jatuh tempo' : 'Jatuh tempo' }} {{ $berikutnya->jatuh_tempo->translatedFormat('d F Y') }}
                                    </div>
                                </div>
                            @elseif ($pinjamanAktif->isStatus('diajukan'))
                                <p class="text-muted small">Pengajuan sedang ditinjau pengurus.</p>
                            @elseif ($pinjamanAktif->isStatus('disetujui'))
                                <p class="text-muted small">Pengajuan disetujui. Dana akan dicairkan oleh petugas.</p>
                            @endif
                            <a href="{{ route('pinjaman.show', $pinjamanAktif) }}" class="btn btn-nm w-100">Lihat jadwal angsuran</a>
                        @else
                            <x-empty-state icon="bi-cash-coin" message="Anda tidak memiliki pinjaman berjalan.">
                                @can('create', \App\Models\Pinjaman::class)
                                    <a href="{{ route('pinjaman.create') }}" class="btn btn-primary mt-3">Ajukan pinjaman</a>
                                @endcan
                            </x-empty-state>
                        @endif
                    </div>
                </section>
            </div>
            <div class="col-xl-7">
                <section class="card h-100" aria-labelledby="judulTransaksi">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h2 class="card-title" id="judulTransaksi">Transaksi simpanan terakhir</h2>
                        <a href="{{ route('simpanan.index') }}" class="small fw-semibold">Buku simpanan</a>
                    </div>
                    @if ($transaksiTerakhir->isEmpty())
                        <x-empty-state icon="bi-receipt" message="Belum ada transaksi simpanan." />
                    @else
                        <div class="table-responsive">
                            <table class="table">
                                <thead><tr><th scope="col">Tanggal</th><th scope="col">Keterangan</th><th scope="col" class="text-end">Jumlah</th></tr></thead>
                                <tbody>
                                    @foreach ($transaksiTerakhir as $t)
                                        <tr>
                                            <td class="text-nowrap">{{ $t->tanggal->translatedFormat('d M Y') }}</td>
                                            <td>{{ $t->tipeLabel() }} {{ strtolower($t->jenisLabel()) }}</td>
                                            <td @class(['text-end text-money fw-semibold', 'text-danger' => $t->tipe === 'tarik'])>{{ $t->tipe === 'tarik' ? '-' : '+' }}@rupiah($t->jumlah)</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            </div>
        </div>
    @endif
@endsection
