<?php

namespace Tests;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function admin(): User
    {
        return User::factory()->admin()->create();
    }

    protected function petugas(): User
    {
        return User::factory()->petugas()->create();
    }

    /**
     * Anggota aktif beserta akun login-nya.
     */
    protected function anggotaAktif(): Anggota
    {
        return Anggota::factory()->denganAkun()->aktif()->create()->refresh();
    }
}
