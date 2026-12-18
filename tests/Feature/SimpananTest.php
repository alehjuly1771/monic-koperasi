<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Simpanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimpananTest extends TestCase
{
    use RefreshDatabase;

    private function transaksi(array $data): array
    {
        return [
            'jenis' => 'sukarela',
            'tipe' => 'setor',
            'jumlah' => '100000',
            'tanggal' => today()->toDateString(),
            ...$data,
        ];
    }

    public function test_petugas_mencatat_setoran_dengan_format_ribuan(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();

        $response = $this->actingAs($petugas)->post('/simpanan', $this->transaksi([
            'anggota_id' => $anggota->id,
            'jumlah' => '1.500.000',
        ]));

        $simpanan = Simpanan::firstOrFail();
        $response->assertRedirect("/simpanan/{$simpanan->id}");
        $this->assertSame('1500000.00', $simpanan->jumlah);
        $this->assertSame('1500000.00', $simpanan->saldo_setelah);
        $this->assertSame($petugas->id, $simpanan->petugas_id);
        $this->assertMatchesRegularExpression('/^STR-\d{8}-0001$/', $simpanan->kode_transaksi);
        $this->assertDatabaseHas('audit_logs', ['aksi' => 'simpanan.setor', 'subjek_id' => $simpanan->id]);
    }

    public function test_saldo_setelah_mengikuti_urutan_transaksi(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();

        $this->actingAs($petugas)->post('/simpanan', $this->transaksi(['anggota_id' => $anggota->id, 'jumlah' => '300000']));
        $this->actingAs($petugas)->post('/simpanan', $this->transaksi(['anggota_id' => $anggota->id, 'tipe' => 'tarik', 'jumlah' => '120000']));

        $terakhir = Simpanan::latest('id')->first();
        $this->assertSame('180000.00', $terakhir->saldo_setelah);
        $this->assertSame(180000.0, $anggota->saldoSimpanan('sukarela'));
        $this->assertSame(2, Simpanan::where('kode_transaksi', 'like', '%-0001')->count());
    }

    public function test_penarikan_melebihi_saldo_ditolak(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();
        $this->actingAs($petugas)->post('/simpanan', $this->transaksi(['anggota_id' => $anggota->id, 'jumlah' => '50000']));

        $this->actingAs($petugas)
            ->post('/simpanan', $this->transaksi(['anggota_id' => $anggota->id, 'tipe' => 'tarik', 'jumlah' => '50001']))
            ->assertSessionHasErrors('jumlah');

        $this->assertSame(1, Simpanan::count());
    }

    public function test_simpanan_pokok_dan_wajib_tidak_dapat_ditarik(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();
        $this->actingAs($petugas)->post('/simpanan', $this->transaksi(['anggota_id' => $anggota->id, 'jenis' => 'wajib']));

        $this->actingAs($petugas)
            ->post('/simpanan', $this->transaksi(['anggota_id' => $anggota->id, 'jenis' => 'wajib', 'tipe' => 'tarik', 'jumlah' => '10000']))
            ->assertSessionHasErrors('jenis');
    }

    public function test_simpanan_pokok_hanya_sekali(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();

        $this->actingAs($petugas)->post('/simpanan', $this->transaksi(['anggota_id' => $anggota->id, 'jenis' => 'pokok']))->assertSessionHasNoErrors();
        $this->actingAs($petugas)->post('/simpanan', $this->transaksi(['anggota_id' => $anggota->id, 'jenis' => 'pokok']))->assertSessionHasErrors('jenis');
    }

    public function test_anggota_belum_aktif_tidak_dapat_bertransaksi(): void
    {
        $petugas = $this->petugas();
        $pending = Anggota::factory()->create();

        $this->actingAs($petugas)
            ->post('/simpanan', $this->transaksi(['anggota_id' => $pending->id]))
            ->assertSessionHasErrors('anggota_id');

        $this->assertDatabaseCount('simpanan', 0);
    }

    public function test_validasi_input_transaksi(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();

        $this->actingAs($petugas)->post('/simpanan', [
            'anggota_id' => $anggota->id,
            'jenis' => 'deposito',
            'tipe' => 'hapus',
            'jumlah' => '-5',
            'tanggal' => today()->addDay()->toDateString(),
        ])->assertSessionHasErrors(['jenis', 'tipe', 'jumlah', 'tanggal']);
    }

    public function test_anggota_melihat_buku_simpanannya(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();
        $this->actingAs($petugas)->post('/simpanan', $this->transaksi(['anggota_id' => $anggota->id, 'jumlah' => '250000']));
        $simpanan = Simpanan::firstOrFail();

        $this->actingAs($anggota->user)->get('/simpanan')->assertOk()->assertSee($simpanan->kode_transaksi);
        $this->actingAs($anggota->user)->get("/simpanan/{$simpanan->id}")->assertOk()->assertSee('Rp 250.000');
    }

    public function test_tanggal_tidak_boleh_sebelum_transaksi_terakhir_jenis_yang_sama(): void
    {
        $petugas = $this->petugas();
        $anggota = $this->anggotaAktif();
        $this->actingAs($petugas)->post('/simpanan', $this->transaksi(['anggota_id' => $anggota->id]))->assertSessionHasNoErrors();

        $this->actingAs($petugas)
            ->post('/simpanan', $this->transaksi(['anggota_id' => $anggota->id, 'tanggal' => today()->subDays(3)->toDateString()]))
            ->assertSessionHasErrors('tanggal');

        // Jenis lain tidak terpengaruh.
        $this->actingAs($petugas)
            ->post('/simpanan', $this->transaksi(['anggota_id' => $anggota->id, 'jenis' => 'wajib', 'tanggal' => today()->subDays(3)->toDateString()]))
            ->assertSessionHasNoErrors();
    }
}
