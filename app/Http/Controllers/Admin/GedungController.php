<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entitas;
use App\Models\Gedung;
use App\Services\AuditService;
use Illuminate\Http\Request;

class GedungController extends Controller
{
    public function index()
    {
        $gedung = Gedung::with(['entitas', 'lantai'])->withCount('lantai')->orderBy('nama_gedung')->get();
        $entitas = Entitas::aktif()->get();
        return view('admin.gedung.index', compact('gedung', 'entitas'));
    }

    public function create()
    {
        $entitas = Entitas::aktif()->orderBy('nama_entitas')->get();
        return view('admin.gedung.create', compact('entitas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_entitas'  => 'required|exists:entitas,id_entitas',
            'nama_gedung' => 'required|string|max:100',
        ]);

        $gedung = Gedung::create([
            'id_entitas'  => $request->id_entitas,
            'nama_gedung' => $request->nama_gedung,
        ]);

        AuditService::catat('tambah', 'gedung', $gedung->id_gedung);

        return redirect()->route('admin.gedung.index')->with('sukses', 'Gedung berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $gedung = Gedung::with(['entitas', 'lantai.ruangan.departemen'])->findOrFail($id);
        return view('admin.gedung.show', compact('gedung'));
    }

    public function edit(string $id)
    {
        $gedung  = Gedung::findOrFail($id);
        $entitas = Entitas::aktif()->orderBy('nama_entitas')->get();
        return view('admin.gedung.edit', compact('gedung', 'entitas'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_entitas'  => 'required|exists:entitas,id_entitas',
            'nama_gedung' => 'required|string|max:100',
        ]);

        $gedung = Gedung::findOrFail($id);
        $gedung->update([
            'id_entitas'  => $request->id_entitas,
            'nama_gedung' => $request->nama_gedung,
        ]);

        AuditService::catat('ubah', 'gedung', $id);

        return redirect()->route('admin.gedung.index')->with('sukses', 'Gedung diperbarui.');
    }

    public function destroy(string $id)
    {
        $gedung = Gedung::with('lantai.ruangan.aset')->findOrFail($id);
        // Cek apakah ada aset di ruangan manapun di gedung ini
        $adaAset = $gedung->lantai->flatMap->ruangan->flatMap->aset->isNotEmpty();
        if ($adaAset) {
            return back()->with('error', 'Gedung masih memiliki aset, tidak dapat dihapus.');
        }
        $gedung->delete();
        return redirect()->route('admin.gedung.index')->with('sukses', 'Gedung dihapus.');
    }
}
