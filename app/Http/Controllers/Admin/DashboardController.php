<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aset;
use App\Models\Departemen;
use App\Models\Entitas;
use App\Models\PengajuanPerbaikan;
use App\Models\PeminjamanAset;
use App\Models\MutasiAset;
use App\Models\PenghapusanAset;
use App\Models\Pengguna;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_aset'       => Aset::aktif()->count(),
            'total_entitas'    => Entitas::aktif()->count(),
            'total_departemen' => Departemen::aktif()->count(),
            'total_pengguna'   => Pengguna::aktif()->count(),
        ];

        $pending = [
            'perbaikan'   => PengajuanPerbaikan::where('status', 'diajukan')->count(),
            'peminjaman'  => PeminjamanAset::where('status', 'diajukan')->count(),
            'mutasi'      => MutasiAset::where('status', 'diajukan')->count(),
            'penghapusan' => PenghapusanAset::where('status', 'diajukan')->count(),
        ];

        $asetPerKondisi = Aset::aktif()
            ->selectRaw('kondisi, COUNT(*) as jumlah')
            ->groupBy('kondisi')
            ->pluck('jumlah', 'kondisi');

        $asetPerEntitas = Entitas::withCount(['departemen as jumlah_aset' => function ($q) {
            $q->join('aset', 'aset.id_departemen_pemilik', '=', 'departemen.id_departemen')
              ->where('aset.status', '!=', 'dihapuskan');
        }])->aktif()->get();

        $pengajuanTerbaru = PengajuanPerbaikan::with(['aset', 'pengaju', 'departemenPengaju.entitas'])
            ->whereIn('status', ['diajukan'])
            ->latest('tanggal_pengajuan')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'pending', 'asetPerKondisi', 'asetPerEntitas', 'pengajuanTerbaru'
        ));
    }
}
