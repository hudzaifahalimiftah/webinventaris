<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Pengguna;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $query = LogAktivitas::with('pengguna');

        if ($request->filled('modul'))    $query->where('modul', $request->modul);
        if ($request->filled('aksi'))     $query->where('aksi', $request->aksi);
        if ($request->filled('pengguna')) $query->where('id_pengguna', $request->pengguna);
        if ($request->filled('dari'))     $query->whereDate('dibuat_pada', '>=', $request->dari);
        if ($request->filled('sampai'))   $query->whereDate('dibuat_pada', '<=', $request->sampai);

        $logs      = $query->orderByDesc('dibuat_pada')->paginate(30)->withQueryString();
        $pengguna  = Pengguna::aktif()->orderBy('nama_lengkap')->get();
        $moduls    = LogAktivitas::select('modul')->distinct()->pluck('modul');

        return view('admin.log-aktivitas', compact('logs', 'pengguna', 'moduls'));
    }
}
