<?php

namespace App\Services;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    /**
     * Catat log aktivitas
     */
    public static function catat(
        string $aksi,
        string $modul,
        string $idReferensi,
        ?array $detail = null
    ): void {
        LogAktivitas::create([
            'id_pengguna'      => Auth::id(),
            'aksi'             => $aksi,
            'modul'            => $modul,
            'id_referensi'     => $idReferensi,
            'detail_perubahan' => $detail ? json_encode($detail) : null,
            'alamat_ip'        => request()->ip(),
        ]);
    }
}
