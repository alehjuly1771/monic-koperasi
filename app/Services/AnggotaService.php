<?php

namespace App\Services;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AnggotaService
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly SimpananService $simpanan,
    ) {}

    /**
     * Registrasi mandiri: akun selalu berperan anggota dan data anggota
     * menunggu verifikasi petugas.
     */
    public function registrasi(array $dataAkun, array $dataAnggota): User
    {
        return DB::transaction(function () use ($dataAkun, $dataAnggota) {
            $user = User::create([
                'name' => $dataAnggota['nama'],
                'email' => $dataAkun['email'],
                'password' => $dataAkun['password'],
                'role' => User::ROLE_ANGGOTA,
                'is_active' => true,
            ]);

            $anggota = new Anggota($dataAnggota);
            $anggota->user_id = $user->id;
            $anggota->status = Anggota::STATUS_PENDING;
            $anggota->save();

            $this->audit->catat('anggota.registrasi', "Registrasi anggota baru {$anggota->nama}", $anggota, null, $anggota->toArray(), $user->id);

            return $user;
        });
    }

    /**
     * Anggota yang didaftarkan langsung oleh petugas dianggap sudah
     * terverifikasi. Akun login bersifat opsional.
     */
    public function tambahOlehStaf(array $dataAnggota, ?array $dataAkun, User $staf, bool $catatSimpananPokok): Anggota
    {
        return DB::transaction(function () use ($dataAnggota, $dataAkun, $staf, $catatSimpananPokok) {
            $anggota = new Anggota($dataAnggota);

            if ($dataAkun !== null) {
                $user = User::create([
                    'name' => $dataAnggota['nama'],
                    'email' => $dataAkun['email'],
                    'password' => $dataAkun['password'],
                    'role' => User::ROLE_ANGGOTA,
                    'is_active' => true,
                ]);
                $anggota->user_id = $user->id;
            }

            $anggota->status = Anggota::STATUS_PENDING;
            $anggota->save();

            $this->aktifkan($anggota, $staf);

            $this->audit->catat('anggota.tambah', "Menambahkan anggota {$anggota->no_anggota} - {$anggota->nama}", $anggota, null, $anggota->toArray(), $staf->id);

            if ($catatSimpananPokok) {
                $this->catatSimpananPokok($anggota, $staf);
            }

            return $anggota;
        });
    }

    public function verifikasi(Anggota $anggota, bool $disetujui, User $staf, bool $catatSimpananPokok): Anggota
    {
        return DB::transaction(function () use ($anggota, $disetujui, $staf, $catatSimpananPokok) {
            $anggota = Anggota::lockForUpdate()->findOrFail($anggota->id);

            if ($anggota->status !== Anggota::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'status' => 'Anggota ini sudah diverifikasi sebelumnya.',
                ]);
            }

            if (! $disetujui) {
                $anggota->status = Anggota::STATUS_DITOLAK;
                $anggota->diverifikasi_oleh = $staf->id;
                $anggota->diverifikasi_pada = now();
                $anggota->save();

                $this->audit->catat('anggota.tolak', "Menolak pendaftaran {$anggota->nama}", $anggota, ['status' => Anggota::STATUS_PENDING], ['status' => $anggota->status], $staf->id);

                return $anggota;
            }

            $this->aktifkan($anggota, $staf);

            $this->audit->catat('anggota.verifikasi', "Memverifikasi anggota {$anggota->no_anggota} - {$anggota->nama}", $anggota, ['status' => Anggota::STATUS_PENDING], ['status' => $anggota->status, 'no_anggota' => $anggota->no_anggota], $staf->id);

            if ($catatSimpananPokok) {
                $this->catatSimpananPokok($anggota, $staf);
            }

            return $anggota;
        });
    }

    public function perbarui(Anggota $anggota, array $data): Anggota
    {
        return DB::transaction(function () use ($anggota, $data) {
            $original = $anggota->getOriginal();
            $anggota->fill($data)->save();

            if ($anggota->user && $anggota->wasChanged('nama')) {
                $anggota->user->update(['name' => $anggota->nama]);
            }

            $this->audit->catatPerubahan('anggota.ubah', "Mengubah data anggota {$anggota->nama}", $anggota, $original);

            return $anggota;
        });
    }

    /**
     * Mengaktifkan kembali atau menonaktifkan anggota terverifikasi.
     * Akun login ikut dinonaktifkan agar anggota keluar tidak dapat masuk.
     */
    public function ubahStatus(Anggota $anggota, string $status): Anggota
    {
        if (! in_array($anggota->status, [Anggota::STATUS_AKTIF, Anggota::STATUS_NONAKTIF], true)) {
            throw ValidationException::withMessages([
                'status' => 'Hanya anggota terverifikasi yang dapat diubah statusnya.',
            ]);
        }

        if ($status === Anggota::STATUS_NONAKTIF && $anggota->pinjamanAktif()) {
            throw ValidationException::withMessages([
                'status' => 'Anggota masih memiliki pinjaman yang belum selesai.',
            ]);
        }

        return DB::transaction(function () use ($anggota, $status) {
            $lama = $anggota->status;
            $anggota->status = $status;
            $anggota->save();

            $anggota->user?->update(['is_active' => $status === Anggota::STATUS_AKTIF]);

            $this->audit->catat('anggota.status', "Mengubah status anggota {$anggota->nama} menjadi {$status}", $anggota, ['status' => $lama], ['status' => $status]);

            return $anggota;
        });
    }

    /**
     * Anggota hanya dapat dihapus bila belum memiliki transaksi apa pun,
     * sehingga riwayat keuangan tidak pernah hilang.
     */
    public function hapus(Anggota $anggota): void
    {
        if ($anggota->simpanan()->exists() || $anggota->pinjaman()->exists()) {
            throw ValidationException::withMessages([
                'anggota' => 'Anggota yang sudah memiliki transaksi tidak dapat dihapus. Nonaktifkan anggota sebagai gantinya.',
            ]);
        }

        DB::transaction(function () use ($anggota) {
            $anggota->user?->update(['is_active' => false]);
            $anggota->delete();

            $this->audit->catat('anggota.hapus', "Menghapus anggota {$anggota->nama}", $anggota, $anggota->toArray());
        });
    }

    private function aktifkan(Anggota $anggota, User $staf): void
    {
        $anggota->status = Anggota::STATUS_AKTIF;
        $anggota->no_anggota = 'AGT'.str_pad((string) $anggota->id, 5, '0', STR_PAD_LEFT);
        $anggota->tanggal_bergabung = today();
        $anggota->diverifikasi_oleh = $staf->id;
        $anggota->diverifikasi_pada = now();
        $anggota->save();
    }

    private function catatSimpananPokok(Anggota $anggota, User $staf): void
    {
        $this->simpanan->setor(
            $anggota,
            'pokok',
            (float) config('koperasi.simpanan_pokok'),
            today(),
            'Simpanan pokok saat bergabung',
            $staf,
        );
    }
}
