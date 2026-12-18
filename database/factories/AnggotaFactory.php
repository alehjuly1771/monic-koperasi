<?php

namespace Database\Factories;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Anggota>
 */
class AnggotaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenisKelamin = fake()->randomElement(['L', 'P']);

        return [
            'user_id' => null,
            'nik' => fake()->unique()->numerify('32##############'),
            'nama' => fake()->name($jenisKelamin === 'L' ? 'male' : 'female'),
            'jenis_kelamin' => $jenisKelamin,
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->dateTimeBetween('-60 years', '-20 years')->format('Y-m-d'),
            'alamat' => fake()->address(),
            'no_hp' => '08'.fake()->numerify('##########'),
            'pekerjaan' => fake()->randomElement(['Karyawan Swasta', 'Wiraswasta', 'Guru', 'Pedagang', 'PNS', 'Petani', 'Buruh']),
        ];
    }

    /**
     * Anggota aktif yang sudah memiliki nomor anggota.
     */
    public function aktif(): static
    {
        return $this->afterCreating(function (Anggota $anggota) {
            $anggota->forceFill([
                'status' => Anggota::STATUS_AKTIF,
                'no_anggota' => 'AGT'.str_pad((string) $anggota->id, 5, '0', STR_PAD_LEFT),
                'tanggal_bergabung' => today(),
                'diverifikasi_pada' => now(),
            ])->save();
        });
    }

    public function denganAkun(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => User::factory()->state(['name' => $attributes['nama']]),
        ]);
    }
}
