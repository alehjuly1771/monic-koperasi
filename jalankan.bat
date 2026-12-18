@echo off
cd /d "%~dp0"
title KoperasiKu - server berjalan

if not exist vendor\autoload.php (
    echo Project belum di-setup. Jalankan setup.bat terlebih dahulu.
    pause
    exit /b 1
)

echo ============================================================
echo   KOPERASIKU BERJALAN di http://localhost:8000
echo   Pastikan MySQL di Laragon menyala (Start All).
echo   JANGAN tutup jendela ini selama website dipakai.
echo   Untuk mematikan: tekan Ctrl + C atau tutup jendela ini.
echo ============================================================
echo.

start "" http://localhost:8000
php artisan serve --port=8000
pause
