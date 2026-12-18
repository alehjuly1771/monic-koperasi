<?php

namespace App\Services;

use App\Models\Anggota;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Menyusun data laporan dalam struktur yang sama untuk tampilan tabel
 * maupun ekspor CSV: daftar kolom, baris, dan ringkasan.
 */
class LaporanService
{
    public const JENIS = [
        'simpanan' => 'Transaksi Simpanan',
        'pinjaman' => 'Pencairan Pinjaman',
        'angsuran' => 'Penerimaan Angsuran',
        'anggota' => 'Rekap Saldo Anggota',
        'kas' => 'Arus Kas',
    ];

    /**
     * @return array{judul: string, kolom: array<string, array{label: string, tipe: string}>, baris: Collection, ringkasan: array<string, float|int>}
     */
    public function susun(string $jenis, Carbon $dari, Carbon $sampai): array
    {
        $laporan = match ($jenis) {
            'simpanan' => $this->simpanan($dari, $sampai),
            'pinjaman' => $this->pinjaman($dari, $sampai),
            'angsuran' => $this->angsuran($dari, $sampai),
            'anggota' => $this->anggota(),
            'kas' => $this->kas($dari, $sampai),
        };

        return ['judul' => self::JENIS[$jenis], ...$laporan];
    }

    private function simpanan(Carbon $dari, Carbon $sampai): array
    {
        $baris = Simpanan::with(['anggota:id,no_anggota,nama', 'petugas:id,name'])
            ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
            ->orderBy('tanggal')->orderBy('id')
            ->get()
            ->map(fn (Simpanan $s) => [
                'tanggal' => $s->tanggal,
                'kode' => $s->kode_transaksi,
                'anggota' => "{$s->anggota->no_anggota} - {$s->anggota->nama}",
                'jenis' => $s->jenisLabel(),
                'tipe' => $s->tipeLabel(),
                'jumlah' => (float) $s->jumlah,
                'petugas' => $s->petugas->name,
            ]);

        $setor = $baris->where('tipe', Simpanan::TIPE['setor'])->sum('jumlah');
        $tarik = $baris->where('tipe', Simpanan::TIPE['tarik'])->sum('jumlah');

        return [
            'kolom' => [
                'tanggal' => ['label' => 'Tanggal', 'tipe' => 'tanggal'],
                'kode' => ['label' => 'Kode', 'tipe' => 'teks'],
                'anggota' => ['label' => 'Anggota', 'tipe' => 'teks'],
                'jenis' => ['label' => 'Jenis', 'tipe' => 'teks'],
                'tipe' => ['label' => 'Transaksi', 'tipe' => 'teks'],
                'jumlah' => ['label' => 'Jumlah', 'tipe' => 'uang'],
                'petugas' => ['label' => 'Petugas', 'tipe' => 'teks'],
            ],
            'baris' => $baris,
            'ringkasan' => [
                'Total setoran' => (float) $setor,
                'Total penarikan' => (float) $tarik,
                'Simpanan bersih' => (float) ($setor - $tarik),
            ],
        ];
    }

    private function pinjaman(Carbon $dari, Carbon $sampai): array
    {
        $baris = Pinjaman::with('anggota:id,no_anggota,nama')
            ->whereNotNull('tanggal_pencairan')
            ->whereBetween('tanggal_pencairan', [$dari->toDateString(), $sampai->toDateString()])
            ->orderBy('tanggal_pencairan')
            ->get()
            ->map(fn (Pinjaman $p) => [
                'tanggal' => $p->tanggal_pencairan,
                'kode' => $p->kode_pinjaman,
                'anggota' => "{$p->anggota->no_anggota} - {$p->anggota->nama}",
                'jumlah' => (float) $p->jumlah_pinjaman,
                'tenor' => $p->tenor_bulan.' bln',
                'bunga' => (float) $p->total_bunga,
                'sisa' => (float) $p->sisa_kewajiban,
                'status' => $p->statusLabel(),
            ]);

        return [
            'kolom' => [
                'tanggal' => ['label' => 'Tgl Cair', 'tipe' => 'tanggal'],
                'kode' => ['label' => 'Kode', 'tipe' => 'teks'],
                'anggota' => ['label' => 'Anggota', 'tipe' => 'teks'],
                'jumlah' => ['label' => 'Pokok', 'tipe' => 'uang'],
                'tenor' => ['label' => 'Tenor', 'tipe' => 'teks'],
                'bunga' => ['label' => 'Total Bunga', 'tipe' => 'uang'],
                'sisa' => ['label' => 'Sisa Kewajiban', 'tipe' => 'uang'],
                'status' => ['label' => 'Status', 'tipe' => 'teks'],
            ],
            'baris' => $baris,
            'ringkasan' => [
                'Jumlah pinjaman' => $baris->count(),
                'Total dana dicairkan' => (float) $baris->sum('jumlah'),
                'Total bunga' => (float) $baris->sum('bunga'),
                'Sisa kewajiban' => (float) $baris->sum('sisa'),
            ],
        ];
    }

    private function angsuran(Carbon $dari, Carbon $sampai): array
    {
        $baris = Angsuran::with(['pinjaman:id,kode_pinjaman,anggota_id', 'pinjaman.anggota:id,no_anggota,nama', 'petugas:id,name'])
            ->where('status', Angsuran::STATUS_LUNAS)
            ->whereBetween('tanggal_bayar', [$dari->toDateString(), $sampai->toDateString()])
            ->orderBy('tanggal_bayar')->orderBy('id')
            ->get()
            ->map(fn (Angsuran $a) => [
                'tanggal' => $a->tanggal_bayar,
                'kode' => $a->kode_transaksi,
                'pinjaman' => $a->pinjaman->kode_pinjaman,
                'anggota' => "{$a->pinjaman->anggota->no_anggota} - {$a->pinjaman->anggota->nama}",
                'ke' => $a->angsuran_ke,
                'pokok' => (float) $a->pokok,
                'bunga' => (float) $a->bunga,
                'denda' => (float) $a->denda,
                'total' => (float) $a->total_bayar,
            ]);

        return [
            'kolom' => [
                'tanggal' => ['label' => 'Tgl Bayar', 'tipe' => 'tanggal'],
                'kode' => ['label' => 'Kode', 'tipe' => 'teks'],
                'pinjaman' => ['label' => 'Pinjaman', 'tipe' => 'teks'],
                'anggota' => ['label' => 'Anggota', 'tipe' => 'teks'],
                'ke' => ['label' => 'Ke', 'tipe' => 'angka'],
                'pokok' => ['label' => 'Pokok', 'tipe' => 'uang'],
                'bunga' => ['label' => 'Bunga', 'tipe' => 'uang'],
                'denda' => ['label' => 'Denda', 'tipe' => 'uang'],
                'total' => ['label' => 'Total', 'tipe' => 'uang'],
            ],
            'baris' => $baris,
            'ringkasan' => [
                'Penerimaan pokok' => (float) $baris->sum('pokok'),
                'Pendapatan bunga' => (float) $baris->sum('bunga'),
                'Pendapatan denda' => (float) $baris->sum('denda'),
                'Total diterima' => (float) $baris->sum('total'),
            ],
        ];
    }

    /**
     * Rekap saldo per anggota pada posisi saat ini (tidak bergantung periode).
     */
    private function anggota(): array
    {
        $saldo = Simpanan::query()
            ->selectRaw("anggota_id, jenis, SUM(CASE WHEN tipe = 'setor' THEN jumlah ELSE -jumlah END) AS saldo")
            ->groupBy('anggota_id', 'jenis')
            ->get()
            ->groupBy('anggota_id');

        $sisaPinjaman = Pinjaman::where('status', Pinjaman::STATUS_DICAIRKAN)
            ->selectRaw('anggota_id, SUM(sisa_kewajiban) AS sisa')
            ->groupBy('anggota_id')
            ->pluck('sisa', 'anggota_id');

        $baris = Anggota::whereIn('status', [Anggota::STATUS_AKTIF, Anggota::STATUS_NONAKTIF])
            ->orderBy('no_anggota')
            ->get()
            ->map(function (Anggota $a) use ($saldo, $sisaPinjaman) {
                $perJenis = ($saldo[$a->id] ?? collect())->pluck('saldo', 'jenis');

                return [
                    'no' => $a->no_anggota,
                    'nama' => $a->nama,
                    'status' => $a->statusLabel(),
                    'pokok' => (float) ($perJenis['pokok'] ?? 0),
                    'wajib' => (float) ($perJenis['wajib'] ?? 0),
                    'sukarela' => (float) ($perJenis['sukarela'] ?? 0),
                    'total' => (float) $perJenis->sum(),
                    'pinjaman' => (float) ($sisaPinjaman[$a->id] ?? 0),
                ];
            });

        return [
            'kolom' => [
                'no' => ['label' => 'No. Anggota', 'tipe' => 'teks'],
                'nama' => ['label' => 'Nama', 'tipe' => 'teks'],
                'status' => ['label' => 'Status', 'tipe' => 'teks'],
                'pokok' => ['label' => 'Pokok', 'tipe' => 'uang'],
                'wajib' => ['label' => 'Wajib', 'tipe' => 'uang'],
                'sukarela' => ['label' => 'Sukarela', 'tipe' => 'uang'],
                'total' => ['label' => 'Total Simpanan', 'tipe' => 'uang'],
                'pinjaman' => ['label' => 'Sisa Pinjaman', 'tipe' => 'uang'],
            ],
            'baris' => $baris,
            'ringkasan' => [
                'Jumlah anggota' => $baris->count(),
                'Total simpanan' => (float) $baris->sum('total'),
                'Total sisa pinjaman' => (float) $baris->sum('pinjaman'),
            ],
        ];
    }

    private function kas(Carbon $dari, Carbon $sampai): array
    {
        $periode = [$dari->toDateString(), $sampai->toDateString()];

        $simpanan = Simpanan::whereBetween('tanggal', $periode)
            ->selectRaw('jenis, tipe, SUM(jumlah) AS total')
            ->groupBy('jenis', 'tipe')
            ->get();

        $nilaiSimpanan = fn (string $jenis, string $tipe) => (float) ($simpanan->first(fn ($r) => $r->jenis === $jenis && $r->tipe === $tipe)?->total ?? 0);

        $angsuran = Angsuran::where('status', Angsuran::STATUS_LUNAS)
            ->whereBetween('tanggal_bayar', $periode)
            ->selectRaw('COALESCE(SUM(pokok), 0) AS pokok, COALESCE(SUM(bunga), 0) AS bunga, COALESCE(SUM(denda), 0) AS denda')
            ->first();

        $pencairan = (float) Pinjaman::whereNotNull('tanggal_pencairan')
            ->whereBetween('tanggal_pencairan', $periode)
            ->sum('jumlah_pinjaman');

        $baris = collect([
            ['uraian' => 'Setoran simpanan pokok', 'masuk' => $nilaiSimpanan('pokok', 'setor'), 'keluar' => 0.0],
            ['uraian' => 'Setoran simpanan wajib', 'masuk' => $nilaiSimpanan('wajib', 'setor'), 'keluar' => 0.0],
            ['uraian' => 'Setoran simpanan sukarela', 'masuk' => $nilaiSimpanan('sukarela', 'setor'), 'keluar' => 0.0],
            ['uraian' => 'Penarikan simpanan sukarela', 'masuk' => 0.0, 'keluar' => $nilaiSimpanan('sukarela', 'tarik')],
            ['uraian' => 'Angsuran pokok pinjaman', 'masuk' => (float) $angsuran->pokok, 'keluar' => 0.0],
            ['uraian' => 'Pendapatan bunga pinjaman', 'masuk' => (float) $angsuran->bunga, 'keluar' => 0.0],
            ['uraian' => 'Pendapatan denda', 'masuk' => (float) $angsuran->denda, 'keluar' => 0.0],
            ['uraian' => 'Pencairan pinjaman', 'masuk' => 0.0, 'keluar' => $pencairan],
        ]);

        $masuk = $baris->sum('masuk');
        $keluar = $baris->sum('keluar');

        return [
            'kolom' => [
                'uraian' => ['label' => 'Uraian', 'tipe' => 'teks'],
                'masuk' => ['label' => 'Kas Masuk', 'tipe' => 'uang'],
                'keluar' => ['label' => 'Kas Keluar', 'tipe' => 'uang'],
            ],
            'baris' => $baris,
            'ringkasan' => [
                'Total kas masuk' => (float) $masuk,
                'Total kas keluar' => (float) $keluar,
                'Arus kas bersih' => (float) ($masuk - $keluar),
            ],
        ];
    }
}
