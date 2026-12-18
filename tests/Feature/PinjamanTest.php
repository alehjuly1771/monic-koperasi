<?php

namespace Tests\Feature;

use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Notifications\StatusPinjamanDiperbarui;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PinjamanTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_simulasi_dihitung_server(): void
    {
        $anggota = $this->anggotaAktif();

        $this->actingAs($anggota->user)
            ->postJson('/pinjaman/simulasi', ['jumlah_pinjaman' => 6000000, 'tenor_bulan' => 12])
            ->assertOk()
            ->assertJsonPath('ringkasan.angsuran_per_bulan', 590000)
            ->assertJsonPath('ringkasan.total_kewajiban', 7080000)
            ->assertJsonCount(12, 'jadwal');

        $this->actingAs($anggota->user)
            ->postJson('/pinjaman/simulasi', ['jumlah_pinjaman' => 999999999, 'tenor_bulan' => 100])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['jumlah_pinjaman', 'tenor_bulan']);
    }

    public function test_alur_lengkap_pengajuan_persetujuan_pencairan_hingga_lunas(): void
    {
        Notification::fake();
        $admin = $this->admin();
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();

        // Anggota mengajukan untuk dirinya; anggota_id dari input diabaikan.
        $this->actingAs($anggota->user)->post('/pinjaman', [
            'jumlah_pinjaman' => '3.000.000',
            'tenor_bulan' => 3,
            'tujuan' => 'Modal usaha jualan kue',
            'anggota_id' => 999,
        ])->assertSessionHasNoErrors();

        $pinjaman = Pinjaman::firstOrFail();
        $this->assertSame($anggota->id, $pinjaman->anggota_id);
        $this->assertSame(Pinjaman::STATUS_DIAJUKAN, $pinjaman->status);
        $this->assertSame('3135000.00', $pinjaman->total_kewajiban);

        $this->actingAs($admin)->patch("/pinjaman/{$pinjaman->id}/putuskan", ['keputusan' => 'setujui'])->assertRedirect();
        $this->assertSame(Pinjaman::STATUS_DISETUJUI, $pinjaman->fresh()->status);
        Notification::assertSentTo($anggota->user, StatusPinjamanDiperbarui::class);

        $this->actingAs($petugas)->patch("/pinjaman/{$pinjaman->id}/cairkan", ['tanggal_pencairan' => today()->toDateString()])->assertRedirect();
        $pinjaman->refresh();
        $this->assertSame(Pinjaman::STATUS_DICAIRKAN, $pinjaman->status);
        $this->assertSame(3, $pinjaman->angsuran()->count());
        $this->assertSame(today()->addMonthNoOverflow()->toDateString(), $pinjaman->angsuran()->first()->jatuh_tempo->toDateString());

        foreach (range(1, 3) as $ke) {
            $this->actingAs($petugas)->post("/pinjaman/{$pinjaman->id}/angsuran", ['tanggal_bayar' => today()->toDateString()])
                ->assertSessionHasNoErrors();
        }

        $pinjaman->refresh();
        $this->assertSame(Pinjaman::STATUS_LUNAS, $pinjaman->status);
        $this->assertSame('0.00', $pinjaman->sisa_kewajiban);
        $this->assertSame(3, Angsuran::where('status', Angsuran::STATUS_LUNAS)->count());

        // Tidak dapat membayar lagi setelah lunas.
        $this->actingAs($petugas)->post("/pinjaman/{$pinjaman->id}/angsuran", ['tanggal_bayar' => today()->toDateString()])->assertForbidden();
    }

    public function test_anggota_dengan_pinjaman_berjalan_tidak_dapat_mengajukan_lagi(): void
    {
        $anggota = $this->anggotaAktif();
        $data = ['jumlah_pinjaman' => '1000000', 'tenor_bulan' => 5, 'tujuan' => 'Keperluan sekolah anak'];

        $this->actingAs($anggota->user)->post('/pinjaman', $data)->assertSessionHasNoErrors();
        $this->actingAs($anggota->user)->post('/pinjaman', $data)->assertSessionHasErrors('anggota_id');

        $this->assertSame(1, Pinjaman::count());
    }

    public function test_penolakan_wajib_disertai_alasan(): void
    {
        $admin = $this->admin();
        $anggota = $this->anggotaAktif();
        $this->actingAs($anggota->user)->post('/pinjaman', ['jumlah_pinjaman' => '1000000', 'tenor_bulan' => 5, 'tujuan' => 'Keperluan sekolah anak']);
        $pinjaman = Pinjaman::firstOrFail();

        $this->actingAs($admin)->patch("/pinjaman/{$pinjaman->id}/putuskan", ['keputusan' => 'tolak'])->assertSessionHasErrors('catatan');

        $this->actingAs($admin)->patch("/pinjaman/{$pinjaman->id}/putuskan", ['keputusan' => 'tolak', 'catatan' => 'Dokumen kurang'])->assertRedirect();
        $this->assertSame(Pinjaman::STATUS_DITOLAK, $pinjaman->fresh()->status);

        // Status final: tidak bisa dicairkan.
        $this->actingAs($admin)->patch("/pinjaman/{$pinjaman->id}/cairkan", ['tanggal_pencairan' => today()->toDateString()])->assertForbidden();
    }

    public function test_pinjaman_yang_belum_disetujui_tidak_dapat_dicairkan(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();
        $this->actingAs($anggota->user)->post('/pinjaman', ['jumlah_pinjaman' => '1000000', 'tenor_bulan' => 5, 'tujuan' => 'Keperluan sekolah anak']);
        $pinjaman = Pinjaman::firstOrFail();

        $this->actingAs($petugas)->patch("/pinjaman/{$pinjaman->id}/cairkan", ['tanggal_pencairan' => today()->toDateString()])->assertForbidden();
        $this->assertDatabaseCount('angsuran', 0);
    }

    public function test_denda_keterlambatan_dihitung_dari_tanggal_bayar(): void
    {
        $admin = $this->admin();
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();

        Carbon::setTestNow('2026-01-10 09:00');
        $this->actingAs($petugas)->post('/pinjaman', [
            'anggota_id' => $anggota->id, 'jumlah_pinjaman' => '5000000', 'tenor_bulan' => 10, 'tujuan' => 'Modal usaha bengkel',
        ]);
        $pinjaman = Pinjaman::firstOrFail();
        $this->actingAs($admin)->patch("/pinjaman/{$pinjaman->id}/putuskan", ['keputusan' => 'setujui']);
        $this->actingAs($petugas)->patch("/pinjaman/{$pinjaman->id}/cairkan", ['tanggal_pencairan' => '2026-01-10']);

        // Jatuh tempo 10 Feb, dibayar 16 Feb: 6 hari x 0,1% x 575.000 = 3.450
        Carbon::setTestNow('2026-02-16 10:00');
        $this->actingAs($petugas)->post("/pinjaman/{$pinjaman->id}/angsuran", ['tanggal_bayar' => '2026-02-16'])->assertSessionHasNoErrors();

        $angsuran = Angsuran::where('angsuran_ke', 1)->firstOrFail();
        $this->assertSame('575000.00', $angsuran->jumlah);
        $this->assertSame('3450.00', $angsuran->denda);
        $this->assertSame('578450.00', $angsuran->total_bayar);
        $this->assertSame('5175000.00', $pinjaman->fresh()->sisa_kewajiban);
    }

    public function test_tanggal_bayar_di_masa_depan_ditolak(): void
    {
        $admin = $this->admin();
        $anggota = $this->anggotaAktif();
        $this->actingAs($admin)->post('/pinjaman', ['anggota_id' => $anggota->id, 'jumlah_pinjaman' => '1000000', 'tenor_bulan' => 2, 'tujuan' => 'Keperluan sekolah anak']);
        $pinjaman = Pinjaman::firstOrFail();
        $this->actingAs($admin)->patch("/pinjaman/{$pinjaman->id}/putuskan", ['keputusan' => 'setujui']);
        $this->actingAs($admin)->patch("/pinjaman/{$pinjaman->id}/cairkan", ['tanggal_pencairan' => today()->toDateString()]);

        $this->actingAs($admin)->post("/pinjaman/{$pinjaman->id}/angsuran", ['tanggal_bayar' => today()->addDay()->toDateString()])
            ->assertSessionHasErrors('tanggal_bayar');
    }

    public function test_anggota_melihat_detail_dan_notifikasi_pinjamannya(): void
    {
        $admin = $this->admin();
        $anggota = $this->anggotaAktif();
        $this->actingAs($anggota->user)->post('/pinjaman', ['jumlah_pinjaman' => '1000000', 'tenor_bulan' => 5, 'tujuan' => 'Keperluan sekolah anak']);
        $pinjaman = Pinjaman::firstOrFail();
        $this->actingAs($admin)->patch("/pinjaman/{$pinjaman->id}/putuskan", ['keputusan' => 'setujui']);

        $notifikasi = $anggota->user->notifications()->firstOrFail();
        $this->actingAs($anggota->user)->get('/dashboard')->assertSee('disetujui');
        $this->actingAs($anggota->user)->get("/notifikasi/{$notifikasi->id}")->assertRedirect("/pinjaman/{$pinjaman->id}");
        $this->assertNotNull($notifikasi->fresh()->read_at);

        $this->actingAs($anggota->user)->get("/pinjaman/{$pinjaman->id}")->assertOk()->assertSee($pinjaman->kode_pinjaman);
    }

    public function test_tanggal_cair_dan_bayar_tidak_boleh_mundur(): void
    {
        $admin = $this->admin();
        $anggota = $this->anggotaAktif();

        Carbon::setTestNow('2026-03-01 09:00');
        $this->actingAs($admin)->post('/pinjaman', ['anggota_id' => $anggota->id, 'jumlah_pinjaman' => '1000000', 'tenor_bulan' => 3, 'tujuan' => 'Keperluan sekolah anak']);
        $pinjaman = Pinjaman::firstOrFail();

        Carbon::setTestNow('2026-03-05 09:00');
        $this->actingAs($admin)->patch("/pinjaman/{$pinjaman->id}/putuskan", ['keputusan' => 'setujui']);

        // Cair sebelum tanggal persetujuan ditolak.
        $this->actingAs($admin)->patch("/pinjaman/{$pinjaman->id}/cairkan", ['tanggal_pencairan' => '2026-03-02'])->assertSessionHasErrors('tanggal_pencairan');
        $this->actingAs($admin)->patch("/pinjaman/{$pinjaman->id}/cairkan", ['tanggal_pencairan' => '2026-03-05'])->assertSessionHasNoErrors();

        Carbon::setTestNow('2026-04-20 09:00');
        $this->actingAs($admin)->post("/pinjaman/{$pinjaman->id}/angsuran", ['tanggal_bayar' => '2026-04-15'])->assertSessionHasNoErrors();
        $this->actingAs($admin)->post("/pinjaman/{$pinjaman->id}/angsuran", ['tanggal_bayar' => '2026-04-10'])->assertSessionHasErrors('tanggal_bayar');

        $this->assertSame(1, $pinjaman->angsuran()->where('status', 'lunas')->count());
    }
}
