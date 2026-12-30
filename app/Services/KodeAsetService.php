<?php

namespace App\Services;

use App\Models\Aset;
use App\Models\Departemen;

class KodeAsetService
{
    /**
     * Generate kode aset unik.
     * Format: {KODE_ENTITAS}-{KODE_DEPT}-{TAHUN}-{URUTAN 4 digit}
     * Contoh: SAQ-TU-2026-0001
     */
    public static function generate(string $idDepartemen): string
    {
        $departemen = Departemen::with('entitas')->findOrFail($idDepartemen);
        $kodeEntitas = strtoupper($departemen->entitas->kode_entitas);
        $kodeDept    = strtoupper($departemen->kode_departemen);
        $tahun       = now()->format('Y');

        $prefix = "{$kodeEntitas}-{$kodeDept}-{$tahun}-";

        // Cari nomor urut terakhir untuk prefix ini
        $terakhir = Aset::where('kode_aset', 'like', $prefix . '%')
            ->orderByDesc('kode_aset')
            ->value('kode_aset');

        $urutan = 1;
        if ($terakhir) {
            $bagian = explode('-', $terakhir);
            $urutan = ((int) end($bagian)) + 1;
        }

        return $prefix . str_pad($urutan, 4, '0', STR_PAD_LEFT);
    }
}
