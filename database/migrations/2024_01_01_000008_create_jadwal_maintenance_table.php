<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_maintenance', function (Blueprint $table) {
            $table->uuid('id_jadwal')->primary();
            $table->uuid('id_aset');
            $table->string('jenis_maintenance', 100)->comment('Contoh: Servis AC, Ganti Oli');
            $table->integer('interval_hari')->comment('Contoh: 90 = tiap 3 bulan');
            $table->date('tanggal_terakhir_servis')->nullable();
            $table->date('tanggal_berikutnya');
            $table->boolean('status_aktif')->default(true);

            $table->foreign('id_aset')->references('id_aset')->on('aset')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_maintenance');
    }
};
