<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penghapusan_aset', function (Blueprint $table) {
            $table->uuid('id_penghapusan')->primary();
            $table->uuid('id_aset');
            $table->text('alasan_penghapusan');
            $table->string('nomor_berita_acara', 50)->unique()->comment('Auto-generate');
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak'])->default('diajukan');
            $table->uuid('id_pengaju');
            $table->uuid('id_penyetuju')->nullable()->comment('Admin Support');
            $table->timestamp('tanggal_pengajuan')->useCurrent();
            $table->timestamp('tanggal_persetujuan')->nullable();

            $table->foreign('id_aset')->references('id_aset')->on('aset')->onDelete('restrict');
            $table->foreign('id_pengaju')->references('id_pengguna')->on('pengguna')->onDelete('restrict');
            $table->foreign('id_penyetuju')->references('id_pengguna')->on('pengguna')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penghapusan_aset');
    }
};
