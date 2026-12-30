<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah flag setup_lokasi_selesai ke tabel departemen.
     * Dipakai untuk menentukan apakah wizard setup Gedung/Lantai/Ruangan
     * sudah pernah dijalankan (atau dilewati) oleh Admin Departemen.
     * Default false = wizard belum selesai → setelah isi email, diarahkan ke wizard.
     * Jika dilewati atau selesai → true → langsung ke dashboard.
     */
    public function up(): void
    {
        Schema::table('departemen', function (Blueprint $table) {
            $table->boolean('setup_lokasi_selesai')->default(false)->after('status_aktif');
        });
    }

    public function down(): void
    {
        Schema::table('departemen', function (Blueprint $table) {
            $table->dropColumn('setup_lokasi_selesai');
        });
    }
};
