<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aset;
use App\Models\Entitas;
use App\Models\KategoriAset;
use Illuminate\Http\Request;

class AsetController extends Controller
{
    public function index(Request $request)
    {
        $query = Aset::with(['kategori', 'departemenPemilik.entitas', 'ruangan']);

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama_aset', 'like', "%{$cari}%")
                  ->orWhere('kode_aset', 'like', "%{$cari}%")
                  ->orWhere('merk', 'like', "%{$cari}%");
            });
        }
        if ($request->filled('entitas')) {
            $query->whereHas('departemenPemilik', fn($q) => $q->where('id_entitas', $request->entitas));
        }
        if ($request->filled('kondisi'))  $query->where('kondisi', $request->kondisi);
        if ($request->filled('status'))   $query->where('status', $request->status);
        if ($request->filled('kategori')) $query->where('id_kategori', $request->kategori);

        $aset     = $query->orderByDesc('dibuat_pada')->paginate(20)->withQueryString();
        $entitas  = Entitas::aktif()->get();
        $kategori = KategoriAset::whereNull('id_entitas')->orderBy('nama_kategori')->get();

        return view('admin.aset.index', compact('aset', 'entitas', 'kategori'));
    }

    public function show(string $id)
    {
        $aset = Aset::with([
            'kategori', 'departemenPemilik.entitas', 'ruangan.lantai.gedung',
            'sumberAset', 'dibuatOleh', 'foto',
            'riwayat' => fn($q) => $q->with('pengguna')->latest('dibuat_pada')->limit(10),
            'pengajuanPerbaikan' => fn($q) => $q->latest('tanggal_pengajuan')->limit(3),
        ])->findOrFail($id);

        $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(150)->generate($aset->kode_aset);

        return view('admin.aset.show', compact('aset', 'qrCode'));
    }
}
