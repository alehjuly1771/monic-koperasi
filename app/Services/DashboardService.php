<?php

namespace App\Services;

use App\Models\Anggota;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use Illuminate\Support\Carbon;

class DashboardService
{
    /**
     * @return array<string, float|int>
     */
    public function statistikStaf(): array
    {
        $saldoSimpanan = (float) Simpanan::selectRaw("COALESCE(SUM(CASE WHEN tipe = 'setor' THEN jumlah ELSE -jumlah END), 0) AS saldo")->value('saldo');

        return [
            'anggota_aktif' => Anggota::aktif()->count(),
            'anggota_pending' => Anggota::where('status', Anggota::STATUS_PENDING)->count(),
            'saldo_simpanan' => $saldoSimpanan,
            'pinjaman_berjalan' => Pinjaman::where('status', Pinjaman::STATUS_DICAIRKAN)->count(),
            'piutang' => (float) Pinjaman::where('status', Pinjaman::STATUS_DICAIRKAN)->sum('sisa_kewajiban'),
            'pengajuan_baru' => Pinjaman::where('status', Pinjaman::STATUS_DIAJUKAN)->count(),
            'menunggu_pencairan' => Pinjaman::where('status', Pinjaman::STATUS_DISETUJUI)->count(),
            'angsuran_terlambat' => Angsuran::belumBayar()
                ->where('jatuh_tempo', '<', today()->toDateString())
                ->whereHas('pinjaman', fn ($q) => $q->where('status', Pinjaman::STATUS_DICAIRKAN))
                ->count(),
        ];
    }

    /**
     * Data grafik 6 bulan terakhir: setoran, penarikan, pencairan, dan
     * penerimaan angsuran per bulan.
     *
     * @return array{label: list<string>, setoran: list<float>, penarikan: list<float>, pencairan: list<float>, angsuran: list<float>}
     */
    public function grafikBulanan(int $jumlahBulan = 6): array
    {
        $awal = today()->startOfMonth()->subMonths($jumlahBulan - 1);
        $bulan = collect(range(0, $jumlahBulan - 1))->map(fn ($i) => $awal->copy()->addMonths($i));

        $simpanan = Simpanan::where('tanggal', '>=', $awal->toDateString())
            ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') AS bulan, tipe, SUM(jumlah) AS total")
            ->groupBy('bulan', 'tipe')
            ->get();

        $pencairan = Pinjaman::where('tanggal_pencairan', '>=', $awal->toDateString())
            ->selectRaw("DATE_FORMAT(tanggal_pencairan, '%Y-%m') AS bulan, SUM(jumlah_pinjaman) AS total")
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $angsuran = Angsuran::where('status', Angsuran::STATUS_LUNAS)
            ->where('tanggal_bayar', '>=', $awal->toDateString())
            ->selectRaw("DATE_FORMAT(tanggal_bayar, '%Y-%m') AS bulan, SUM(total_bayar) AS total")
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $nilaiSimpanan = fn (string $kunci, string $tipe) => (float) ($simpanan->first(fn ($r) => $r->bulan === $kunci && $r->tipe === $tipe)?->total ?? 0);

        return [
            'label' => $bulan->map(fn (Carbon $b) => $b->translatedFormat('M Y'))->all(),
            'setoran' => $bulan->map(fn (Carbon $b) => $nilaiSimpanan($b->format('Y-m'), 'setor'))->all(),
            'penarikan' => $bulan->map(fn (Carbon $b) => $nilaiSimpanan($b->format('Y-m'), 'tarik'))->all(),
            'pencairan' => $bulan->map(fn (Carbon $b) => (float) ($pencairan[$b->format('Y-m')] ?? 0))->all(),
            'angsuran' => $bulan->map(fn (Carbon $b) => (float) ($angsuran[$b->format('Y-m')] ?? 0))->all(),
        ];
    }
}
