<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_surat', function (Blueprint $table) {
            $table->uuid('id_template')->primary();
            $table->uuid('id_entitas');
            $table->enum('jenis_surat', ['peminjaman', 'berita_acara_mutasi', 'berita_acara_penghapusan']);
            $table->string('nama_template', 100);
            $table->text('konten_template')->comment('HTML dengan placeholder untuk kop surat & isi');

            $table->foreign('id_entitas')->references('id_entitas')->on('entitas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_surat');
    }
};
