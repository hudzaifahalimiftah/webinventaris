<?php

namespace App\Http\Controllers\Departemen;

use App\Services\CacheService;
use App\Http\Controllers\Controller;
use App\Http\Traits\DepartemenHelper;
use App\Models\Aset;
use App\Models\Departemen;
use App\Models\KategoriAset;
use App\Models\Ruangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    use DepartemenHelper;

    public function index(Request $request)
    {
        $idDept     = $this->getDepartemenId();
        $departemen = Departemen::with('entitas')->findOrFail($idDept);

        $query = Aset::with(['kategori', 'ruangan.lantai.gedung', 'sumberAset'])
            ->where('id_departemen_pemilik', $idDept);

        // Filter
        if ($request->filled('kondisi'))   $query->where('kondisi', $request->kondisi);
        if ($request->filled('status'))    $query->where('status', $request->status);
        if ($request->filled('kategori'))  $query->where('id_kategori', $request->kategori);
        if ($request->filled('ruangan'))   $query->where('id_ruangan', $request->ruangan);
        if ($request->filled('sumber'))    $query->where('id_sumber_aset', $request->sumber);

        $aset     = $query->orderBy('nama_aset')->paginate(50)->withQueryString();
        $kategori = CacheService::kategoriAset($departemen->id_entitas);
        $ruangan  = Ruangan::where('id_departemen', $idDept)->get();

        // Statistik dihitung terpisah dengan query aggregate (bukan loop PHP)
        $statsQuery = Aset::with([])->where('id_departemen_pemilik', $idDept);
        if ($request->filled('kondisi'))   $statsQuery->where('kondisi', $request->kondisi);
        if ($request->filled('status'))    $statsQuery->where('status', $request->status);
        if ($request->filled('kategori'))  $statsQuery->where('id_kategori', $request->kategori);
        if ($request->filled('ruangan'))   $statsQuery->where('id_ruangan', $request->ruangan);
        if ($request->filled('sumber'))    $statsQuery->where('id_sumber_aset', $request->sumber);

        $totalNilai     = $statsQuery->sum('harga_perolehan');
        $totalNilaiBuku = null; // dihitung di view jika diperlukan (mahal untuk aggregate)

        return view('departemen.laporan.index', compact(
            'aset', 'departemen', 'kategori', 'ruangan',
            'totalNilai', 'totalNilaiBuku'
        ));
    }

    public function exportPdf(Request $request)
    {
        $idDept     = $this->getDepartemenId();
        $departemen = Departemen::with('entitas')->findOrFail($idDept);

        $query = Aset::with(['kategori', 'ruangan', 'sumberAset'])
            ->where('id_departemen_pemilik', $idDept);

        if ($request->filled('kondisi'))  $query->where('kondisi', $request->kondisi);
        if ($request->filled('status'))   $query->where('status', $request->status);
        if ($request->filled('kategori')) $query->where('id_kategori', $request->kategori);
        if ($request->filled('ruangan'))  $query->where('id_ruangan', $request->ruangan);

        $aset   = $query->orderBy('nama_aset')->get();
        $judul  = 'Laporan Inventaris â€“ ' . $departemen->nama_departemen;
        $filter = $request->only(['kondisi','status','kategori','ruangan']);

        $pdf = Pdf::loadView('pdf.laporan-inventaris', compact('aset', 'departemen', 'judul', 'filter'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-inventaris-' . $departemen->kode_departemen . '-' . date('Ymd') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $idDept     = $this->getDepartemenId();
        $departemen = Departemen::with('entitas')->findOrFail($idDept);

        $query = Aset::with(['kategori', 'ruangan', 'sumberAset'])
            ->where('id_departemen_pemilik', $idDept);

        if ($request->filled('kondisi'))  $query->where('kondisi', $request->kondisi);
        if ($request->filled('status'))   $query->where('status', $request->status);

        $aset = $query->orderBy('nama_aset')->get();

        return Excel::download(
            new \App\Exports\AsetExport($aset, $departemen),
            'inventaris-' . $departemen->kode_departemen . '-' . date('Ymd') . '.xlsx'
        );
    }
}


