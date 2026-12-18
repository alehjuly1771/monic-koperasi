@extends('layouts.app')

@section('title', 'Pinjaman '.$pinjaman->kode_pinjaman)

@section('content')
    <x-page-header :title="'Pinjaman '.$pinjaman->kode_pinjaman" :subtitle="$pinjaman->anggota->nama.' ('.$pinjaman->anggota->no_anggota.')'"
                   :back="route('pinjaman.index')" back-label="Pinjaman">
        <button type="button" class="btn btn-nm" data-print><i class="bi bi-printer me-1" aria-hidden="true"></i>Cetak</button>
    </x-page-header>

    {{-- Tindakan sesuai tahap pinjaman dan peran pengguna --}}
    @can('decide', $pinjaman)
        <section class="card mb-4 d-print-none" aria-labelledby="judulKeputusan">
            <div class="card-header"><h2 class="card-title" id="judulKeputusan">Keputusan pengajuan</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('pinjaman.putuskan', $pinjaman) }}" class="needs-validation" data-once
                      data-confirm="Simpan keputusan untuk pengajuan {{ $pinjaman->kode_pinjaman }}?">
                    @csrf
                    @method('PATCH')
                    <fieldset class="mb-3">
                        <legend class="form-label">Keputusan</legend>
                        <div class="segmented">
                            <div>
                                <input type="radio" class="btn-check" name="keputusan" id="keputusan_setujui" value="setujui" required @checked(old('keputusan') === 'setujui')>
                                <label for="keputusan_setujui">Setujui</label>
                            </div>
                            <div>
                                <input type="radio" class="btn-check" name="keputusan" id="keputusan_tolak" value="tolak" @checked(old('keputusan') === 'tolak')>
                                <label for="keputusan_tolak">Tolak</label>
                            </div>
                        </div>
                    </fieldset>
                    <x-form.input name="catatan" label="Catatan" maxlength="255" help="Wajib diisi bila pengajuan ditolak." />
                    <button type="submit" class="btn btn-primary">Simpan keputusan</button>
                </form>
            </div>
        </section>
    @endcan

    @can('disburse', $pinjaman)
        <section class="card mb-4 d-print-none" aria-labelledby="judulPencairan">
            <div class="card-header"><h2 class="card-title" id="judulPencairan">Pencairan dana</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('pinjaman.cairkan', $pinjaman) }}" class="row g-3 align-items-end needs-validation" data-once
                      data-confirm="Cairkan dana @rupiah($pinjaman->jumlah_pinjaman) kepada {{ $pinjaman->anggota->nama }}? Jadwal angsuran akan dibuat otomatis.">
                    @csrf
                    @method('PATCH')
                    <x-form.input class="col-sm-6 mb-0" name="tanggal_pencairan" type="date" label="Tanggal pencairan" :value="today()->format('Y-m-d')" required
                                  min="{{ ($pinjaman->diputuskan_pada ?? $pinjaman->tanggal_pengajuan)->format('Y-m-d') }}" max="{{ today()->format('Y-m-d') }}" />
                    <div class="col-sm-6">
                        <button type="submit" class="btn btn-success w-100">Cairkan dana</button>
                    </div>
                </form>
            </div>
        </section>
    @endcan

    @if ($angsuranBerikutnya)
        @can('payInstallment', $pinjaman)
            <section class="card mb-4 d-print-none" aria-labelledby="judulBayar">
                <div class="card-header"><h2 class="card-title" id="judulBayar">Terima pembayaran angsuran ke-{{ $angsuranBerikutnya->angsuran_ke }}</h2></div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-sm-4"><div class="small text-muted">Jatuh tempo</div><div class="fw-semibold">{{ $angsuranBerikutnya->jatuh_tempo->translatedFormat('d F Y') }}</div></div>
                        <div class="col-sm-4"><div class="small text-muted">Nilai angsuran</div><div class="fw-semibold text-money">@rupiah($angsuranBerikutnya->jumlah)</div></div>
                        <div class="col-sm-4">
                            <div class="small text-muted">Estimasi denda (bayar hari ini)</div>
                            <div @class(['fw-semibold text-money', 'text-danger' => $estimasiDenda > 0])>@rupiah($estimasiDenda)</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('angsuran.store', $pinjaman) }}" class="row g-3 align-items-end needs-validation" data-once
                          data-confirm="Catat pembayaran angsuran ke-{{ $angsuranBerikutnya->angsuran_ke }}? Denda dihitung otomatis berdasarkan tanggal bayar.">
                        @csrf
                        <x-form.input class="col-md-4 mb-0" name="tanggal_bayar" type="date" label="Tanggal bayar" :value="today()->format('Y-m-d')" required
                                      min="{{ $tanggalBayarMin->format('Y-m-d') }}" max="{{ today()->format('Y-m-d') }}" />
                        <x-form.input class="col-md-5 mb-0" name="keterangan" label="Keterangan" maxlength="255" placeholder="Opsional" />
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">Terima pembayaran</button>
                        </div>
                    </form>
                </div>
            </section>
        @endcan
    @endif

    <div class="row g-4">
        <div class="col-xl-4">
            <section class="card h-100" aria-labelledby="judulDetail">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="card-title" id="judulDetail">Rincian</h2>
                    <x-status-badge :status="$pinjaman->status" :label="$pinjaman->statusLabel()" />
                </div>
                <div class="card-body">
                    @php($lunas = $pinjaman->angsuran->where('status', 'lunas')->count())
                    <div class="figure-block mb-4">
                        <div class="figure-label">Sisa kewajiban</div>
                        <div class="figure-value">@rupiah($pinjaman->sisa_kewajiban)</div>
                        @if ($pinjaman->angsuran->isNotEmpty())
                            <div class="small text-muted">{{ $lunas }} dari {{ $pinjaman->tenor_bulan }} angsuran lunas</div>
                        @endif
                    </div>
                    <dl class="detail-list mb-0">
                        <dt>Pokok pinjaman</dt><dd class="text-money">@rupiah($pinjaman->jumlah_pinjaman)</dd>
                        <dt>Tenor & bunga</dt><dd>{{ $pinjaman->tenor_bulan }} bulan · {{ rtrim(rtrim(number_format($pinjaman->bunga_persen, 2, ',', '.'), '0'), ',') }}% flat/bulan</dd>
                        <dt>Total bunga</dt><dd class="text-money">@rupiah($pinjaman->total_bunga)</dd>
                        <dt>Total kewajiban</dt><dd class="text-money">@rupiah($pinjaman->total_kewajiban)</dd>
                        <dt>Angsuran per bulan</dt><dd class="text-money">@rupiah($pinjaman->angsuran_per_bulan)</dd>
                        <dt>Tujuan</dt><dd>{{ $pinjaman->tujuan }}</dd>
                        <dt>Diajukan</dt><dd>{{ $pinjaman->tanggal_pengajuan->translatedFormat('d F Y') }} oleh {{ $pinjaman->pengaju->name }}</dd>
                        @if ($pinjaman->diputuskan_pada)
                            <dt>{{ $pinjaman->status === 'ditolak' ? 'Ditolak' : 'Disetujui' }}</dt>
                            <dd>{{ $pinjaman->diputuskan_pada->translatedFormat('d F Y H:i') }} oleh {{ $pinjaman->pemutus?->name ?? '-' }}</dd>
                        @endif
                        @if ($pinjaman->catatan_keputusan)
                            <dt>Catatan</dt><dd>{{ $pinjaman->catatan_keputusan }}</dd>
                        @endif
                        @if ($pinjaman->tanggal_pencairan)
                            <dt>Dicairkan</dt><dd>{{ $pinjaman->tanggal_pencairan->translatedFormat('d F Y') }} oleh {{ $pinjaman->pencair?->name ?? '-' }}</dd>
                        @endif
                        @if ($pinjaman->tanggal_lunas)
                            <dt>Lunas</dt><dd>{{ $pinjaman->tanggal_lunas->translatedFormat('d F Y') }}</dd>
                        @endif
                    </dl>
                </div>
            </section>
        </div>

        <div class="col-xl-8">
            <section class="card h-100" aria-labelledby="judulJadwal">
                <div class="card-header">
                    <h2 class="card-title" id="judulJadwal">{{ $pinjaman->angsuran->isEmpty() ? 'Proyeksi jadwal angsuran' : 'Jadwal angsuran' }}</h2>
                    @if ($pinjaman->angsuran->isEmpty())
                        <div class="small text-muted">Tanggal jatuh tempo ditetapkan saat dana dicairkan.</div>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <caption class="visually-hidden">Jadwal angsuran pinjaman {{ $pinjaman->kode_pinjaman }}</caption>
                        <thead>
                            <tr>
                                <th scope="col">Ke</th>
                                <th scope="col">Jatuh tempo</th>
                                <th scope="col" class="text-end">Pokok</th>
                                <th scope="col" class="text-end">Bunga</th>
                                <th scope="col" class="text-end">Angsuran</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pinjaman->angsuran as $a)
                                <tr>
                                    <td>{{ $a->angsuran_ke }}</td>
                                    <td class="text-nowrap">{{ $a->jatuh_tempo->translatedFormat('d M Y') }}</td>
                                    <td class="text-end text-money">@rupiah($a->pokok)</td>
                                    <td class="text-end text-money">@rupiah($a->bunga)</td>
                                    <td class="text-end text-money fw-semibold">@rupiah($a->jumlah)</td>
                                    <td>
                                        @if ($a->isLunas())
                                            <a href="{{ route('angsuran.show', $a) }}" class="text-decoration-none" aria-label="Bukti bayar angsuran ke-{{ $a->angsuran_ke }}">
                                                <x-status-badge status="lunas" label="Lunas" />
                                            </a>
                                            <div class="small text-muted">
                                                {{ $a->tanggal_bayar->translatedFormat('d M Y') }}
                                                @if ($a->denda > 0) · denda @rupiah($a->denda) @endif
                                            </div>
                                        @elseif ($a->isTerlambat())
                                            <x-status-badge status="terlambat" label="Terlambat" />
                                        @else
                                            <span class="small text-muted">Belum bayar</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                @foreach ($proyeksi as $baris)
                                    <tr>
                                        <td>{{ $baris['angsuran_ke'] }}</td>
                                        <td class="text-muted">Bulan ke-{{ $baris['angsuran_ke'] }}</td>
                                        <td class="text-end text-money">@rupiah($baris['pokok'])</td>
                                        <td class="text-end text-money">@rupiah($baris['bunga'])</td>
                                        <td class="text-end text-money fw-semibold">@rupiah($baris['jumlah'])</td>
                                        <td><span class="small text-muted">Proyeksi</span></td>
                                    </tr>
                                @endforeach
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection
