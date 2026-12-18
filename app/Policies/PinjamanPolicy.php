<?php

namespace App\Policies;

use App\Models\Anggota;
use App\Models\Pinjaman;
use App\Models\User;

class PinjamanPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Pinjaman $pinjaman): bool
    {
        return $user->isStaff() || $pinjaman->anggota->user_id === $user->id;
    }

    /**
     * Staf dapat menginput pengajuan untuk anggota; anggota hanya dapat
     * mengajukan untuk dirinya sendiri bila keanggotaannya aktif.
     */
    public function create(User $user): bool
    {
        if ($user->isStaff()) {
            return true;
        }

        return $user->isAnggota() && $user->anggota?->status === Anggota::STATUS_AKTIF;
    }

    public function decide(User $user, Pinjaman $pinjaman): bool
    {
        return $user->isAdmin() && $pinjaman->isStatus(Pinjaman::STATUS_DIAJUKAN);
    }

    public function disburse(User $user, Pinjaman $pinjaman): bool
    {
        return $user->isStaff() && $pinjaman->isStatus(Pinjaman::STATUS_DISETUJUI);
    }

    public function payInstallment(User $user, Pinjaman $pinjaman): bool
    {
        return $user->isStaff() && $pinjaman->isStatus(Pinjaman::STATUS_DICAIRKAN);
    }
}
