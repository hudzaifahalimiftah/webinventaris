<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aset', function (Blueprint $table) {
            $table->uuid('id_aset')->primary();
            $table->string('kode_aset', 50)->unique()->comment('Format: {KODE_ENTITAS}-{KODE_DEPT}-{TAHUN}-{URUTAN}');
            $table->string('nama_aset', 150);
            $table->uuid('id_kategori');
            $table->uuid('id_departemen_pemilik');
            $table->uuid('id_ruangan')->nullable();
            $table->string('merk', 100)->nullable();
            $table->string('nomor_seri', 100)->nullable();
            $table->date('tanggal_perolehan')->nullable();
            $table->decimal('harga_perolehan', 15, 2)->nullable();
            $table->uuid('id_sumber_dana')->nullable();
            $table->integer('masa_manfaat_tahun')->nullable()->comment('Untuk kalkulasi penyusutan');
            $table->decimal('nilai_residu', 15, 2)->nullable();
            $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
            $table->enum('status', ['tersedia', 'dipinjam', 'dalam_perbaikan', 'dihapuskan'])->default('tersedia');
            $table->text('keterangan')->nullable();
            $table->uuid('dibuat_oleh');
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->timestamp('diperbarui_pada')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_kategori')->references('id_kategori')->on('kategori_aset')->onDelete('restrict');
            $table->foreign('id_departemen_pemilik')->references('id_departemen')->on('departemen')->onDelete('restrict');
            $table->foreign('id_ruangan')->references('id_ruangan')->on('ruangan')->onDelete('set null');
            $table->foreign('id_sumber_dana')->references('id_sumber_dana')->on('sumber_dana')->onDelete('set null');
            $table->foreign('dibuat_oleh')->references('id_pengguna')->on('pengguna')->onDelete('restrict');
        });

        Schema::create('foto_aset', function (Blueprint $table) {
            $table->uuid('id_foto')->primary();
            $table->uuid('id_aset');
            $table->string('url_foto', 255);
            $table->enum('jenis_foto', ['awal', 'kerusakan', 'perbaikan_selesai', 'opname']);
            $table->timestamp('dibuat_pada')->useCurrent();

            $table->foreign('id_aset')->references('id_aset')->on('aset')->onDelete('cascade');
        });

        Schema::create('riwayat_aset', function (Blueprint $table) {
            $table->uuid('id_riwayat')->primary();
            $table->uuid('id_aset');
            $table->enum('jenis_aktivitas', ['input', 'edit', 'perbaikan', 'peminjaman', 'mutasi', 'penghapusan', 'opname']);
            $table->text('keterangan')->nullable();
            $table->uuid('id_referensi')->nullable()->comment('FK ke tabel terkait');
            $table->uuid('id_pengguna');
            $table->timestamp('dibuat_pada')->useCurrent();

            $table->foreign('id_aset')->references('id_aset')->on('aset')->onDelete('cascade');
            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_aset');
        Schema::dropIfExists('foto_aset');
        Schema::dropIfExists('aset');
    }
};
