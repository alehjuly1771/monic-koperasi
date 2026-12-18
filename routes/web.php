<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AngsuranController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SimpananController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

/*
|--------------------------------------------------------------------------
| Tamu (belum masuk)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->middleware('throttle:10,1');

    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])->middleware('throttle:6,1');

    Route::get('lupa-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('lupa-password', [PasswordResetLinkController::class, 'store'])->middleware('throttle:6,1')->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->middleware('throttle:6,1')->name('password.store');
});

/*
|--------------------------------------------------------------------------
| Pengguna terautentikasi
|--------------------------------------------------------------------------
| Otorisasi per aksi dilakukan oleh Policy/Gate di controller dan Form
| Request; middleware role membatasi kelompok route khusus staf/admin.
*/
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

    Route::post('notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::get('notifikasi/{id}', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');

    // Simpanan: anggota melihat buku simpanannya, staf mencatat transaksi.
    Route::resource('simpanan', SimpananController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->parameters(['simpanan' => 'simpanan']);

    // Pinjaman: anggota dapat mengajukan dan memantau pinjamannya sendiri.
    Route::post('pinjaman/simulasi', [PinjamanController::class, 'simulasi'])->name('pinjaman.simulasi');
    Route::resource('pinjaman', PinjamanController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->parameters(['pinjaman' => 'pinjaman']);

    Route::get('angsuran/{angsuran}', [AngsuranController::class, 'show'])->name('angsuran.show');

    /*
    | Staf: admin & petugas
    */
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('dashboard/grafik', [DashboardController::class, 'grafik'])->name('dashboard.grafik');

        Route::get('anggota/cari', [AnggotaController::class, 'cari'])->name('anggota.cari');
        Route::get('anggota/{anggota}/ringkasan', [AnggotaController::class, 'ringkasan'])->name('anggota.ringkasan');
        Route::patch('anggota/{anggota}/verifikasi', [AnggotaController::class, 'verifikasi'])->name('anggota.verifikasi');
        Route::patch('anggota/{anggota}/status', [AnggotaController::class, 'ubahStatus'])->name('anggota.status');
        Route::resource('anggota', AnggotaController::class)->parameters(['anggota' => 'anggota']);

        Route::patch('pinjaman/{pinjaman}/cairkan', [PinjamanController::class, 'cairkan'])->name('pinjaman.cairkan');
        Route::post('pinjaman/{pinjaman}/angsuran', [AngsuranController::class, 'store'])->name('angsuran.store');
        Route::get('angsuran', [AngsuranController::class, 'index'])->name('angsuran.index');

        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    });

    /*
    | Khusus admin
    */
    Route::middleware('role:admin')->group(function () {
        Route::patch('pinjaman/{pinjaman}/putuskan', [PinjamanController::class, 'putuskan'])->name('pinjaman.putuskan');

        Route::patch('pengguna/{pengguna}/status', [PenggunaController::class, 'ubahStatus'])->name('pengguna.status');
        Route::resource('pengguna', PenggunaController::class)
            ->except(['show', 'destroy'])
            ->parameters(['pengguna' => 'pengguna']);

        Route::get('audit-log', [AuditLogController::class, 'index'])->name('audit.index');
        Route::get('audit-log/{auditLog}', [AuditLogController::class, 'show'])->name('audit.show');
    });
});
