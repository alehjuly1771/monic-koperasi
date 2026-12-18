<?php

namespace App\Policies;

use App\Models\Simpanan;
use App\Models\User;

class SimpananPolicy
{
    /**
     * Semua pengguna boleh membuka daftar simpanan; untuk anggota daftar
     * dibatasi pada simpanan miliknya sendiri di controller.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Simpanan $simpanan): bool
    {
        return $user->isStaff() || $simpanan->anggota->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }
}
