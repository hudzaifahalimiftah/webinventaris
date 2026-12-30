<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entitas', function (Blueprint $table) {
            $table->uuid('id_entitas')->primary();
            $table->string('kode_entitas', 20)->unique();
            $table->string('nama_entitas', 150);
            $table->enum('jenis_entitas', ['pendidikan', 'pt', 'toko', 'yayasan']);
            $table->string('induk_direktorat', 150)->nullable();
            $table->text('alamat')->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->timestamp('diperbarui_pada')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entitas');
    }
};
