<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman_aset', function (Blueprint $table) {
            $table->uuid('id_peminjaman')->primary();
            $table->uuid('id_aset');
            $table->uuid('id_departemen_peminjam');
            $table->uuid('id_departemen_pemilik');
            $table->string('nomor_surat_peminjaman', 50)->unique()->comment('Auto-generate');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_rencana_kembali');
            $table->date('tanggal_kembali_aktual')->nullable();
            $table->string('kondisi_saat_pinjam', 50)->nullable();
            $table->string('kondisi_saat_kembali', 50)->nullagooble();
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak', 'dipinjam', 'dikembalikan'])->default('diajukan');
            $table->uuid('id_pengaju');
            $table->uuid('id_penyetuju')->nullable();
            $table->text('catatan')->nullable();

            $table->foreign('id_aset')->references('id_aset')->on('aset')->onDelete('restrict');
            $table->foreign('id_departemen_peminjam')->references('id_departemen')->on('departemen')->onDelete('restrict');
            $table->foreign('id_departemen_pemilik')->references('id_departemen')->on('departemen')->onDelete('restrict');
            $table->foreign('id_pengaju')->references('id_pengguna')->on('pengguna')->onDelete('restrict');
            $table->foreign('id_penyetuju')->references('id_pengguna')->on('pengguna')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman_aset');
    }
};
