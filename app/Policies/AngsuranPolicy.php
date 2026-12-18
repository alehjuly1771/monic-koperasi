<?php

namespace App\Policies;

use App\Models\Angsuran;
use App\Models\User;

class AngsuranPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, Angsuran $angsuran): bool
    {
        return $user->isStaff() || $angsuran->pinjaman->anggota->user_id === $user->id;
    }
}
