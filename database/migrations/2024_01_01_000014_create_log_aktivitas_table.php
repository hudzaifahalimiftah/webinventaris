<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->uuid('id_log')->primary();
            $table->uuid('id_pengguna')->nullable();
            $table->string('aksi', 50)->comment('tambah, ubah, hapus, setujui, tolak');
            $table->string('modul', 50)->comment('Nama tabel/modul terkait');
            $table->uuid('id_referensi')->nullable();
            $table->json('detail_perubahan')->nullable()->comment('before/after data');
            $table->string('alamat_ip', 50)->nullable();
            $table->timestamp('dibuat_pada')->useCurrent();

            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
