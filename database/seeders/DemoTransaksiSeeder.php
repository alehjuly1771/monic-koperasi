<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Pinjaman;
use App\Models\User;
use App\Services\AnggotaService;
use App\Services\AngsuranService;
use App\Services\PinjamanService;
use App\Services\SimpananService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Membangun riwayat transaksi 6 bulan terakhir melalui service yang sama
 * dengan aplikasi, sehingga saldo, kode transaksi, jadwal angsuran, denda,
 * notifikasi, dan audit log konsisten. Waktu "diputar mundur" dengan
 * Carbon::setTestNow agar tanggal transaksi tersebar realistis.
 */
class DemoTransaksiSeeder extends Seeder
{
    public function __construct(
        private readonly AnggotaService $anggotaService,
        private readonly SimpananService $simpanan,
        private readonly PinjamanService $pinjaman,
        private readonly AngsuranService $angsuran,
    ) {}

    public function run(): void
    {
        fake()->seed(2026);
        mt_srand(2026);

        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $petugas = User::where('role', User::ROLE_PETUGAS)->firstOrFail();
        $hariIni = today();
        $mulai = $hariIni->copy()->subMonths(6)->startOfMonth()->addDays(2);

        // 1. Anggota aktif bergabung di bulan-bulan awal.
        $this->pada($mulai);
        $anggota = collect();

        $utama = $this->anggotaService->tambahOlehStaf(
            [...Anggota::factory()->raw(), 'nama' => 'Budi Santoso', 'jenis_kelamin' => 'L'],
            ['email' => 'anggota@koperasiku.test', 'password' => 'Anggota12345'],
            $petugas,
            true,
        );
        $anggota->push($utama);

        foreach (range(1, 11) as $i) {
            $this->pada($mulai->copy()->addDays($i * 4));
            $anggota->push($this->anggotaService->tambahOlehStaf(
                Anggota::factory()->raw(),
                $i <= 6 ? ['email' => "anggota{$i}@koperasiku.test", 'password' => 'Anggota12345'] : null,
                $petugas,
                true,
            ));
        }

        // 2. Simpanan wajib bulanan dan sukarela acak.
        for ($bulan = 1; $bulan <= 6; $bulan++) {
            foreach ($anggota as $a) {
                $tanggal = $mulai->copy()->addMonths($bulan)->startOfMonth()->addDays(mt_rand(0, 9));
                if ($tanggal->gt($hariIni)) {
                    continue;
                }

                $this->pada($tanggal);
                $this->simpanan->setor($a, 'wajib', config('koperasi.simpanan_wajib'), $tanggal, "Simpanan wajib {$tanggal->translatedFormat('F Y')}", $petugas);

                if (mt_rand(1, 3) === 1) {
                    $this->simpanan->setor($a, 'sukarela', mt_rand(2, 20) * 50000, $tanggal, null, $petugas);
                }
            }
        }

        foreach ($anggota->random(3) as $a) {
            $saldo = $a->saldoSimpanan('sukarela');
            if ($saldo >= 100000) {
                $tanggal = $hariIni->copy()->subDays(mt_rand(1, 5));
                $this->pada($tanggal);
                $this->simpanan->tarik($a, 'sukarela', floor($saldo / 2 / 1000) * 1000, $tanggal, 'Penarikan kebutuhan keluarga', $petugas);
            }
        }

        // 3. Pinjaman dengan berbagai status.
        // Berjalan, dibayar tepat waktu (anggota utama).
        $this->pinjamanBerjalan($utama, 10000000, 12, $mulai->copy()->addMonths(1)->addDays(5), $admin, $petugas, terlambatHari: 0);
        // Berjalan, sempat terlambat sehingga kena denda.
        $this->pinjamanBerjalan($anggota[1], 5000000, 10, $mulai->copy()->addMonths(2), $admin, $petugas, terlambatHari: 6);
        // Berjalan, angsuran terakhir belum dibayar (menunggak).
        $this->pinjamanBerjalan($anggota[2], 7500000, 12, $mulai->copy()->addDays(20), $admin, $petugas, terlambatHari: 0, lewatiTerakhir: true);
        // Lunas dalam tenor pendek.
        $this->pinjamanBerjalan($anggota[3], 3000000, 3, $mulai->copy()->addDays(15), $admin, $petugas, terlambatHari: 0);

        // Disetujui, menunggu pencairan.
        $this->pada($hariIni->copy()->subDays(4));
        $disetujui = $this->pinjaman->ajukan($anggota[4], 4000000, 8, 'Tambahan modal warung sembako', $anggota[4]->user ?? $petugas);
        $this->pada($hariIni->copy()->subDays(3));
        $this->pinjaman->putuskan($disetujui, true, 'Riwayat simpanan baik', $admin);

        // Diajukan, menunggu keputusan admin.
        $this->pada($hariIni->copy()->subDays(1));
        $this->pinjaman->ajukan($anggota[5], 6000000, 12, 'Biaya pendidikan anak masuk kuliah', $anggota[5]->user ?? $petugas);

        // Ditolak.
        $this->pada($hariIni->copy()->subDays(25));
        $ditolak = $this->pinjaman->ajukan($anggota[6], 25000000, 24, 'Renovasi rumah', $petugas);
        $this->pada($hariIni->copy()->subDays(24));
        $this->pinjaman->putuskan($ditolak, false, 'Plafon melebihi kemampuan bayar berdasarkan simpanan', $admin);

        // 4. Pendaftar baru menunggu verifikasi dan anggota nonaktif.
        $this->pada($hariIni->copy()->subDays(2));
        foreach (range(1, 3) as $i) {
            $data = Anggota::factory()->raw();
            $this->anggotaService->registrasi(
                ['email' => "pendaftar{$i}@koperasiku.test", 'password' => 'Anggota12345'],
                $data,
            );
        }

        $this->pada($hariIni->copy()->subDays(10));
        $this->anggotaService->ubahStatus($anggota[11], Anggota::STATUS_NONAKTIF);

        Carbon::setTestNow();
    }

    private function pinjamanBerjalan(
        Anggota $anggota,
        float $jumlah,
        int $tenor,
        Carbon $tanggalAjukan,
        User $admin,
        User $petugas,
        int $terlambatHari,
        bool $lewatiTerakhir = false,
    ): Pinjaman {
        $this->pada($tanggalAjukan);
        $pinjaman = $this->pinjaman->ajukan($anggota, $jumlah, $tenor, 'Modal usaha dan kebutuhan produktif', $petugas);

        $this->pada($tanggalAjukan->copy()->addDay());
        $this->pinjaman->putuskan($pinjaman, true, null, $admin);

        $tanggalCair = $tanggalAjukan->copy()->addDays(2);
        $this->pada($tanggalCair);
        $pinjaman = $this->pinjaman->cairkan($pinjaman, $tanggalCair, $petugas);

        // Bayar angsuran yang jatuh temponya sudah lewat per hari ini (waktu nyata).
        Carbon::setTestNow();
        $hariIni = today();
        $lewat = $pinjaman->angsuran()->get()->filter(fn ($a) => $a->jatuh_tempo->lt($hariIni));

        foreach ($lewat->values() as $i => $a) {
            if ($lewatiTerakhir && $i === $lewat->count() - 1) {
                break;
            }

            $tanggalBayar = $a->jatuh_tempo->copy()->addDays($i === 1 ? $terlambatHari : -mt_rand(0, 3));
            if ($tanggalBayar->gt($hariIni)) {
                $tanggalBayar = $hariIni->copy();
            }

            $this->pada($tanggalBayar);
            $this->angsuran->bayar($pinjaman, $tanggalBayar, null, $petugas);
        }

        return $pinjaman->refresh();
    }

    private function pada(Carbon $waktu): void
    {
        Carbon::setTestNow($waktu->copy()->setTime(mt_rand(8, 15), mt_rand(0, 59)));
    }
}
