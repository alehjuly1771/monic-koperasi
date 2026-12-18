<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class KodeTransaksi
{
    /**
     * Buat kode berurutan per hari, misalnya SMP-20261020-0001.
     *
     * Harus dipanggil di dalam database transaction: baris terakhir dengan
     * prefiks yang sama dikunci agar dua transaksi bersamaan tidak
     * menghasilkan nomor yang sama. Kolom kode juga dijaga unique constraint.
     */
    public function buat(string $prefix, string $tabel, string $kolom): string
    {
        $awalan = $prefix.'-'.now()->format('Ymd').'-';

        $terakhir = DB::table($tabel)
            ->where($kolom, 'like', $awalan.'%')
            ->orderByDesc($kolom)
            ->lockForUpdate()
            ->value($kolom);

        $urut = $terakhir ? ((int) substr($terakhir, strlen($awalan))) + 1 : 1;

        return $awalan.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
