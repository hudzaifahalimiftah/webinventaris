<?php

namespace App\Http\Controllers\Departemen;

use App\Http\Controllers\Controller;
use App\Models\Aset;
use App\Models\JadwalMaintenance;
use App\Models\PeminjamanAset;
use App\Models\PengajuanPerbaikan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $idDept = Auth::user()->id_departemen;

        // ── 1 query aggregate untuk semua stat aset ───────────────────────────
        $asetStats = Aset::where('id_departemen_pemilik', $idDept)
            ->where('status', '!=', 'dihapuskan')
            ->selectRaw("
                COUNT(*)                                              AS total_aset,
                SUM(kondisi = 'baik')                                AS aset_baik,
                SUM(kondisi IN ('rusak_ringan','rusak_berat'))        AS aset_rusak,
                SUM(status  = 'dipinjam')                            AS aset_dipinjam
            ")
            ->first();

        $stats = [
            'total_aset'    => (int) ($asetStats->total_aset    ?? 0),
            'aset_baik'     => (int) ($asetStats->aset_baik     ?? 0),
            'aset_rusak'    => (int) ($asetStats->aset_rusak    ?? 0),
            'aset_dipinjam' => (int) ($asetStats->aset_dipinjam ?? 0),
        ];

        // ── 1 query aggregate untuk jumlah pending ───────────────────────────
        $pending = [
            'perbaikan'  => PengajuanPerbaikan::where('id_departemen_pengaju', $idDept)
                                               ->where('status', 'diajukan')
                                               ->count(),
            'peminjaman' => PeminjamanAset::where('id_departemen_pemilik', $idDept)
                                           ->where('status', 'diajukan')
                                           ->count(),
        ];

        // ── Kondisi per-bucket (1 query) ──────────────────────────────────────
        $asetPerKondisi = Aset::where('id_departemen_pemilik', $idDept)
            ->where('status', '!=', 'dihapuskan')
            ->selectRaw('kondisi, COUNT(*) as jumlah')
            ->groupBy('kondisi')
            ->pluck('jumlah', 'kondisi');

        // ── Maintenance jatuh tempo (sudah index di tanggal_berikutnya) ───────
        $maintenanceJatuhTempo = JadwalMaintenance::with('aset')
            ->whereHas('aset', fn($q) => $q->where('id_departemen_pemilik', $idDept))
            ->jatuhTempo()
            ->limit(5)
            ->get();

        // ── Peminjaman terlambat ───────────────────────────────────────────────
        $peminjamanTerlambat = PeminjamanAset::with('aset')
            ->where('id_departemen_pemilik', $idDept)
            ->terlambat()
            ->limit(5)
            ->get();

        return view('departemen.dashboard', compact(
            'stats', 'pending', 'maintenanceJatuhTempo', 'asetPerKondisi', 'peminjamanTerlambat'
        ));
    }
}
