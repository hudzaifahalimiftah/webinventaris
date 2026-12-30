<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gedung', function (Blueprint $table) {
            $table->uuid('id_gedung')->primary();
            $table->uuid('id_entitas');
            $table->string('nama_gedung', 100);

            $table->foreign('id_entitas')->references('id_entitas')->on('entitas')->onDelete('cascade');
        });

        Schema::create('lantai', function (Blueprint $table) {
            $table->uuid('id_lantai')->primary();
            $table->uuid('id_gedung');
            $table->string('nama_lantai', 50);
            $table->integer('urutan')->default(1);

            $table->foreign('id_gedung')->references('id_gedung')->on('gedung')->onDelete('cascade');
        });

        Schema::create('ruangan', function (Blueprint $table) {
            $table->uuid('id_ruangan')->primary();
            $table->uuid('id_lantai');
            $table->uuid('id_departemen');
            $table->string('nama_ruangan', 100);

            $table->foreign('id_lantai')->references('id_lantai')->on('lantai')->onDelete('cascade');
            $table->foreign('id_departemen')->references('id_departemen')->on('departemen')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ruangan');
        Schema::dropIfExists('lantai');
        Schema::dropIfExists('gedung');
    }
};
