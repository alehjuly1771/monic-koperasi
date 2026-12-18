# Panduan Instalasi KoperasiKu (untuk pemula)

Panduan ini untuk yang **belum pernah memakai Laravel**. Ikuti urutannya, tidak perlu mengetik perintah apa pun selain klik dua kali file.

## Gambaran singkat

Website ini dibuat dengan **Laravel** (kerangka kerja PHP). Agar bisa berjalan di laptop, dibutuhkan beberapa program pendukung:

| Program | Fungsinya |
|---|---|
| **PHP** | Bahasa pemrograman yang menjalankan website |
| **MySQL** | Database, tempat menyimpan data anggota, simpanan, pinjaman |
| **Composer** | Pengunduh library PHP yang dipakai Laravel |
| **Node.js** | Dipakai sekali untuk menyusun file tampilan (CSS dan JavaScript) |

Keempatnya bisa didapat sekaligus lewat **Laragon**.

## Langkah 1: Install Laragon

1. Unduh **Laragon Full** dari https://laragon.org/download lalu install (klik Next sampai selesai).
2. Buka Laragon, lalu klik tombol **Start All**. Tunggu sampai Apache/Nginx dan MySQL berstatus jalan.

## Langkah 2: Cek versi PHP dan Node.js

Website ini butuh **PHP 8.3 atau lebih baru** dan **Node.js 20.19 / 22.12 atau lebih baru**.

1. Di Laragon klik tombol **Terminal**, lalu ketik perintah berikut satu per satu (tekan Enter):
   ```
   php -v
   node -v
   ```
2. Jika PHP di bawah 8.3: klik kanan ikon Laragon, pilih **PHP > Version**, pilih versi 8.3 atau lebih baru.
   Jika versi itu tidak ada, unduh PHP versi terbaru (*VS17 x64 Thread Safe*, format zip) dari https://windows.php.net/download, ekstrak ke `C:\laragon\bin\php\`, lalu pilih lewat menu tadi.
3. Jika Node.js di bawah 20.19: install versi **LTS** dari https://nodejs.org, lalu tutup dan buka ulang Laragon.

## Langkah 3: Salin project

Salin folder project ke `C:\laragon\www\`, misalnya menjadi `C:\laragon\www\koperasiku`.

Folder `vendor`, `node_modules`, dan file `.env` **tidak perlu** ikut disalin; semuanya dibuat otomatis di langkah berikutnya.

## Langkah 4: Jalankan setup (sekali saja)

1. Pastikan Laragon sudah **Start All**.
2. Buka folder project, **klik dua kali `setup.bat`**.
3. Tunggu. Proses ini butuh internet dan beberapa menit (mengunduh library).
4. Saat ditanya `Isi data demo sekarang? (Y/N)`, ketik **Y** lalu Enter.
5. Selesai jika muncul tulisan **SETUP SELESAI**.

`setup.bat` otomatis memeriksa versi program, memasang library, membuat database `koperasiku`, membuat tabel, dan mengisi data contoh.

## Langkah 5: Buka website

Setiap kali ingin memakai website:

1. Buka Laragon, klik **Start All** (agar MySQL menyala).
2. **Klik dua kali `jalankan.bat`**. Browser akan terbuka ke http://localhost:8000.
3. Jangan tutup jendela hitam `jalankan.bat` selama website dipakai.

### Akun untuk mencoba

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | admin@koperasiku.test | Admin12345 |
| Petugas | petugas@koperasiku.test | Petugas12345 |
| Anggota | anggota@koperasiku.test | Anggota12345 |

## Masalah yang sering terjadi

| Pesan / gejala | Penyebab | Solusi |
|---|---|---|
| `PHP tidak ditemukan` | `setup.bat` dibuka sebelum Laragon terpasang | Install Laragon, buka ulang `setup.bat` |
| `Versi PHP terlalu lama` | Laragon memakai PHP lama | Ganti versi PHP (Langkah 2) |
| `Versi Node.js terlalu lama` | Node.js bawaan Laragon terlalu lama | Install Node.js LTS (Langkah 2) |
| `Gagal terhubung ke database` / `Connection refused` | MySQL belum menyala | Klik **Start All** di Laragon, jalankan ulang `setup.bat` |
| `Access denied for user 'root'` | MySQL memakai kata sandi | Buka file `.env`, isi `DB_PASSWORD=` dengan kata sandi MySQL |
| Composer atau npm gagal mengunduh | Internet terputus | Sambungkan internet, jalankan ulang `setup.bat` |
| Halaman tampil tanpa warna/berantakan | File tampilan belum dibangun | Jalankan ulang `setup.bat` (pilih **N** saat ditanya data demo agar data tidak terhapus) |
| `Failed to listen on 127.0.0.1:8000` | Port 8000 sedang dipakai program lain | Tutup jendela `jalankan.bat` lain yang masih terbuka |
| Lupa kata sandi akun | | Ketik di Terminal Laragon dari folder project: `php artisan migrate:fresh --seed` (semua data kembali ke data demo) |

**Penting:** memilih **Y** pada pertanyaan data demo akan **menghapus semua data** dan menggantinya dengan data contoh. Pilih **N** jika hanya ingin memperbaiki tampilan atau memasang ulang library.

## Peta folder (untuk presentasi / mengubah kode)

| Ingin mengubah... | Lihat di |
|---|---|
| Alamat halaman (URL) | `routes/web.php` |
| Logika tiap halaman | `app/Http/Controllers/` |
| Aturan bisnis (saldo, bunga, denda, angsuran) | `app/Services/` |
| Validasi isian form | `app/Http/Requests/` |
| Hak akses admin / petugas / anggota | `app/Policies/` dan `app/Providers/AppServiceProvider.php` |
| Struktur tabel database | `database/migrations/` |
| Data contoh | `database/seeders/` |
| Tampilan halaman (HTML) | `resources/views/` |
| Warna dan gaya (CSS) | `resources/css/app.css` |
| Interaksi (JavaScript) | `resources/js/` |
| Nominal simpanan, bunga, tenor, denda | file `.env` (bagian `KOPERASI_...`) |

Setelah mengubah file di `resources/css` atau `resources/js`, jalankan `npm run build` di Terminal Laragon agar perubahannya terlihat. Perubahan file PHP dan `resources/views` langsung terlihat setelah halaman di-refresh.
