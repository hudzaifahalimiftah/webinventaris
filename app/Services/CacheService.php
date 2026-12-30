<?php

namespace App\Services;

use App\Models\KategoriAset;
use App\Models\SumberAset;
use Illuminate\Support\Facades\Cache;

/**
 * Cache data master yang jarang berubah.
 * TTL: 60 menit. Dibersihkan saat data diedit via Admin controller.
 */
class CacheService
{
    /** Durasi cache dalam detik */
    const TTL = 3600; // 60 menit

    /**
     * Daftar kategori aset untuk entitas tertentu (atau semua jika null).
     */
    public static function kategoriAset(?string $idEntitas = null): \Illuminate\Support\Collection
    {
        $key = 'kategori_aset_' . ($idEntitas ?? 'all');

        return Cache::remember($key, self::TTL, function () use ($idEntitas) {
            $query = KategoriAset::orderBy('nama_kategori');
            if ($idEntitas) {
                $query->where(fn($q) => $q->where('id_entitas', $idEntitas)->orWhereNull('id_entitas'));
            }
            return $query->get();
        });
    }

    /**
     * Daftar sumber aset (global, tidak per-entitas).
     */
    public static function sumberAset(): \Illuminate\Support\Collection
    {
        return Cache::remember('sumber_aset_all', self::TTL, function () {
            return SumberAset::orderBy('nama_sumber_aset')->get();
        });
    }

    /**
     * Hapus semua cache data master.
     * Panggil ini setelah admin mengedit kategori / sumber aset.
     */
    public static function hapusKategori(?string $idEntitas = null): void
    {
        if ($idEntitas) {
            Cache::forget('kategori_aset_' . $idEntitas);
        }
        Cache::forget('kategori_aset_all');
    }

    public static function hapusSumberAset(): void
    {
        Cache::forget('sumber_aset_all');
    }
}
