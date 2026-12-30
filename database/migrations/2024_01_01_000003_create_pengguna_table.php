<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->uuid('id_pengguna')->primary();
            $table->string('nama_lengkap', 150);
            $table->string('email', 150)->unique();
            $table->string('kata_sandi_hash', 255);
            $table->enum('peran', ['admin_support', 'admin_departemen']);
            $table->uuid('id_departemen')->nullable();
            $table->string('nomor_telepon', 20)->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamp('terakhir_login')->nullable();
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->rememberToken();

            $table->foreign('id_departemen')->references('id_departemen')->on('departemen')->onDelete('set null');
        });

        // Tabel sessions & password_reset_tokens untuk autentikasi Laravel
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('pengguna');
    }
};
