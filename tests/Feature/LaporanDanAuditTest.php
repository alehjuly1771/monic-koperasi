<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Services\SimpananService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanDanAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_seluruh_jenis_laporan_dapat_ditampilkan(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();
        app(SimpananService::class)->setor($anggota, 'wajib', 50000, today(), null, $petugas);

        foreach (['simpanan', 'pinjaman', 'angsuran', 'anggota', 'kas'] as $jenis) {
            $this->actingAs($petugas)->get("/laporan?jenis={$jenis}")->assertOk();
        }

        $this->actingAs($petugas)->get('/laporan?jenis=simpanan')->assertSee($anggota->nama);
    }

    public function test_export_csv(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();
        app(SimpananService::class)->setor($anggota, 'sukarela', 125000, today(), null, $petugas);

        $response = $this->actingAs($petugas)->get('/laporan/export?jenis=simpanan');

        $response->assertOk()->assertDownload();
        $csv = $response->streamedContent();
        $this->assertStringContainsString('Transaksi Simpanan', $csv);
        $this->assertStringContainsString('125000,00', $csv);
        $this->assertDatabaseHas('audit_logs', ['aksi' => 'laporan.export']);
    }

    public function test_filter_laporan_divalidasi(): void
    {
        $this->actingAs($this->petugas())
            ->get('/laporan?jenis=rahasia&dari=2026-02-01&sampai=2026-01-01')
            ->assertSessionHasErrors(['jenis', 'sampai']);
    }

    public function test_admin_melihat_audit_log_tanpa_data_sensitif(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->put('/profil/password', [
            'current_password' => 'password',
            'password' => 'KataBaru123',
            'password_confirmation' => 'KataBaru123',
        ])->assertSessionHasNoErrors();

        $log = AuditLog::where('aksi', 'profil.password')->firstOrFail();
        $this->assertNull($log->data_baru);

        $this->actingAs($admin)->get('/audit-log')->assertOk()->assertSee('Ganti kata sandi');
        $this->actingAs($admin)->get("/audit-log/{$log->id}")->assertOk();
    }

    public function test_audit_mencatat_pelaku_transaksi_walau_tanpa_sesi_login(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();

        // Dipanggil langsung (seperti seeder/queue), bukan lewat request yang login.
        $simpanan = app(SimpananService::class)->setor($anggota, 'wajib', 50000, today(), null, $petugas);

        $this->assertDatabaseHas('audit_logs', ['aksi' => 'simpanan.setor', 'subjek_id' => $simpanan->id, 'user_id' => $petugas->id]);
    }

    public function test_audit_log_menampilkan_label_dan_data_terformat(): void
    {
        $admin = $this->admin();
        $anggota = $this->anggotaAktif();
        $simpanan = app(SimpananService::class)->setor($anggota, 'sukarela', 125000, today(), null, $admin);
        $log = AuditLog::where('aksi', 'simpanan.setor')->firstOrFail();

        $this->actingAs($admin)->get('/audit-log')
            ->assertOk()
            ->assertSee('Setoran simpanan')
            ->assertDontSee('simpanan.setor</code>', false);

        $this->actingAs($admin)->get("/audit-log/{$log->id}")
            ->assertOk()
            ->assertSee('Saldo setelah transaksi')
            ->assertSee('Rp 125.000')
            ->assertSee(route('simpanan.show', $simpanan));

        $this->actingAs($admin)->get('/audit-log?aksi=tidak.ada')->assertSessionHasErrors('aksi');
    }
}
