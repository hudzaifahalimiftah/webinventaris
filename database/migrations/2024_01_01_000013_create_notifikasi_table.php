<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->uuid('id_notifikasi')->primary();
            $table->uuid('id_pengguna');
            $table->string('judul', 150);
            $table->text('pesan');
            $table->string('jenis', 50)->comment('perbaikan, peminjaman, mutasi, maintenance, opname');
            $table->boolean('sudah_dibaca')->default(false);
            $table->string('tautan_terkait', 255)->nullable();
            $table->timestamp('dibuat_pada')->useCurrent();

            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
