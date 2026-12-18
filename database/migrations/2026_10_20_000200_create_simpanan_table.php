<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Setiap baris adalah satu transaksi (setoran atau penarikan). Saldo per
     * jenis simpanan dihitung dari riwayat transaksi; saldo_setelah menyimpan
     * posisi saldo jenis tersebut setelah transaksi dicatat.
     */
    public function up(): void
    {
        Schema::create('simpanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 30)->unique();
            $table->foreignId('anggota_id')->constrained('anggota')->restrictOnDelete();
            $table->enum('jenis', ['pokok', 'wajib', 'sukarela']);
            $table->enum('tipe', ['setor', 'tarik']);
            $table->decimal('jumlah', 15, 2);
            $table->decimal('saldo_setelah', 15, 2);
            $table->date('tanggal');
            $table->string('keterangan')->nullable();
            $table->foreignId('petugas_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['anggota_id', 'jenis']);
            $table->index('tanggal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simpanan');
    }
};
