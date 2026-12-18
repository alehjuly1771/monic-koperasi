<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AutentikasiTest extends TestCase
{
    use RefreshDatabase;

    private function dataRegistrasi(array $override = []): array
    {
        return [
            'nama' => 'Dewi Lestari',
            'nik' => '3201010101010001',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1990-05-01',
            'alamat' => 'Jl. Merdeka No. 1, Bandung',
            'no_hp' => '081234567890',
            'pekerjaan' => 'Guru',
            'email' => 'dewi@contoh.test',
            'password' => 'Rahasia123',
            'password_confirmation' => 'Rahasia123',
            'persetujuan' => '1',
            ...$override,
        ];
    }

    public function test_halaman_login_dan_register_dapat_dibuka(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk');
        $this->get('/register')->assertOk()->assertSee('Daftar sebagai anggota');
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_pengguna_dapat_login_dan_logout(): void
    {
        $user = User::factory()->petugas()->create(['password' => 'Rahasia123']);

        $this->post('/login', ['email' => $user->email, 'password' => 'Rahasia123'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('audit_logs', ['aksi' => 'auth.login', 'user_id' => $user->id]);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_gagal_dengan_kata_sandi_salah(): void
    {
        $user = User::factory()->create(['password' => 'Rahasia123']);

        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_dapat_login(): void
    {
        $user = User::factory()->nonaktif()->create(['password' => 'Rahasia123']);

        $this->post('/login', ['email' => $user->email, 'password' => 'Rahasia123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_sesi_akun_yang_dinonaktifkan_langsung_dikeluarkan(): void
    {
        $user = User::factory()->petugas()->create();
        $this->actingAs($user);
        $user->update(['is_active' => false]);

        $this->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_registrasi_membuat_anggota_pending_dan_tidak_bisa_memilih_role(): void
    {
        $this->post('/register', $this->dataRegistrasi(['role' => 'admin']))
            ->assertRedirect('/dashboard');

        $user = User::where('email', 'dewi@contoh.test')->firstOrFail();
        $this->assertSame(User::ROLE_ANGGOTA, $user->role);
        $this->assertNotSame('Rahasia123', $user->password);
        $this->assertSame(Anggota::STATUS_PENDING, $user->anggota->status);
        $this->assertNull($user->anggota->no_anggota);
        $this->assertAuthenticatedAs($user);
    }

    public function test_registrasi_divalidasi_di_server(): void
    {
        $this->post('/register', $this->dataRegistrasi([
            'nik' => '123',
            'no_hp' => 'abc',
            'tanggal_lahir' => now()->subYears(10)->toDateString(),
            'password_confirmation' => 'berbeda',
            'persetujuan' => null,
        ]))->assertSessionHasErrors(['nik', 'no_hp', 'tanggal_lahir', 'password', 'persetujuan']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_lupa_dan_reset_kata_sandi(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/lupa-password', ['email' => $user->email])->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            $this->get('/reset-password/'.$notification->token.'?email='.urlencode($user->email))->assertOk();

            $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'KataBaru123',
                'password_confirmation' => 'KataBaru123',
            ])->assertRedirect('/login');

            return true;
        });

        $this->post('/login', ['email' => $user->email, 'password' => 'KataBaru123'])->assertRedirect('/dashboard');
    }

    public function test_lupa_password_tidak_membocorkan_email_terdaftar(): void
    {
        $this->post('/lupa-password', ['email' => 'tidak.ada@contoh.test'])
            ->assertSessionHas('status')
            ->assertSessionHasNoErrors();
    }
}
