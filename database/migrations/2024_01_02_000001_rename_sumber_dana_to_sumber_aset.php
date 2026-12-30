<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Drop foreign key lama di tabel aset
        Schema::table('aset', function (Blueprint $table) {
            $table->dropForeign(['id_sumber_dana']);
        });

        // 2. Rename tabel
        Schema::rename('sumber_dana', 'sumber_aset');

        // 3. Rename kolom di tabel sumber_aset
        Schema::table('sumber_aset', function (Blueprint $table) {
            $table->renameColumn('id_sumber_dana', 'id_sumber_aset');
            $table->renameColumn('nama_sumber_dana', 'nama_sumber_aset');
        });

        // 4. Rename kolom FK di tabel aset
        Schema::table('aset', function (Blueprint $table) {
            $table->renameColumn('id_sumber_dana', 'id_sumber_aset');
        });

        // 5. Tambahkan foreign key baru
        Schema::table('aset', function (Blueprint $table) {
            $table->foreign('id_sumber_aset')
                  ->references('id_sumber_aset')
                  ->on('sumber_aset')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('aset', function (Blueprint $table) {
            $table->dropForeign(['id_sumber_aset']);
            $table->renameColumn('id_sumber_aset', 'id_sumber_dana');
        });

        Schema::table('sumber_aset', function (Blueprint $table) {
            $table->renameColumn('id_sumber_aset', 'id_sumber_dana');
            $table->renameColumn('nama_sumber_aset', 'nama_sumber_dana');
        });

        Schema::rename('sumber_aset', 'sumber_dana');

        Schema::table('aset', function (Blueprint $table) {
            $table->foreign('id_sumber_dana')
                  ->references('id_sumber_dana')
                  ->on('sumber_dana')
                  ->onDelete('set null');
        });
    }
};
