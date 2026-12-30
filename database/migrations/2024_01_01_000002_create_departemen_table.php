<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departemen', function (Blueprint $table) {
            $table->uuid('id_departemen')->primary();
            $table->uuid('id_entitas');
            $table->string('kode_departemen', 20)->unique();
            $table->string('nama_departemen', 150);
            $table->boolean('status_aktif')->default(true);
            $table->timestamp('dibuat_pada')->useCurrent();

            $table->foreign('id_entitas')->references('id_entitas')->on('entitas')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departemen');
    }
};
