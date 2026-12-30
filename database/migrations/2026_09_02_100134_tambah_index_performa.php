<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tambahkan index pada kolom yang sering dipakai untuk WHERE / JOIN / ORDER BY.
 * Foreign key otomatis ter-index di MySQL saat table create, tapi kolom enum
 * (kondisi, status) dan kolom boolean (sudah_dibaca) belum ada index-nya.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── Tabel aset ─────────────────────────────────────────────────────────
        Schema::table('aset', function (Blueprint $table) {
            // Filter paling umum: kondisi, status, departemen pemilik
            $table->index('kondisi',               'idx_aset_kondisi');
            $table->index('status',                'idx_aset_status');
            $table->index('id_departemen_pemilik', 'idx_aset_dept_pemilik');
            // Composite: filter dept + status (paling sering dipakai di index listing)
            $table->index(['id_departemen_pemilik', 'status'],  'idx_aset_dept_status');
            $table->index(['id_departemen_pemilik', 'kondisi'], 'idx_aset_dept_kondisi');
            // Pencarian nama aset (LIKE prefix masih manfaatkan index)
            $table->index('nama_aset', 'idx_aset_nama');
        });

        // ── Tabel notifikasi ───────────────────────────────────────────────────
        Schema::table('notifikasi', function (Blueprint $table) {
            // Query badge: WHERE id_pengguna = ? AND sudah_dibaca = false
            $table->index('sudah_dibaca',                         'idx_notif_dibaca');
            $table->index(['id_pengguna', 'sudah_dibaca'],        'idx_notif_pengguna_dibaca');
            // Ordering by created_at
            $table->index('dibuat_pada',                          'idx_notif_dibuat');
        });

        // ── Tabel peminjaman_aset ──────────────────────────────────────────────
        Schema::table('peminjaman_aset', function (Blueprint $table) {
            $table->index('status',                                    'idx_pinjam_status');
            $table->index('id_departemen_peminjam',                    'idx_pinjam_peminjam');
            $table->index('id_departemen_pemilik',                     'idx_pinjam_pemilik');
            $table->index(['id_departemen_peminjam', 'status'],        'idx_pinjam_peminjam_status');
            $table->index(['id_departemen_pemilik',  'status'],        'idx_pinjam_pemilik_status');
            $table->index('tanggal_rencana_kembali',                   'idx_pinjam_tgl_kembali');
        });

        // ── Tabel pengajuan_perbaikan ──────────────────────────────────────────
        Schema::table('pengajuan_perbaikan', function (Blueprint $table) {
            $table->index('status',                'idx_perbaikan_status');
            $table->index('id_departemen_pengaju', 'idx_perbaikan_dept');
            $table->index(['id_departemen_pengaju', 'status'], 'idx_perbaikan_dept_status');
        });

        // ── Tabel mutasi_aset ──────────────────────────────────────────────────
        Schema::table('mutasi_aset', function (Blueprint $table) {
            $table->index('status',              'idx_mutasi_status');
            $table->index('id_departemen_asal',  'idx_mutasi_asal');
            $table->index('id_departemen_tujuan','idx_mutasi_tujuan');
        });

        // ── Tabel penghapusan_aset ─────────────────────────────────────────────
        Schema::table('penghapusan_aset', function (Blueprint $table) {
            $table->index('status', 'idx_hapus_status');
        });

        // ── Tabel jadwal_maintenance ───────────────────────────────────────────
        Schema::table('jadwal_maintenance', function (Blueprint $table) {
            $table->index('tanggal_berikutnya', 'idx_maintenance_tgl');
            $table->index('status_aktif',       'idx_maintenance_aktif');
            $table->index(['status_aktif', 'tanggal_berikutnya'], 'idx_maintenance_aktif_tgl');
        });

        // ── Tabel riwayat_aset ─────────────────────────────────────────────────
        Schema::table('riwayat_aset', function (Blueprint $table) {
            $table->index(['id_aset', 'dibuat_pada'], 'idx_riwayat_aset_tgl');
        });

        // ── Tabel log_aktivitas ────────────────────────────────────────────────
        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->index('id_pengguna', 'idx_log_pengguna');
            $table->index('dibuat_pada', 'idx_log_tgl');
        });
    }

    public function down(): void
    {
        Schema::table('aset', function (Blueprint $table) {
            $table->dropIndex('idx_aset_kondisi');
            $table->dropIndex('idx_aset_status');
            $table->dropIndex('idx_aset_dept_pemilik');
            $table->dropIndex('idx_aset_dept_status');
            $table->dropIndex('idx_aset_dept_kondisi');
            $table->dropIndex('idx_aset_nama');
        });

        Schema::table('notifikasi', function (Blueprint $table) {
            $table->dropIndex('idx_notif_dibaca');
            $table->dropIndex('idx_notif_pengguna_dibaca');
            $table->dropIndex('idx_notif_dibuat');
        });

        Schema::table('peminjaman_aset', function (Blueprint $table) {
            $table->dropIndex('idx_pinjam_status');
            $table->dropIndex('idx_pinjam_peminjam');
            $table->dropIndex('idx_pinjam_pemilik');
            $table->dropIndex('idx_pinjam_peminjam_status');
            $table->dropIndex('idx_pinjam_pemilik_status');
            $table->dropIndex('idx_pinjam_tgl_kembali');
        });

        Schema::table('pengajuan_perbaikan', function (Blueprint $table) {
            $table->dropIndex('idx_perbaikan_status');
            $table->dropIndex('idx_perbaikan_dept');
            $table->dropIndex('idx_perbaikan_dept_status');
        });

        Schema::table('mutasi_aset', function (Blueprint $table) {
            $table->dropIndex('idx_mutasi_status');
            $table->dropIndex('idx_mutasi_asal');
            $table->dropIndex('idx_mutasi_tujuan');
        });

        Schema::table('penghapusan_aset', function (Blueprint $table) {
            $table->dropIndex('idx_hapus_status');
        });

        Schema::table('jadwal_maintenance', function (Blueprint $table) {
            $table->dropIndex('idx_maintenance_tgl');
            $table->dropIndex('idx_maintenance_aktif');
            $table->dropIndex('idx_maintenance_aktif_tgl');
        });

        Schema::table('riwayat_aset', function (Blueprint $table) {
            $table->dropIndex('idx_riwayat_aset_tgl');
        });

        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->dropIndex('idx_log_pengguna');
            $table->dropIndex('idx_log_tgl');
        });
    }
};
