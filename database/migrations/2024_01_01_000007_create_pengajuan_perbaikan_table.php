<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_perbaikan', function (Blueprint $table) {
            $table->uuid('id_pengajuan')->primary();
            $table->uuid('id_aset');
            $table->uuid('id_departemen_pengaju');
            $table->text('deskripsi_kerusakan');
            $table->decimal('estimasi_biaya', 15, 2)->nullable();
            $table->enum('status', ['diajukan', 'diverifikasi', 'ditolak', 'dalam_perbaikan', 'selesai'])->default('diajukan');
            $table->timestamp('tanggal_pengajuan')->useCurrent();
            $table->uuid('id_pengaju');
            $table->uuid('id_verifikator')->nullable();
            $table->timestamp('tanggal_verifikasi')->nullable();
            $table->text('catatan_verifikasi')->nullable();
            $table->string('vendor_teknisi', 150)->nullable();
            $table->decimal('biaya_aktual', 15, 2)->nullable();
            $table->timestamp('tanggal_selesai')->nullable();

            $table->foreign('id_aset')->references('id_aset')->on('aset')->onDelete('restrict');
            $table->foreign('id_departemen_pengaju')->references('id_departemen')->on('departemen')->onDelete('restrict');
            $table->foreign('id_pengaju')->references('id_pengguna')->on('pengguna')->onDelete('restrict');
            $table->foreign('id_verifikator')->references('id_pengguna')->on('pengguna')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_perbaikan');
    }
};
