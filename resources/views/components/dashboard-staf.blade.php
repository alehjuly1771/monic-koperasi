@props(['statistik', 'pendaftarBaru', 'pengajuanBaru', 'jatuhTempo'])

<x-summary-strip>
    <x-summary-item label="Anggota aktif" :value="number_format($statistik['anggota_aktif'], 0, ',', '.')"
                    :hint="$statistik['anggota_pending'] ? $statistik['anggota_pending'].' menunggu verifikasi' : 'Tidak ada pendaftar baru'"
                    :href="route('anggota.index')" />
    <x-summary-item label="Total simpanan" :value="'Rp '.number_format($statistik['saldo_simpanan'], 0, ',', '.')"
                    hint="Pokok, wajib, dan sukarela" :href="route('simpanan.index')" />
    <x-summary-item label="Piutang pinjaman" :value="'Rp '.number_format($statistik['piutang'], 0, ',', '.')"
                    :hint="$statistik['pinjaman_berjalan'].' pinjaman berjalan'" :href="route('pinjaman.index', ['status' => 'dicairkan'])" />
    <x-summary-item label="Angsuran terlambat" :value="$statistik['angsuran_terlambat']"
                    :tone="$statistik['angsuran_terlambat'] ? 'danger' : null"
                    :hint="$statistik['angsuran_terlambat'] ? 'Perlu ditagih' : 'Semua tepat waktu'"
                    :href="route('angsuran.index', ['terlambat' => 1])" />
</x-summary-strip>

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <section class="card h-100" aria-labelledby="judulGrafik">
            <div class="card-header">
                <h2 class="card-title" id="judulGrafik">Arus transaksi</h2>
                <div class="card-subtitle-text">Enam bulan terakhir</div>
            </div>
            <div class="card-body">
                <p class="text-muted small" id="grafikStatus" role="status">Memuat grafik...</p>
                <div class="chart-box">
                    <canvas id="grafikKeuangan" data-url="{{ route('dashboard.grafik') }}" role="img"
                            aria-label="Grafik setoran, penarikan, pencairan, dan angsuran per bulan"></canvas>
                </div>
            </div>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="card h-100" aria-labelledby="judulAntrian">
            <div class="card-header"><h2 class="card-title" id="judulAntrian">Perlu tindakan</h2></div>
            <div>
                @php
                    $antrian = [
                        ['Verifikasi anggota', 'bi-person-check', route('anggota.index', ['status' => 'pending']), $statistik['anggota_pending'], 'is-active'],
                        ['Keputusan pinjaman', 'bi-clipboard-check', route('pinjaman.index', ['status' => 'diajukan']), $statistik['pengajuan_baru'], 'is-active'],
                        ['Pencairan dana', 'bi-send', route('pinjaman.index', ['status' => 'disetujui']), $statistik['menunggu_pencairan'], 'is-active'],
                        ['Tagih angsuran terlambat', 'bi-alarm', route('angsuran.index', ['terlambat' => 1]), $statistik['angsuran_terlambat'], 'is-danger'],
                    ];
                @endphp
                @foreach ($antrian as [$label, $icon, $url, $jumlah, $kelas])
                    <a href="{{ $url }}" class="list-action">
                        <span><i class="bi {{ $icon }}" aria-hidden="true"></i>{{ $label }}</span>
                        <span @class(['count-pill', $kelas => $jumlah > 0])>{{ $jumlah }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-6">
        <section class="card h-100" aria-labelledby="judulJatuhTempo">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="card-title" id="judulJatuhTempo">Jatuh tempo 7 hari ke depan</h2>
                <a href="{{ route('angsuran.index') }}" class="small fw-semibold">Semua tagihan</a>
            </div>
            @if ($jatuhTempo->isEmpty())
                <x-empty-state icon="bi-calendar-check" message="Tidak ada angsuran yang jatuh tempo minggu ini." />
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th scope="col">Anggota</th><th scope="col">Jatuh tempo</th><th scope="col" class="text-end">Angsuran</th></tr></thead>
                        <tbody>
                            @foreach ($jatuhTempo as $a)
                                <tr>
                                    <td>
                                        <a href="{{ route('pinjaman.show', $a->pinjaman_id) }}" class="link-quiet">{{ $a->pinjaman->anggota->nama }}</a>
                                        <span class="cell-sub">{{ $a->pinjaman->kode_pinjaman }}, ke-{{ $a->angsuran_ke }}</span>
                                    </td>
                                    <td class="text-nowrap">
                                        {{ $a->jatuh_tempo->translatedFormat('d M Y') }}
                                        @if ($a->isTerlambat())<span class="cell-sub text-danger fw-semibold">Terlambat</span>@endif
                                    </td>
                                    <td class="text-end text-money">@rupiah($a->jumlah)</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
    <div class="col-xl-6">
        <section class="card h-100" aria-labelledby="judulPengajuan">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="card-title" id="judulPengajuan">Pinjaman dalam proses</h2>
                <a href="{{ route('pinjaman.index') }}" class="small fw-semibold">Semua pinjaman</a>
            </div>
            @if ($pengajuanBaru->isEmpty())
                <x-empty-state icon="bi-clipboard" message="Tidak ada pengajuan yang menunggu." />
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th scope="col">Anggota</th><th scope="col" class="text-end">Jumlah</th><th scope="col">Status</th></tr></thead>
                        <tbody>
                            @foreach ($pengajuanBaru as $p)
                                <tr>
                                    <td>
                                        <a href="{{ route('pinjaman.show', $p) }}" class="link-quiet">{{ $p->anggota->nama }}</a>
                                        <span class="cell-sub">Diajukan {{ $p->tanggal_pengajuan->translatedFormat('d M Y') }}</span>
                                    </td>
                                    <td class="text-end text-money">@rupiah($p->jumlah_pinjaman)</td>
                                    <td><x-status-badge :status="$p->status" :label="$p->statusLabel()" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>

    @if ($pendaftarBaru->isNotEmpty())
        <div class="col-12">
            <section class="card" aria-labelledby="judulPendaftar">
                <div class="card-header"><h2 class="card-title" id="judulPendaftar">Pendaftar menunggu verifikasi</h2></div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th scope="col">Nama</th><th scope="col">No. HP</th><th scope="col">Mendaftar</th><th scope="col" class="text-end"><span class="visually-hidden">Aksi</span></th></tr></thead>
                        <tbody>
                            @foreach ($pendaftarBaru as $a)
                                <tr>
                                    <td class="fw-semibold">{{ $a->nama }}</td>
                                    <td>{{ $a->no_hp }}</td>
                                    <td>{{ $a->created_at->diffForHumans() }}</td>
                                    <td class="text-end"><a href="{{ route('anggota.show', $a) }}" class="btn btn-nm btn-sm">Tinjau</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    @endif
</div>
