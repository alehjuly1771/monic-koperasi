 @echo off
setlocal
cd /d "%~dp0"
title Setup KoperasiKu

echo ============================================================
echo   SETUP KOPERASIKU
echo   Jalankan file ini SEKALI saat pertama memasang project.
echo   Pastikan Laragon sudah dibuka dan tombol "Start All" ditekan.
echo ============================================================
echo.

echo [1/7] Memeriksa program yang dibutuhkan...

where php >nul 2>nul
if errorlevel 1 (
    echo [X] PHP tidak ditemukan. Buka file ini dari Terminal Laragon, atau install Laragon dulu.
    goto gagal
)
php -r "exit(version_compare(PHP_VERSION, '8.3.0', '>=') ? 0 : 1);"
if errorlevel 1 (
    echo [X] Versi PHP terlalu lama. Dibutuhkan PHP 8.3 atau lebih baru.
    php -r "echo '    Versi sekarang: ' . PHP_VERSION . PHP_EOL;"
    echo     Ganti di Laragon: klik kanan ikon Laragon ^> PHP ^> Version.
    goto gagal
)
php -m | findstr /i /c:"pdo_mysql" >nul
if errorlevel 1 (
    echo [X] Ekstensi PHP pdo_mysql belum aktif. Aktifkan di Laragon: PHP ^> Extensions ^> pdo_mysql.
    goto gagal
)

where composer >nul 2>nul
if errorlevel 1 (
    echo [X] Composer tidak ditemukan. Composer sudah termasuk di Laragon Full.
    goto gagal
)

where node >nul 2>nul
if errorlevel 1 (
    echo [X] Node.js tidak ditemukan. Install versi LTS dari https://nodejs.org
    goto gagal
)
node -e "const [a,b]=process.versions.node.split('.').map(Number);process.exit((a===20&&b>=19)||(a===22&&b>=12)||a>22?0:1)"
if errorlevel 1 (
    echo [X] Versi Node.js terlalu lama. Dibutuhkan 20.19 / 22.12 atau lebih baru.
    for /f %%v in ('node -v') do echo     Versi sekarang: %%v
    echo     Install versi LTS terbaru dari https://nodejs.org lalu jalankan ulang file ini.
    goto gagal
)
echo     OK: PHP, Composer, dan Node.js tersedia.
echo.

echo [2/7] Memasang library PHP (composer install). Butuh internet, bisa beberapa menit...
call composer install --no-interaction
if errorlevel 1 goto gagal
echo.

echo [3/7] Menyiapkan file konfigurasi .env...
if not exist .env (
    copy .env.example .env >nul
    echo     File .env dibuat dari .env.example.
) else (
    echo     File .env sudah ada, dipakai apa adanya.
)
findstr /r /c:"^APP_KEY=base64:" .env >nul
if errorlevel 1 (
    php artisan key:generate --force
    if errorlevel 1 goto gagal
)
echo.

echo [4/7] Memasang library tampilan (npm install). Butuh internet...
call npm install
if errorlevel 1 goto gagal
echo.

echo [5/7] Membangun file CSS dan JavaScript (npm run build)...
call npm run build
if errorlevel 1 goto gagal
echo.

echo [6/7] Membuat database dan tabel...
php artisan migrate --force
if errorlevel 1 (
    echo [X] Gagal terhubung ke database. Pastikan MySQL di Laragon sudah berjalan ^(Start All^),
    echo     lalu cek DB_USERNAME dan DB_PASSWORD di file .env.
    goto gagal
)
echo.

echo [7/7] Data demo (akun admin, petugas, anggota, dan contoh transaksi)
echo     Pilih Y saat PERTAMA KALI setup.
echo     PERINGATAN: memilih Y akan MENGHAPUS semua data lama di database.
set "JAWAB="
set /p "JAWAB=    Isi data demo sekarang? (Y/N): "
if /i "%JAWAB%"=="Y" (
    php artisan migrate:fresh --seed --force
    if errorlevel 1 goto gagal
) else (
    echo     Data demo dilewati.
)
echo.

echo ============================================================
echo   SETUP SELESAI
echo   Untuk membuka website, klik dua kali file jalankan.bat
echo   Akun demo:  admin@koperasiku.test   / Admin12345
echo               petugas@koperasiku.test / Petugas12345
echo               anggota@koperasiku.test / Anggota12345
echo ============================================================
pause
exit /b 0

:gagal
echo.
echo ============================================================
echo   SETUP BERHENTI karena ada masalah (lihat pesan di atas).
echo   Perbaiki masalahnya lalu jalankan setup.bat lagi.
echo   Lihat juga bagian "Masalah yang sering terjadi" di PANDUAN-INSTALASI.md
echo ============================================================
pause
exit /b 1
