# KoperasiKu — Sistem Informasi Koperasi Simpan Pinjam

Aplikasi web untuk mengelola anggota, simpanan, pinjaman, pencairan, angsuran, laporan, dan audit log koperasi simpan pinjam.

| Lapisan | Teknologi |
|---|---|
| Backend | PHP 8.3+ (diuji dengan 8.5), Laravel 13 |
| Database | MySQL 8 / MariaDB |
| Frontend | Blade, HTML5, CSS3 (design system Neumorphism), JavaScript vanilla ES6 (modul), Bootstrap 5.3, Bootstrap Icons, Chart.js 4, font Plus Jakarta Sans (self-hosted via `@fontsource-variable`) |
| Build aset | Vite (hanya bundler; tidak ada framework frontend) |

> **Belum pernah memakai Laravel?** Baca [PANDUAN-INSTALASI.md](PANDUAN-INSTALASI.md). Cukup install Laragon, lalu klik dua kali `setup.bat` (sekali) dan `jalankan.bat` (setiap kali memakai).

## Kebutuhan sistem

| Perangkat | Versi minimal | Catatan |
|---|---|---|
| PHP | 8.3 (diuji dengan 8.5) | Ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `tokenizer`, `xml`, `curl`, `zip` |
| Composer | 2.x | Untuk memasang dependency PHP |
| MySQL / MariaDB | MySQL 8.0 atau MariaDB 10.6 | |
| Node.js + npm | Node 20.19 atau 22.12 ke atas | Hanya untuk membangun aset CSS/JS (`npm run build`) |

Di Windows, cara termudah adalah [Laragon](https://laragon.org) (sudah berisi PHP, MySQL, Composer, dan Node.js). Pastikan versi PHP yang aktif di Laragon 8.3 atau lebih baru (menu *PHP > Version*). Cek dengan `php -v`, `composer -V`, `node -v`.

### Memindahkan project ke komputer lain

Folder `vendor/`, `node_modules/`, dan `public/build/` tidak perlu disalin (bisa dibuat ulang), begitu juga file `.env` (berisi kunci aplikasi milik komputer asal). Ikuti langkah instalasi di bawah dari awal.

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Buat database lalu isi kredensial di `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`):

```sql
CREATE DATABASE koperasiku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

Buka http://localhost:8000.

### Akun demo (dari `DatabaseSeeder`)

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | admin@koperasiku.test | Admin12345 |
| Petugas | petugas@koperasiku.test | Petugas12345 |
| Anggota (punya pinjaman berjalan) | anggota@koperasiku.test | Anggota12345 |

Seeder `DemoTransaksiSeeder` membangun riwayat 6 bulan melalui service aplikasi yang sama (bukan insert langsung), sehingga saldo, kode transaksi, jadwal angsuran, denda, notifikasi, dan audit log konsisten. Termasuk: anggota aktif/nonaktif, 3 pendaftar menunggu verifikasi, pinjaman berjalan/terlambat/lunas/disetujui/diajukan/ditolak.

**Ganti atau hapus akun demo sebelum digunakan di lingkungan nyata.**

## Peran dan hak akses

| Fitur | Admin | Petugas | Anggota |
|---|:-:|:-:|:-:|
| Dashboard & grafik | ✔ | ✔ | ringkasan pribadi |
| Kelola & verifikasi anggota | ✔ | ✔ | — |
| Hapus anggota (tanpa transaksi) | ✔ | — | — |
| Catat setoran/penarikan simpanan | ✔ | ✔ | — |
| Lihat simpanan | semua | semua | milik sendiri |
| Ajukan pinjaman | untuk anggota | untuk anggota | untuk diri sendiri (bila aktif) |
| Setujui / tolak pinjaman | ✔ | — | — |
| Cairkan pinjaman, terima angsuran | ✔ | ✔ | — |
| Laporan & ekspor CSV | ✔ | ✔ | — |
| Kelola akun staf, audit log | ✔ | — | — |

Otorisasi berlapis: middleware `role` untuk kelompok route, lalu Policy (`AnggotaPolicy`, `SimpananPolicy`, `PinjamanPolicy`, `AngsuranPolicy`) dan Gate (`kelola-pengguna`, `lihat-laporan`, `lihat-audit`) per aksi. Data milik anggota lain tidak dapat dibuka dengan mengganti ID di URL (403), dan daftar untuk anggota selalu difilter ke datanya sendiri. Registrasi publik selalu menghasilkan peran anggota.

## Aturan bisnis

- **Registrasi** → status *menunggu verifikasi*. Petugas menyetujui (nomor anggota `AGT00001`, opsional langsung mencatat simpanan pokok) atau menolak.
- **Simpanan** pokok (sekali), wajib (bulanan), sukarela. Hanya sukarela yang dapat ditarik, dan tidak boleh melebihi saldo. Transaksi hanya untuk anggota aktif. Setiap transaksi menyimpan `saldo_setelah`.
- **Pinjaman** bunga flat per bulan dari pokok awal; selisih pembulatan dibebankan ke angsuran terakhir. Alur: *diajukan → disetujui/ditolak → dicairkan (jadwal angsuran dibuat) → lunas*. Satu anggota hanya boleh punya satu pinjaman yang belum selesai.
- **Angsuran** dibayar berurutan. Denda = `denda_per_hari`% × nilai angsuran × hari terlambat, dihitung server dari tanggal bayar.
- Semua operasi keuangan berjalan dalam **database transaction** dengan `lockForUpdate` pada baris anggota/pinjaman agar tidak terjadi saldo ganda atau pembayaran ganda. Nominal disimpan sebagai `DECIMAL(15,2)`. Transaksi keuangan tidak dapat dihapus.
- Parameter (simpanan pokok/wajib, bunga, tenor, plafon, denda) diatur lewat `.env` → `config/koperasi.php`.

## Fitur lain

- Autentikasi sesi: login (dibatasi 5 percobaan gagal), logout, registrasi, lupa & reset kata sandi, akun nonaktif langsung dikeluarkan.
- Notifikasi database untuk anggota saat status pinjaman berubah.
- Audit log: login/logout, perubahan data (nilai sebelum & sesudah, tanpa kata sandi), transaksi, ekspor laporan — lengkap dengan IP dan user agent.
- Laporan: transaksi simpanan, pencairan pinjaman, penerimaan angsuran, rekap saldo anggota, arus kas; dapat dicetak dan diekspor CSV (pemisah `;`, UTF-8 BOM untuk Excel lokal Indonesia).
- Fetch API: pencarian anggota, ringkasan saldo anggota, simulasi angsuran (dihitung server), data grafik dashboard.

## Struktur kode

```
app/Http/Controllers      Controller tipis: otorisasi, panggil service, kembalikan view/JSON
app/Http/Requests         Form Request (validasi + normalisasi nominal "1.500.000")
app/Http/Middleware       EnsureUserHasRole, EnsureUserIsActive
app/Policies              Policy per model
app/Services              Logika bisnis: AnggotaService, SimpananService, PinjamanService,
                          AngsuranService, KalkulatorPinjaman, LaporanService, DashboardService,
                          KodeTransaksi, AuditLogger
app/Notifications         StatusPinjamanDiperbarui
resources/views           layouts, components (form, badge, kartu, pemilih anggota), auth, admin,
                          petugas, anggota, simpanan, pinjaman, angsuran, laporan, profil, errors
resources/css/app.css     Design token & komponen Neumorphism di atas Bootstrap 5
resources/js/modules      http (Fetch + CSRF), format, money-input, forms, confirm, reveal,
                          password-toggle, member-picker
resources/js/pages        Skrip per halaman, dimuat sesuai <body data-page="...">
```

## Pengujian

Pengujian memakai database MySQL terpisah `koperasiku_test` (lihat `phpunit.xml`) agar perilaku locking, enum, dan fungsi tanggal sama dengan produksi.

```sql
CREATE DATABASE koperasiku_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
php artisan test
```

Cakupan: autentikasi & reset kata sandi, RBAC dan pencegahan akses lintas anggota, aturan simpanan, alur pinjaman sampai lunas, perhitungan denda, laporan/ekspor, audit log, serta unit test kalkulator pinjaman.

## Catatan produksi

- Set `APP_ENV=production` dan `APP_DEBUG=false` agar stack trace tidak tampil; halaman error kustom ada di `resources/views/errors`.
- `SESSION_ENCRYPT=true` sudah aktif; aktifkan juga `SESSION_SECURE_COOKIE=true` bila memakai HTTPS.
- Atur `MAIL_*` untuk mengirim email reset kata sandi. Dengan `MAIL_MAILER=log` (bawaan), tautan reset ditulis ke `storage/logs/laravel.log`.
- Jalankan `npm run build` dan `php artisan optimize` saat deploy.
