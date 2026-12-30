<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gedung;
use App\Models\Lantai;
use App\Services\AuditService;
use Illuminate\Http\Request;

class LantaiController extends Controller
{
    public function index(string $gedungId)
    {
        $gedung = Gedung::with('lantai.ruangan')->findOrFail($gedungId);
        return view('admin.gedung.show', compact('gedung'));
    }

    public function create(string $gedungId)
    {
        $gedung = Gedung::findOrFail($gedungId);
        return view('admin.lantai.create', compact('gedung'));
    }

    public function store(Request $request, string $gedungId)
    {
        $request->validate([
            'nama_lantai' => 'required|string|max:50',
            'urutan'      => 'required|integer|min:1',
        ]);

        $gedung = Gedung::findOrFail($gedungId);
        $lantai = Lantai::create([
            'id_gedung'  => $gedung->id_gedung,
            'nama_lantai'=> $request->nama_lantai,
            'urutan'     => $request->urutan,
        ]);

        AuditService::catat('tambah', 'lantai', $lantai->id_lantai);

        return redirect()->route('admin.gedung.show', $gedungId)
            ->with('sukses', 'Lantai berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $lantai = Lantai::with(['gedung', 'ruangan'])->findOrFail($id);
        return view('admin.lantai.show', compact('lantai'));
    }

    public function edit(string $id)
    {
        $lantai = Lantai::with('gedung')->findOrFail($id);
        return view('admin.lantai.edit', compact('lantai'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_lantai' => 'required|string|max:50',
            'urutan'      => 'required|integer|min:1',
        ]);

        $lantai = Lantai::findOrFail($id);
        $lantai->update(['nama_lantai' => $request->nama_lantai, 'urutan' => $request->urutan]);

        AuditService::catat('ubah', 'lantai', $id);

        return redirect()->route('admin.gedung.show', $lantai->id_gedung)
            ->with('sukses', 'Lantai diperbarui.');
    }

    public function destroy(string $id)
    {
        $lantai = Lantai::with('ruangan.aset')->findOrFail($id);
        $adaAset = $lantai->ruangan->flatMap->aset->isNotEmpty();
        if ($adaAset) {
            return back()->with('error', 'Lantai masih memiliki aset di ruangannya.');
        }
        $idGedung = $lantai->id_gedung;
        $lantai->delete();
        return redirect()->route('admin.gedung.show', $idGedung)->with('sukses', 'Lantai dihapus.');
    }
}
