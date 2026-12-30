<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aset;
use App\Models\Departemen;
use App\Models\Entitas;
use App\Models\KategoriAset;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Aset::with(['kategori', 'departemenPemilik.entitas', 'ruangan', 'sumberAset']);

        if ($request->filled('entitas')) {
            $query->whereHas('departemenPemilik', fn($q) => $q->where('id_entitas', $request->entitas));
        }
        if ($request->filled('departemen')) $query->where('id_departemen_pemilik', $request->departemen);
        if ($request->filled('kondisi'))    $query->where('kondisi', $request->kondisi);
        if ($request->filled('status'))     $query->where('status', $request->status);
        if ($request->filled('kategori'))   $query->where('id_kategori', $request->kategori);

        $aset       = $query->orderBy('nama_aset')->get();
        $entitas    = Entitas::aktif()->get();
        $departemen = Departemen::with('entitas')->aktif()->get();
        $kategori   = KategoriAset::whereNull('id_entitas')->orderBy('nama_kategori')->get();

        $totalNilai      = $aset->sum('harga_perolehan');
        $totalNilaiBuku  = $aset->sum(fn($a) => $a->nilai_buku ?? 0);

        return view('admin.laporan.index', compact(
            'aset', 'entitas', 'departemen', 'kategori',
            'totalNilai', 'totalNilaiBuku'
        ));
    }

    public function exportPdf(Request $request)
    {
        $query = Aset::with(['kategori', 'departemenPemilik.entitas', 'ruangan', 'sumberAset']);

        if ($request->filled('entitas')) {
            $query->whereHas('departemenPemilik', fn($q) => $q->where('id_entitas', $request->entitas));
        }
        if ($request->filled('kondisi')) $query->where('kondisi', $request->kondisi);
        if ($request->filled('status'))  $query->where('status', $request->status);

        $aset = $query->orderBy('nama_aset')->get();

        $entitasNama = $request->filled('entitas')
            ? Entitas::find($request->entitas)?->nama_entitas
            : 'Semua Entitas';

        $departemen  = (object)['nama_departemen' => $entitasNama, 'kode_departemen' => 'ALL', 'entitas' => null];
        $judul       = 'Laporan Inventaris – ' . $entitasNama;
        $filter      = $request->only(['kondisi', 'status']);

        $pdf = Pdf::loadView('pdf.laporan-inventaris', compact('aset', 'departemen', 'judul', 'filter'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-inventaris-' . date('Ymd') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Aset::with(['kategori', 'departemenPemilik.entitas', 'ruangan', 'sumberAset']);

        if ($request->filled('entitas')) {
            $query->whereHas('departemenPemilik', fn($q) => $q->where('id_entitas', $request->entitas));
        }

        $aset       = $query->orderBy('nama_aset')->get();
        $departemen = (object)['nama_departemen' => 'Semua Entitas', 'kode_departemen' => 'ALL'];

        return Excel::download(
            new \App\Exports\AsetExport($aset, $departemen),
            'inventaris-semua-' . date('Ymd') . '.xlsx'
        );
    }
}
