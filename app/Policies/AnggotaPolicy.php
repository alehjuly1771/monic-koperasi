<?php

namespace App\Policies;

use App\Models\Anggota;
use App\Models\User;

class AnggotaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    /**
     * Anggota hanya boleh melihat datanya sendiri.
     */
    public function view(User $user, Anggota $anggota): bool
    {
        return $user->isStaff() || $anggota->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function update(User $user, Anggota $anggota): bool
    {
        return $user->isStaff();
    }

    public function verify(User $user, Anggota $anggota): bool
    {
        return $user->isStaff() && $anggota->status === Anggota::STATUS_PENDING;
    }

    public function changeStatus(User $user, Anggota $anggota): bool
    {
        return $user->isStaff()
            && in_array($anggota->status, [Anggota::STATUS_AKTIF, Anggota::STATUS_NONAKTIF], true);
    }

    public function delete(User $user, Anggota $anggota): bool
    {
        return $user->isAdmin();
    }
}
