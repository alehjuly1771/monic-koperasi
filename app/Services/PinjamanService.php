<?php

namespace App\Services;

use App\Models\Anggota;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\User;
use App\Notifications\StatusPinjamanDiperbarui;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PinjamanService
{
    public function __construct(
        private readonly KalkulatorPinjaman $kalkulator,
        private readonly KodeTransaksi $kode,
        private readonly AuditLogger $audit,
    ) {}

    public function ajukan(Anggota $anggota, float $jumlah, int $tenor, string $tujuan, User $pengaju): Pinjaman
    {
        return DB::transaction(function () use ($anggota, $jumlah, $tenor, $tujuan, $pengaju) {
            $anggota = Anggota::lockForUpdate()->findOrFail($anggota->id);

            if (! $anggota->isAktif()) {
                throw ValidationException::withMessages([
                    'anggota_id' => 'Pinjaman hanya dapat diajukan oleh anggota berstatus aktif.',
                ]);
            }

            if ($anggota->pinjamanAktif()) {
                throw ValidationException::withMessages([
                    'anggota_id' => 'Anggota masih memiliki pinjaman yang sedang diproses atau berjalan.',
                ]);
            }

            $ringkasan = $this->kalkulator->ringkasan($jumlah, $tenor, (float) config('koperasi.bunga_pinjaman'));

            $pinjaman = Pinjaman::create([
                ...$ringkasan,
                'kode_pinjaman' => $this->kode->buat('PJM', 'pinjaman', 'kode_pinjaman'),
                'anggota_id' => $anggota->id,
                'sisa_kewajiban' => $ringkasan['total_kewajiban'],
                'tujuan' => $tujuan,
                'status' => Pinjaman::STATUS_DIAJUKAN,
                'tanggal_pengajuan' => today(),
                'diajukan_oleh' => $pengaju->id,
            ]);

            $this->audit->catat('pinjaman.ajukan', "Pengajuan pinjaman {$pinjaman->kode_pinjaman} untuk {$anggota->nama}", $pinjaman, null, $ringkasan, $pengaju->id);

            return $pinjaman;
        });
    }

    public function putuskan(Pinjaman $pinjaman, bool $disetujui, ?string $catatan, User $admin): Pinjaman
    {
        $pinjaman = DB::transaction(function () use ($pinjaman, $disetujui, $catatan, $admin) {
            $pinjaman = Pinjaman::lockForUpdate()->findOrFail($pinjaman->id);

            if (! $pinjaman->isStatus(Pinjaman::STATUS_DIAJUKAN)) {
                throw ValidationException::withMessages([
                    'status' => 'Pinjaman ini sudah diputuskan sebelumnya.',
                ]);
            }

            $pinjaman->status = $disetujui ? Pinjaman::STATUS_DISETUJUI : Pinjaman::STATUS_DITOLAK;
            $pinjaman->diputuskan_oleh = $admin->id;
            $pinjaman->diputuskan_pada = now();
            $pinjaman->catatan_keputusan = $catatan;
            $pinjaman->save();

            $this->audit->catat(
                $disetujui ? 'pinjaman.setujui' : 'pinjaman.tolak',
                ($disetujui ? 'Menyetujui' : 'Menolak')." pinjaman {$pinjaman->kode_pinjaman}",
                $pinjaman,
                ['status' => Pinjaman::STATUS_DIAJUKAN],
                ['status' => $pinjaman->status, 'catatan' => $catatan],
                userId: $admin->id,
            );

            return $pinjaman;
        });

        $this->beritahuAnggota($pinjaman);

        return $pinjaman;
    }

    /**
     * Pencairan dana sekaligus membentuk jadwal angsuran bulanan.
     */
    public function cairkan(Pinjaman $pinjaman, Carbon $tanggal, User $petugas): Pinjaman
    {
        $pinjaman = DB::transaction(function () use ($pinjaman, $tanggal, $petugas) {
            $pinjaman = Pinjaman::lockForUpdate()->findOrFail($pinjaman->id);

            if (! $pinjaman->isStatus(Pinjaman::STATUS_DISETUJUI)) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pinjaman yang sudah disetujui yang dapat dicairkan.',
                ]);
            }

            $jadwal = $this->kalkulator->jadwal(
                (float) $pinjaman->jumlah_pinjaman,
                $pinjaman->tenor_bulan,
                (float) $pinjaman->bunga_persen,
                $tanggal,
            );

            foreach ($jadwal as $baris) {
                Angsuran::create([
                    'pinjaman_id' => $pinjaman->id,
                    'angsuran_ke' => $baris['angsuran_ke'],
                    'jatuh_tempo' => $baris['jatuh_tempo'],
                    'pokok' => $baris['pokok'],
                    'bunga' => $baris['bunga'],
                    'jumlah' => $baris['jumlah'],
                ]);
            }

            $pinjaman->status = Pinjaman::STATUS_DICAIRKAN;
            $pinjaman->dicairkan_oleh = $petugas->id;
            $pinjaman->tanggal_pencairan = $tanggal->toDateString();
            $pinjaman->save();

            $this->audit->catat(
                'pinjaman.cairkan',
                "Mencairkan pinjaman {$pinjaman->kode_pinjaman} sebesar Rp ".number_format((float) $pinjaman->jumlah_pinjaman, 0, ',', '.'),
                $pinjaman,
                ['status' => Pinjaman::STATUS_DISETUJUI],
                ['status' => $pinjaman->status, 'tanggal_pencairan' => $pinjaman->tanggal_pencairan->toDateString()],
                userId: $petugas->id,
            );

            return $pinjaman;
        });

        $this->beritahuAnggota($pinjaman);

        return $pinjaman;
    }

    private function beritahuAnggota(Pinjaman $pinjaman): void
    {
        $pinjaman->anggota->user?->notify(new StatusPinjamanDiperbarui($pinjaman));
    }
}
