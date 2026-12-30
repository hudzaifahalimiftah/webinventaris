<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_aset', function (Blueprint $table) {
            $table->uuid('id_kategori')->primary();
            $table->string('nama_kategori', 100);
            $table->uuid('id_entitas')->nullable()->comment('null = kategori umum semua entitas');

            $table->foreign('id_entitas')->references('id_entitas')->on('entitas')->onDelete('cascade');
        });

        Schema::create('sumber_dana', function (Blueprint $table) {
            $table->uuid('id_sumber_dana')->primary();
            $table->string('nama_sumber_dana', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sumber_dana');
        Schema::dropIfExists('kategori_aset');
    }
};
