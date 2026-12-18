<?php

namespace Tests\Unit;

use App\Services\KalkulatorPinjaman;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;

class KalkulatorPinjamanTest extends TestCase
{
    public function test_bunga_flat_dihitung_dari_pokok_awal(): void
    {
        $ringkasan = (new KalkulatorPinjaman)->ringkasan(6000000, 12, 1.5);

        $this->assertSame(1080000.0, $ringkasan['total_bunga']);
        $this->assertSame(7080000.0, $ringkasan['total_kewajiban']);
        $this->assertSame(590000.0, $ringkasan['angsuran_per_bulan']);
    }

    public function test_selisih_pembulatan_dibebankan_ke_angsuran_terakhir(): void
    {
        $jadwal = (new KalkulatorPinjaman)->jadwal(10000000, 12, 1.5);

        $this->assertCount(12, $jadwal);
        $this->assertSame(833333.0, $jadwal[0]['pokok']);
        $this->assertSame(833337.0, $jadwal[11]['pokok']);
        $this->assertEqualsWithDelta(10000000, array_sum(array_column($jadwal, 'pokok')), 0.001);
        $this->assertSame(0.0, $jadwal[11]['sisa']);
    }

    public function test_jatuh_tempo_bulanan_tanpa_overflow_akhir_bulan(): void
    {
        $jadwal = (new KalkulatorPinjaman)->jadwal(3000000, 3, 1, Carbon::parse('2026-01-31'));

        $this->assertSame('2026-02-28', $jadwal[0]['jatuh_tempo']);
        $this->assertSame('2026-03-31', $jadwal[1]['jatuh_tempo']);
        $this->assertSame('2026-04-30', $jadwal[2]['jatuh_tempo']);
    }
}
