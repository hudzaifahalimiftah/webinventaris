<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Lantai;
use App\Models\Ruangan;
use App\Services\AuditService;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index(string $lantaiId)
    {
        $lantai = Lantai::with(['gedung', 'ruangan.departemen'])->findOrFail($lantaiId);
        return view('admin.lantai.show', compact('lantai'));
    }

    public function create(string $lantaiId)
    {
        $lantai     = Lantai::with('gedung.entitas')->findOrFail($lantaiId);
        $departemen = Departemen::aktif()->with('entitas')->get();
        return view('admin.ruangan.create', compact('lantai', 'departemen'));
    }

    public function store(Request $request, string $lantaiId)
    {
        $request->validate([
            'nama_ruangan'  => 'required|string|max:100',
            'id_departemen' => 'required|exists:departemen,id_departemen',
        ]);

        $lantai  = Lantai::findOrFail($lantaiId);
        $ruangan = Ruangan::create([
            'id_lantai'     => $lantai->id_lantai,
            'id_departemen' => $request->id_departemen,
            'nama_ruangan'  => $request->nama_ruangan,
        ]);

        AuditService::catat('tambah', 'ruangan', $ruangan->id_ruangan);

        return redirect()->route('admin.lantai.show', $lantaiId)
            ->with('sukses', 'Ruangan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $ruangan = Ruangan::with(['lantai.gedung', 'departemen', 'aset'])->findOrFail($id);
        return view('admin.ruangan.show', compact('ruangan'));
    }

    public function edit(string $id)
    {
        $ruangan    = Ruangan::with(['lantai.gedung'])->findOrFail($id);
        $departemen = Departemen::aktif()->with('entitas')->get();
        return view('admin.ruangan.edit', compact('ruangan', 'departemen'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_ruangan'  => 'required|string|max:100',
            'id_departemen' => 'required|exists:departemen,id_departemen',
        ]);

        $ruangan = Ruangan::findOrFail($id);
        $ruangan->update([
            'nama_ruangan'  => $request->nama_ruangan,
            'id_departemen' => $request->id_departemen,
        ]);

        AuditService::catat('ubah', 'ruangan', $id);

        return redirect()->route('admin.lantai.show', $ruangan->id_lantai)
            ->with('sukses', 'Ruangan diperbarui.');
    }

    public function destroy(string $id)
    {
        $ruangan = Ruangan::withCount('aset')->findOrFail($id);
        if ($ruangan->aset_count > 0) {
            return back()->with('error', 'Ruangan masih memiliki aset.');
        }
        $idLantai = $ruangan->id_lantai;
        $ruangan->delete();
        return redirect()->route('admin.lantai.show', $idLantai)->with('sukses', 'Ruangan dihapus.');
    }
}
