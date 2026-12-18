<?php

namespace App\Services;

use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\User;
use App\Notifications\StatusPinjamanDiperbarui;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AngsuranService
{
    public function __construct(
        private readonly KodeTransaksi $kode,
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Membayar angsuran tertua yang belum lunas. Angsuran dibayar berurutan
     * dan denda keterlambatan dihitung di server berdasarkan tanggal bayar.
     */
    public function bayar(Pinjaman $pinjaman, Carbon $tanggalBayar, ?string $keterangan, User $petugas): Angsuran
    {
        [$angsuran, $pinjaman] = DB::transaction(function () use ($pinjaman, $tanggalBayar, $keterangan, $petugas) {
            $pinjaman = Pinjaman::lockForUpdate()->findOrFail($pinjaman->id);

            if (! $pinjaman->isStatus(Pinjaman::STATUS_DICAIRKAN)) {
                throw ValidationException::withMessages([
                    'pinjaman' => 'Angsuran hanya dapat dibayar untuk pinjaman yang sedang berjalan.',
                ]);
            }

            if ($tanggalBayar->lt($pinjaman->tanggal_pencairan)) {
                throw ValidationException::withMessages([
                    'tanggal_bayar' => 'Tanggal bayar tidak boleh sebelum tanggal pencairan.',
                ]);
            }

            // Angsuran dibayar berurutan, sehingga tanggal bayar juga tidak boleh mundur.
            $pembayaranTerakhir = $pinjaman->angsuran()->where('status', Angsuran::STATUS_LUNAS)->max('tanggal_bayar');

            if ($pembayaranTerakhir && $tanggalBayar->lt(Carbon::parse($pembayaranTerakhir))) {
                throw ValidationException::withMessages([
                    'tanggal_bayar' => 'Tanggal bayar tidak boleh sebelum pembayaran sebelumnya ('.Carbon::parse($pembayaranTerakhir)->translatedFormat('d F Y').').',
                ]);
            }

            $angsuran = $pinjaman->angsuran()->belumBayar()->lockForUpdate()->first();

            if (! $angsuran) {
                throw ValidationException::withMessages([
                    'pinjaman' => 'Seluruh angsuran pinjaman ini sudah lunas.',
                ]);
            }

            $denda = $angsuran->hitungDenda($tanggalBayar);

            $angsuran->status = Angsuran::STATUS_LUNAS;
            $angsuran->kode_transaksi = $this->kode->buat('ANG', 'angsuran', 'kode_transaksi');
            $angsuran->tanggal_bayar = $tanggalBayar->toDateString();
            $angsuran->denda = $denda;
            $angsuran->total_bayar = round((float) $angsuran->jumlah + $denda, 2);
            $angsuran->petugas_id = $petugas->id;
            $angsuran->keterangan = $keterangan;
            $angsuran->save();

            $pinjaman->sisa_kewajiban = max(0, round((float) $pinjaman->sisa_kewajiban - (float) $angsuran->jumlah, 2));

            if (! $pinjaman->angsuran()->belumBayar()->exists()) {
                $pinjaman->status = Pinjaman::STATUS_LUNAS;
                $pinjaman->sisa_kewajiban = 0;
                $pinjaman->tanggal_lunas = $tanggalBayar->toDateString();
            }

            $pinjaman->save();

            $this->audit->catat(
                'angsuran.bayar',
                "Pembayaran angsuran ke-{$angsuran->angsuran_ke} pinjaman {$pinjaman->kode_pinjaman}",
                $angsuran,
                null,
                $angsuran->only(['kode_transaksi', 'angsuran_ke', 'jumlah', 'denda', 'total_bayar', 'tanggal_bayar']),
                userId: $petugas->id,
            );

            return [$angsuran, $pinjaman];
        });

        if ($pinjaman->isStatus(Pinjaman::STATUS_LUNAS)) {
            $pinjaman->anggota->user?->notify(new StatusPinjamanDiperbarui($pinjaman));
        }

        return $angsuran;
    }
}
