<?php

namespace App\Services;

use Illuminate\Support\Carbon;

/**
 * Perhitungan pinjaman dengan metode bunga flat.
 *
 * Bunga per bulan = pokok pinjaman x bunga% (tetap setiap bulan).
 * Angsuran pokok = pokok pinjaman / tenor, dibulatkan ke rupiah; selisih
 * pembulatan dibebankan pada angsuran terakhir agar total pokok tepat.
 */
class KalkulatorPinjaman
{
    /**
     * @return array{jumlah_pinjaman: float, tenor_bulan: int, bunga_persen: float, total_bunga: float, total_kewajiban: float, angsuran_per_bulan: float}
     */
    public function ringkasan(float $jumlah, int $tenor, float $bungaPersen): array
    {
        $jadwal = $this->jadwal($jumlah, $tenor, $bungaPersen);

        $totalBunga = array_sum(array_column($jadwal, 'bunga'));
        $totalKewajiban = array_sum(array_column($jadwal, 'jumlah'));

        return [
            'jumlah_pinjaman' => round($jumlah, 2),
            'tenor_bulan' => $tenor,
            'bunga_persen' => round($bungaPersen, 2),
            'total_bunga' => round($totalBunga, 2),
            'total_kewajiban' => round($totalKewajiban, 2),
            'angsuran_per_bulan' => $jadwal[0]['jumlah'],
        ];
    }

    /**
     * @return list<array{angsuran_ke: int, jatuh_tempo: ?string, pokok: float, bunga: float, jumlah: float, sisa: float}>
     */
    public function jadwal(float $jumlah, int $tenor, float $bungaPersen, ?Carbon $tanggalMulai = null): array
    {
        $pokokPerBulan = floor($jumlah / $tenor);
        $bungaPerBulan = round($jumlah * $bungaPersen / 100);
        $sisa = $jumlah;
        $jadwal = [];

        for ($ke = 1; $ke <= $tenor; $ke++) {
            $pokok = $ke === $tenor ? round($sisa, 2) : $pokokPerBulan;
            $sisa = round($sisa - $pokok, 2);

            $jadwal[] = [
                'angsuran_ke' => $ke,
                'jatuh_tempo' => $tanggalMulai?->copy()->addMonthsNoOverflow($ke)->toDateString(),
                'pokok' => $pokok,
                'bunga' => $bungaPerBulan,
                'jumlah' => round($pokok + $bungaPerBulan, 2),
                'sisa' => $sisa,
            ];
        }

        return $jadwal;
    }
}
