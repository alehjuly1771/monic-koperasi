@extends('layouts.app')

@section('title', $anggota->nama)

@section('content')
    <x-page-header :title="$anggota->nama" :back="route('anggota.index')" back-label="Data anggota"
                   :subtitle="$anggota->no_anggota ? 'No. anggota '.$anggota->no_anggota : 'Belum memiliki nomor anggota'">
        @can('update', $anggota)
            <a href="{{ route('anggota.edit', $anggota) }}" class="btn btn-nm"><i class="bi bi-pencil me-1" aria-hidden="true"></i>Ubah data</a>
        @endcan
        @if ($anggota->isAktif())
            <a href="{{ route('pinjaman.create', ['anggota' => $anggota->id]) }}" class="btn btn-nm">Ajukan pinjaman</a>
            <a href="{{ route('simpanan.create', ['anggota' => $anggota->id]) }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Transaksi simpanan</a>
        @endif
    </x-page-header>

    @can('verify', $anggota)
        <section class="card mb-4" aria-labelledby="judulVerifikasi">
            <div class="card-body d-flex flex-wrap gap-3 justify-content-between align-items-center">
                <div style="max-width: 60ch">
                    <h2 class="card-title mb-1" id="judulVerifikasi">Pendaftaran menunggu verifikasi</h2>
                    <p class="text-muted small mb-0">Cocokkan NIK, nama, dan tanggal lahir dengan KTP sebelum menyetujui.</p>
                </div>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <form method="POST" action="{{ route('anggota.verifikasi', $anggota) }}" data-once
                          data-confirm="Tolak pendaftaran {{ $anggota->nama }}?" data-confirm-variant="danger" data-confirm-label="Ya, tolak">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="keputusan" value="tolak">
                        <button type="submit" class="btn btn-nm btn-nm-danger">Tolak</button>
                    </form>
                    <form method="POST" action="{{ route('anggota.verifikasi', $anggota) }}" class="d-flex flex-wrap gap-3 align-items-center" data-once
                          data-confirm="Setujui {{ $anggota->nama }} sebagai anggota aktif?">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="keputusan" value="setujui">
                        <div class="form-check mb-0">
                            <input type="hidden" name="catat_simpanan_pokok" value="0">
                            <input class="form-check-input" type="checkbox" id="verif_pokok" name="catat_simpanan_pokok" value="1" checked>
                            <label class="form-check-label small" for="verif_pokok">Catat simpanan pokok @rupiah(config('koperasi.simpanan_pokok'))</label>
                        </div>
                        <button type="submit" class="btn btn-success">Setujui anggota</button>
                    </form>
                </div>
            </div>
        </section>
    @endcan

    <section class="card mb-4" aria-labelledby="judulProfil">
        <div class="card-header d-flex justify-content-between align-items-center gap-2">
            <h2 class="card-title" id="judulProfil">Data diri</h2>
            <x-status-badge :status="$anggota->status" :label="$anggota->statusLabel()" />
        </div>
        <div class="card-body">
            <dl class="detail-grid">
                <div><dt>NIK</dt><dd>{{ $anggota->nik }}</dd></div>
                <div><dt>Jenis kelamin</dt><dd>{{ $anggota->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd></div>
                <div><dt>Tempat, tanggal lahir</dt><dd>{{ $anggota->tempat_lahir }}, {{ $anggota->tanggal_lahir->translatedFormat('d F Y') }}</dd></div>
                <div><dt>No. HP</dt><dd>{{ $anggota->no_hp }}</dd></div>
                <div><dt>Pekerjaan</dt><dd>{{ $anggota->pekerjaan ?: '-' }}</dd></div>
                <div><dt>Akun login</dt><dd>{{ $anggota->user?->email ?? 'Tidak memiliki akun' }}</dd></div>
                <div><dt>Bergabung</dt><dd>{{ $anggota->tanggal_bergabung?->translatedFormat('d F Y') ?? '-' }}</dd></div>
                @if ($anggota->verifikator)
                    <div><dt>Diverifikasi oleh</dt><dd>{{ $anggota->verifikator->name }}</dd></div>
                @endif
                <div class="span-all"><dt>Alamat</dt><dd>{{ $anggota->alamat }}</dd></div>
            </dl>
        </div>
        @canany(['changeStatus', 'delete'], $anggota)
            <div class="card-footer d-flex flex-wrap gap-2 justify-content-end">
                @can('delete', $anggota)
                    <form method="POST" action="{{ route('anggota.destroy', $anggota) }}"
                          data-confirm="Hapus data {{ $anggota->nama }}? Hanya anggota tanpa transaksi yang dapat dihapus."
                          data-confirm-variant="danger" data-confirm-label="Ya, hapus">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-nm btn-nm-danger btn-sm">Hapus anggota</button>
                    </form>
                @endcan
                @can('changeStatus', $anggota)
                    <form method="POST" action="{{ route('anggota.status', $anggota) }}"
                          data-confirm="{{ $anggota->isAktif() ? 'Nonaktifkan anggota ini? Akun loginnya juga dinonaktifkan.' : 'Aktifkan kembali anggota ini?' }}"
                          data-confirm-variant="{{ $anggota->isAktif() ? 'danger' : 'primary' }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $anggota->isAktif() ? 'nonaktif' : 'aktif' }}">
                        <button type="submit" class="btn btn-nm btn-sm">{{ $anggota->isAktif() ? 'Nonaktifkan' : 'Aktifkan kembali' }}</button>
                    </form>
                @endcan
            </div>
        @endcanany
    </section>

    @if ($anggota->no_anggota)
        <x-summary-strip>
            @foreach (\App\Models\Simpanan::JENIS as $jenis => $label)
                <x-summary-item :label="$label" :value="'Rp '.number_format($saldo[$jenis], 0, ',', '.')" />
            @endforeach
            <x-summary-item label="Total simpanan" :value="'Rp '.number_format($saldo['total'], 0, ',', '.')" tone="success" />
        </x-summary-strip>

        <div class="row g-4">
            <div class="col-xxl-5">
                <section class="card h-100" aria-labelledby="judulPinjamanAnggota">
                    <div class="card-header"><h2 class="card-title" id="judulPinjamanAnggota">Riwayat pinjaman</h2></div>
                    @if ($pinjaman->isEmpty())
                        <x-empty-state icon="bi-cash-coin" message="Belum pernah mengajukan pinjaman." />
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead><tr><th scope="col">Pinjaman</th><th scope="col" class="text-end">Sisa</th><th scope="col">Status</th></tr></thead>
                                <tbody>
                                    @foreach ($pinjaman as $p)
                                        <tr>
                                            <td>
                                                <a href="{{ route('pinjaman.show', $p) }}" class="link-quiet">{{ $p->kode_pinjaman }}</a>
                                                <span class="cell-sub">@rupiah($p->jumlah_pinjaman), {{ $p->tanggal_pengajuan->translatedFormat('d M Y') }}</span>
                                            </td>
                                            <td class="text-end text-money">@rupiah($p->sisa_kewajiban)</td>
                                            <td><x-status-badge :status="$p->status" :label="$p->statusLabel()" /></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            </div>

            <div class="col-xxl-7">
                <section class="card h-100" aria-labelledby="judulMutasi">
                    <div class="card-header"><h2 class="card-title" id="judulMutasi">Mutasi simpanan</h2></div>
                    @if ($simpanan->isEmpty())
                        <x-empty-state icon="bi-receipt" message="Belum ada transaksi simpanan." />
                    @else
                        @include('simpanan._tabel', ['simpanan' => $simpanan, 'tampilkanAnggota' => false])
                        @if ($simpanan->hasPages())
                            <div class="card-footer">{{ $simpanan->links() }}</div>
                        @endif
                    @endif
                </section>
            </div>
        </div>
    @endif
@endsection
