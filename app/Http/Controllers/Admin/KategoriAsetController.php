<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entitas;
use App\Models\KategoriAset;
use App\Services\AuditService;
use App\Services\CacheService;
use Illuminate\Http\Request;

class KategoriAsetController extends Controller
{
    public function index()
    {
        $kategori = KategoriAset::with('entitas')->orderBy('nama_kategori')->get();
        return view('admin.kategori-aset.index', compact('kategori'));
    }

    public function create()
    {
        $entitas = Entitas::aktif()->orderBy('nama_entitas')->get();
        return view('admin.kategori-aset.create', compact('entitas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'id_entitas'    => 'nullable|exists:entitas,id_entitas',
        ]);

        $kategori = KategoriAset::create([
            'nama_kategori' => $request->nama_kategori,
            'id_entitas'    => $request->id_entitas ?: null,
        ]);

        AuditService::catat('tambah', 'kategori_aset', $kategori->id_kategori);
        CacheService::hapusKategori($request->id_entitas ?: null);

        return redirect()->route('admin.kategori-aset.index')
            ->with('sukses', 'Kategori aset berhasil ditambahkan.');
    }

    public function show(string $id) { return redirect()->route('admin.kategori-aset.index'); }

    public function edit(string $id)
    {
        $kategori = KategoriAset::findOrFail($id);
        $entitas  = Entitas::aktif()->orderBy('nama_entitas')->get();
        return view('admin.kategori-aset.edit', compact('kategori', 'entitas'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'id_entitas'    => 'nullable|exists:entitas,id_entitas',
        ]);

        $kategori = KategoriAset::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'id_entitas'    => $request->id_entitas ?: null,
        ]);

        AuditService::catat('ubah', 'kategori_aset', $id);
        CacheService::hapusKategori($request->id_entitas ?: null);
        CacheService::hapusKategori($kategori->id_entitas); // hapus cache entitas lama juga

        return redirect()->route('admin.kategori-aset.index')
            ->with('sukses', 'Kategori aset diperbarui.');
    }

    public function destroy(string $id)
    {
        $kategori = KategoriAset::findOrFail($id);
        if ($kategori->aset()->exists()) {
            return back()->with('error', 'Kategori masih digunakan oleh aset, tidak dapat dihapus.');
        }
        CacheService::hapusKategori($kategori->id_entitas);
        $kategori->delete();
        return redirect()->route('admin.kategori-aset.index')
            ->with('sukses', 'Kategori aset dihapus.');
    }
}
