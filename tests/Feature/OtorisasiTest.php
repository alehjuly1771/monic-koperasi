<?php

namespace Tests\Feature;

use App\Models\Pinjaman;
use App\Models\User;
use App\Services\PinjamanService;
use App\Services\SimpananService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OtorisasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_anggota_tidak_dapat_membuka_halaman_staf(): void
    {
        $anggota = $this->anggotaAktif();

        foreach (['/anggota', '/anggota/create', '/simpanan/create', '/angsuran', '/laporan', '/pengguna', '/audit-log', '/dashboard/grafik', '/anggota/cari?q=ab'] as $url) {
            $this->actingAs($anggota->user)->get($url)->assertForbidden();
        }
    }

    public function test_petugas_tidak_dapat_membuka_halaman_admin(): void
    {
        $petugas = $this->petugas();

        foreach (['/pengguna', '/pengguna/create', '/audit-log'] as $url) {
            $this->actingAs($petugas)->get($url)->assertForbidden();
        }

        $this->actingAs($petugas)->get('/anggota')->assertOk();
        $this->actingAs($petugas)->get('/laporan')->assertOk();
    }

    public function test_anggota_tidak_dapat_melihat_data_anggota_lain_lewat_id(): void
    {
        $petugas = $this->petugas();
        $saya = $this->anggotaAktif();
        $lain = $this->anggotaAktif();

        $simpananLain = app(SimpananService::class)->setor($lain, 'wajib', 50000, today(), null, $petugas);
        $pinjamanLain = app(PinjamanService::class)->ajukan($lain, 1000000, 5, 'Keperluan usaha kecil', $petugas);

        $this->actingAs($saya->user)->get("/simpanan/{$simpananLain->id}")->assertForbidden();
        $this->actingAs($saya->user)->get("/pinjaman/{$pinjamanLain->id}")->assertForbidden();
        $this->actingAs($saya->user)->get("/anggota/{$lain->id}")->assertForbidden();
        $this->actingAs($saya->user)->get("/anggota/{$lain->id}/ringkasan")->assertForbidden();
    }

    public function test_daftar_milik_anggota_hanya_berisi_datanya_sendiri(): void
    {
        $petugas = $this->petugas();
        $saya = $this->anggotaAktif();
        $lain = $this->anggotaAktif();

        app(SimpananService::class)->setor($saya, 'wajib', 50000, today(), null, $petugas);
        $milikLain = app(SimpananService::class)->setor($lain, 'wajib', 50000, today(), null, $petugas);
        $pinjamanLain = app(PinjamanService::class)->ajukan($lain, 1000000, 5, 'Keperluan usaha kecil', $petugas);

        $this->actingAs($saya->user)->get('/simpanan')
            ->assertOk()
            ->assertDontSee($milikLain->kode_transaksi);

        $this->actingAs($saya->user)->get('/pinjaman')
            ->assertOk()
            ->assertDontSee($pinjamanLain->kode_pinjaman);
    }

    public function test_hanya_admin_yang_dapat_memutuskan_pinjaman(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();
        $pinjaman = app(PinjamanService::class)->ajukan($anggota, 1000000, 5, 'Keperluan usaha kecil', $petugas);

        $this->actingAs($petugas)->patch("/pinjaman/{$pinjaman->id}/putuskan", ['keputusan' => 'setujui'])->assertForbidden();
        $this->actingAs($anggota->user)->patch("/pinjaman/{$pinjaman->id}/putuskan", ['keputusan' => 'setujui'])->assertForbidden();

        $this->assertSame(Pinjaman::STATUS_DIAJUKAN, $pinjaman->fresh()->status);
    }

    public function test_anggota_tidak_dapat_mencatat_transaksi_simpanan(): void
    {
        $anggota = $this->anggotaAktif();

        $this->actingAs($anggota->user)->post('/simpanan', [
            'anggota_id' => $anggota->id, 'jenis' => 'sukarela', 'tipe' => 'setor', 'jumlah' => '100000', 'tanggal' => today()->toDateString(),
        ])->assertForbidden();

        $this->assertDatabaseCount('simpanan', 0);
    }

    public function test_admin_dapat_membuat_akun_petugas_tetapi_tidak_menonaktifkan_diri_sendiri(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/pengguna', [
            'name' => 'Petugas Baru',
            'email' => 'petugas.baru@contoh.test',
            'role' => User::ROLE_PETUGAS,
            'password' => 'Rahasia123',
            'password_confirmation' => 'Rahasia123',
        ])->assertRedirect('/pengguna');
        $this->assertDatabaseHas('users', ['email' => 'petugas.baru@contoh.test', 'role' => User::ROLE_PETUGAS]);

        $this->actingAs($admin)->patch("/pengguna/{$admin->id}/status")->assertSessionHasErrors('pengguna');
        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_modul_pengguna_tidak_dapat_mengubah_akun_anggota_menjadi_admin(): void
    {
        $admin = $this->admin();
        $anggota = $this->anggotaAktif();

        $this->actingAs($admin)->put("/pengguna/{$anggota->user_id}", [
            'name' => 'X', 'email' => $anggota->user->email, 'role' => User::ROLE_ADMIN,
        ])->assertNotFound();

        $this->assertSame(User::ROLE_ANGGOTA, $anggota->user->fresh()->role);
    }

    public function test_halaman_pengguna_memisahkan_staf_dan_anggota(): void
    {
        $admin = $this->admin();
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();

        $this->actingAs($admin)->get('/pengguna')
            ->assertOk()
            ->assertSee($petugas->email)
            ->assertDontSee($anggota->user->email);

        $this->actingAs($admin)->get('/pengguna?tab=anggota')
            ->assertOk()
            ->assertSee($anggota->user->email)
            ->assertSee($anggota->no_anggota)
            ->assertDontSee($petugas->email);

        // Filter peran di tab staf hanya menerima admin/petugas.
        $this->actingAs($admin)->get('/pengguna?role=anggota')->assertSessionHasErrors('role');
    }
}
