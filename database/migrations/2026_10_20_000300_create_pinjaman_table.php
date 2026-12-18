<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pinjaman', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pinjaman', 30)->unique();
            $table->foreignId('anggota_id')->constrained('anggota')->restrictOnDelete();
            $table->decimal('jumlah_pinjaman', 15, 2);
            $table->unsignedSmallInteger('tenor_bulan');
            $table->decimal('bunga_persen', 5, 2);
            $table->decimal('total_bunga', 15, 2);
            $table->decimal('total_kewajiban', 15, 2);
            $table->decimal('angsuran_per_bulan', 15, 2);
            $table->decimal('sisa_kewajiban', 15, 2);
            $table->text('tujuan');
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak', 'dicairkan', 'lunas'])->default('diajukan')->index();
            $table->date('tanggal_pengajuan');
            $table->foreignId('diajukan_oleh')->constrained('users')->restrictOnDelete();
            $table->foreignId('diputuskan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diputuskan_pada')->nullable();
            $table->string('catatan_keputusan')->nullable();
            $table->foreignId('dicairkan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_pencairan')->nullable();
            $table->date('tanggal_lunas')->nullable();
            $table->timestamps();

            $table->index(['anggota_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pinjaman');
    }
};
