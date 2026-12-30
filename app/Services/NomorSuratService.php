<?php

namespace App\Services;

use App\Models\PeminjamanAset;
use App\Models\MutasiAset;
use App\Models\PenghapusanAset;

class NomorSuratService
{
    /**
     * Generate nomor surat peminjaman.
     * Format: PINJAM/{TAHUN}/{BULAN}/{URUTAN}
     */
    public static function peminjaman(): string
    {
        $prefix = 'PINJAM/' . now()->format('Y') . '/' . now()->format('m') . '/';
        $urutan = PeminjamanAset::where('nomor_surat_peminjaman', 'like', $prefix . '%')->count() + 1;
        return $prefix . str_pad($urutan, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate nomor berita acara mutasi.
     * Format: BA-MUTASI/{TAHUN}/{BULAN}/{URUTAN}
     */
    public static function mutasi(): string
    {
        $prefix = 'BA-MUTASI/' . now()->format('Y') . '/' . now()->format('m') . '/';
        $urutan = MutasiAset::where('nomor_berita_acara', 'like', $prefix . '%')->count() + 1;
        return $prefix . str_pad($urutan, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate nomor berita acara penghapusan.
     * Format: BA-HAPUS/{TAHUN}/{BULAN}/{URUTAN}
     */
    public static function penghapusan(): string
    {
        $prefix = 'BA-HAPUS/' . now()->format('Y') . '/' . now()->format('m') . '/';
        $urutan = PenghapusanAset::where('nomor_berita_acara', 'like', $prefix . '%')->count() + 1;
        return $prefix . str_pad($urutan, 4, '0', STR_PAD_LEFT);
    }
}
