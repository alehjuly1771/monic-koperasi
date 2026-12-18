<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Services\SimpananService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnggotaTest extends TestCase
{
    use RefreshDatabase;

    private function dataAnggota(array $override = []): array
    {
        return [
            'nama' => 'Agus Salim',
            'nik' => '3201010101010002',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bogor',
            'tanggal_lahir' => '1985-02-02',
            'alamat' => 'Jl. Pajajaran 10, Bogor',
            'no_hp' => '081298765432',
            'pekerjaan' => 'Pedagang',
            ...$override,
        ];
    }

    public function test_petugas_menambah_anggota_dengan_akun_dan_simpanan_pokok(): void
    {
        $petugas = $this->petugas();

        $this->actingAs($petugas)->post('/anggota', $this->dataAnggota([
            'buat_akun' => '1',
            'email' => 'agus@contoh.test',
            'password' => 'Rahasia123',
            'password_confirmation' => 'Rahasia123',
            'catat_simpanan_pokok' => '1',
        ]))->assertRedirect();

        $anggota = Anggota::where('nik', '3201010101010002')->firstOrFail();
        $this->assertSame(Anggota::STATUS_AKTIF, $anggota->status);
        $this->assertSame('AGT'.str_pad((string) $anggota->id, 5, '0', STR_PAD_LEFT), $anggota->no_anggota);
        $this->assertSame('agus@contoh.test', $anggota->user->email);
        $this->assertEquals(config('koperasi.simpanan_pokok'), $anggota->saldoSimpanan('pokok'));
    }

    public function test_tanpa_akun_field_login_diabaikan(): void
    {
        $petugas = $this->petugas();

        $this->actingAs($petugas)->post('/anggota', $this->dataAnggota([
            'buat_akun' => '0', 'email' => 'bukan-email', 'catat_simpanan_pokok' => '0',
        ]))->assertSessionHasNoErrors();

        $this->assertNull(Anggota::firstOrFail()->user_id);
        $this->assertDatabaseCount('simpanan', 0);
    }

    public function test_nik_harus_unik(): void
    {
        $petugas = $this->petugas();
        Anggota::factory()->create(['nik' => '3201010101010002']);

        $this->actingAs($petugas)->post('/anggota', $this->dataAnggota())->assertSessionHasErrors('nik');
    }

    public function test_verifikasi_pendaftar(): void
    {
        $petugas = $this->petugas();
        $pending = Anggota::factory()->denganAkun()->create();

        $this->actingAs($petugas)->patch("/anggota/{$pending->id}/verifikasi", ['keputusan' => 'setujui', 'catat_simpanan_pokok' => '1'])
            ->assertRedirect("/anggota/{$pending->id}");

        $pending->refresh();
        $this->assertSame(Anggota::STATUS_AKTIF, $pending->status);
        $this->assertNotNull($pending->no_anggota);
        $this->assertSame($petugas->id, $pending->diverifikasi_oleh);

        // Verifikasi tidak dapat diulang.
        $this->actingAs($petugas)->patch("/anggota/{$pending->id}/verifikasi", ['keputusan' => 'setujui'])->assertForbidden();
    }

    public function test_menonaktifkan_anggota_juga_menonaktifkan_akun(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();

        $this->actingAs($petugas)->patch("/anggota/{$anggota->id}/status", ['status' => 'nonaktif'])->assertRedirect();

        $this->assertSame(Anggota::STATUS_NONAKTIF, $anggota->fresh()->status);
        $this->assertFalse($anggota->user->fresh()->is_active);
    }

    public function test_anggota_bertransaksi_tidak_dapat_dihapus(): void
    {
        $admin = $this->admin();
        $anggota = $this->anggotaAktif();
        app(SimpananService::class)->setor($anggota, 'wajib', 50000, today(), null, $admin);

        $this->actingAs($admin)->delete("/anggota/{$anggota->id}")->assertSessionHasErrors('anggota');
        $this->assertNotSoftDeleted($anggota);

        $kosong = $this->anggotaAktif();
        $this->actingAs($admin)->delete("/anggota/{$kosong->id}")->assertRedirect('/anggota');
        $this->assertSoftDeleted($kosong);
    }

    public function test_petugas_tidak_dapat_menghapus_anggota(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();

        $this->actingAs($petugas)->delete("/anggota/{$anggota->id}")->assertForbidden();
    }

    public function test_pencarian_anggota_json_menyamarkan_nik(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();

        $this->actingAs($petugas)
            ->getJson('/anggota/cari?q='.urlencode($anggota->no_anggota))
            ->assertOk()
            ->assertJsonPath('data.0.id', $anggota->id)
            ->assertJsonMissing(['nik' => $anggota->nik]);
    }

    public function test_daftar_anggota_urut_no_anggota_menurun_dan_pendaftar_di_atas(): void
    {
        $admin = $this->admin();
        $pendaftar = Anggota::factory()->denganAkun()->create(['nama' => 'Aaron Pendaftar']);
        $pertama = $this->anggotaAktif();
        $kedua = $this->anggotaAktif();

        $this->actingAs($admin)->get('/anggota')
            ->assertOk()
            ->assertSeeInOrder([$pendaftar->nama, $kedua->no_anggota, $pertama->no_anggota]);

        $this->actingAs($admin)->get('/pengguna?tab=anggota')
            ->assertOk()
            ->assertSeeInOrder([$pendaftar->user->email, $kedua->no_anggota, $pertama->no_anggota]);
    }
}
