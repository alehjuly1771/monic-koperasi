<?php

namespace App\Notifications;

use App\Models\Pinjaman;
use Illuminate\Notifications\Notification;

class StatusPinjamanDiperbarui extends Notification
{
    public function __construct(private readonly Pinjaman $pinjaman) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $kode = $this->pinjaman->kode_pinjaman;

        $pesan = match ($this->pinjaman->status) {
            Pinjaman::STATUS_DISETUJUI => "Pengajuan pinjaman {$kode} disetujui dan menunggu pencairan.",
            Pinjaman::STATUS_DITOLAK => "Pengajuan pinjaman {$kode} ditolak.",
            Pinjaman::STATUS_DICAIRKAN => "Dana pinjaman {$kode} telah dicairkan. Jadwal angsuran sudah tersedia.",
            Pinjaman::STATUS_LUNAS => "Selamat, pinjaman {$kode} telah lunas.",
            default => "Status pinjaman {$kode} diperbarui.",
        };

        return [
            'pinjaman_id' => $this->pinjaman->id,
            'status' => $this->pinjaman->status,
            'pesan' => $pesan,
            'url' => route('pinjaman.show', $this->pinjaman, false),
        ];
    }
}
