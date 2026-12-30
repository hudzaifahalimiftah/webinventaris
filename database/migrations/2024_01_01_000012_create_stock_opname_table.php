<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi_stock_opname', function (Blueprint $table) {
            $table->uuid('id_sesi')->primary();
            $table->uuid('id_departemen');
            $table->string('nama_sesi', 100)->comment('Contoh: Opname Semester 1 2026');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->enum('status', ['berjalan', 'selesai'])->default('berjalan');
            $table->uuid('id_pembuat');

            $table->foreign('id_departemen')->references('id_departemen')->on('departemen')->onDelete('restrict');
            $table->foreign('id_pembuat')->references('id_pengguna')->on('pengguna')->onDelete('restrict');
        });

        Schema::create('detail_stock_opname', function (Blueprint $table) {
            $table->uuid('id_detail')->primary();
            $table->uuid('id_sesi');
            $table->uuid('id_aset')->nullable()->comment('null jika aset tidak terdaftar');
            $table->enum('status_temuan', ['ditemukan', 'tidak_ditemukan', 'tidak_terdaftar']);
            $table->string('kondisi_ditemukan', 50)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamp('dipindai_pada')->useCurrent();

            $table->foreign('id_sesi')->references('id_sesi')->on('sesi_stock_opname')->onDelete('cascade');
            $table->foreign('id_aset')->references('id_aset')->on('aset')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_stock_opname');
        Schema::dropIfExists('sesi_stock_opname');
    }
};
