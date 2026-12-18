<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Kredensial demo (ubah sebelum dipakai di lingkungan nyata):
     *   admin@koperasiku.test   / Admin12345
     *   petugas@koperasiku.test / Petugas12345
     *   anggota@koperasiku.test / Anggota12345  (anggota aktif dengan pinjaman berjalan)
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Administrator Koperasi',
            'email' => 'admin@koperasiku.test',
            'password' => 'Admin12345',
        ]);

        User::factory()->petugas()->create([
            'name' => 'Siti Rahmawati',
            'email' => 'petugas@koperasiku.test',
            'password' => 'Petugas12345',
        ]);

        $this->call(DemoTransaksiSeeder::class);
    }
}
