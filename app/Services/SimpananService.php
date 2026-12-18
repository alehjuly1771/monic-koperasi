<?php

namespace App\Services;

use App\Models\Anggota;
use App\Models\Simpanan;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SimpananService
{
    public function __construct(
        private readonly KodeTransaksi $kode,
        private readonly AuditLogger $audit,
    ) {}

    public function setor(Anggota $anggota, string $jenis, float $jumlah, Carbon $tanggal, ?string $keterangan, User $petugas): Simpanan
    {
        return $this->catat($anggota, $jenis, 'setor', $jumlah, $tanggal, $keterangan, $petugas);
    }

    public function tarik(Anggota $anggota, string $jenis, float $jumlah, Carbon $tanggal, ?string $keterangan, User $petugas): Simpanan
    {
        return $this->catat($anggota, $jenis, 'tarik', $jumlah, $tanggal, $keterangan, $petugas);
    }

    private function catat(Anggota $anggota, string $jenis, string $tipe, float $jumlah, Carbon $tanggal, ?string $keterangan, User $petugas): Simpanan
    {
        return DB::transaction(function () use ($anggota, $jenis, $tipe, $jumlah, $tanggal, $keterangan, $petugas) {
            // Kunci baris anggota supaya perhitungan saldo dan pencatatan
            // transaksi tidak berbalapan dengan transaksi lain.
            $anggota = Anggota::lockForUpdate()->findOrFail($anggota->id);

            if (! $anggota->isAktif()) {
                throw ValidationException::withMessages([
                    'anggota_id' => 'Transaksi simpanan hanya untuk anggota berstatus aktif.',
                ]);
            }

            // Saldo dicatat berjalan (saldo_setelah), jadi transaksi tidak boleh
            // diberi tanggal sebelum transaksi terakhir pada jenis yang sama.
            $tanggalTerakhir = $anggota->simpanan()->where('jenis', $jenis)->max('tanggal');

            if ($tanggalTerakhir && $tanggal->lt(Carbon::parse($tanggalTerakhir))) {
                throw ValidationException::withMessages([
                    'tanggal' => 'Tanggal tidak boleh sebelum transaksi '.strtolower(Simpanan::JENIS[$jenis]).' terakhir ('.Carbon::parse($tanggalTerakhir)->translatedFormat('d F Y').').',
                ]);
            }

            $saldo = $anggota->saldoSimpanan($jenis);

            if ($tipe === 'setor' && $jenis === 'pokok' && $saldo > 0) {
                throw ValidationException::withMessages([
                    'jenis' => 'Simpanan pokok anggota ini sudah tercatat.',
                ]);
            }

            if ($tipe === 'tarik') {
                if ($jenis !== 'sukarela') {
                    throw ValidationException::withMessages([
                        'jenis' => 'Simpanan pokok dan wajib tidak dapat ditarik selama keanggotaan aktif.',
                    ]);
                }

                if ($jumlah > $saldo) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Saldo simpanan sukarela tidak mencukupi (saldo: Rp '.number_format($saldo, 0, ',', '.').').',
                    ]);
                }
            }

            $saldoSetelah = round($tipe === 'setor' ? $saldo + $jumlah : $saldo - $jumlah, 2);

            $simpanan = Simpanan::create([
                'kode_transaksi' => $this->kode->buat($tipe === 'setor' ? 'STR' : 'TRK', 'simpanan', 'kode_transaksi'),
                'anggota_id' => $anggota->id,
                'jenis' => $jenis,
                'tipe' => $tipe,
                'jumlah' => $jumlah,
                'saldo_setelah' => $saldoSetelah,
                'tanggal' => $tanggal->toDateString(),
                'keterangan' => $keterangan,
                'petugas_id' => $petugas->id,
            ]);

            $this->audit->catat(
                'simpanan.'.$tipe,
                sprintf('%s %s Rp %s untuk %s', $simpanan->tipeLabel(), $simpanan->jenisLabel(), number_format($jumlah, 0, ',', '.'), $anggota->nama),
                $simpanan,
                null,
                $simpanan->only(['kode_transaksi', 'anggota_id', 'jenis', 'tipe', 'jumlah', 'saldo_setelah', 'tanggal']),
                userId: $petugas->id,
            );

            return $simpanan;
        });
    }
}
