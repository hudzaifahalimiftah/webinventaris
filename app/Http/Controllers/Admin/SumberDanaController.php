<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SumberDana;
use App\Services\AuditService;
use Illuminate\Http\Request;

class SumberDanaController extends Controller
{
    public function index()
    {
        $sumberDana = SumberDana::withCount('aset')->orderBy('nama_sumber_dana')->get();
        return view('admin.sumber-dana.index', compact('sumberDana'));
    }

    public function create()
    {
        return view('admin.sumber-dana.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama_sumber_dana' => 'required|string|max:100|unique:sumber_dana,nama_sumber_dana']);

        $sd = SumberDana::create(['nama_sumber_dana' => $request->nama_sumber_dana]);
        AuditService::catat('tambah', 'sumber_dana', $sd->id_sumber_dana);

        return redirect()->route('admin.sumber-dana.index')->with('sukses', 'Sumber dana ditambahkan.');
    }

    public function show(string $id) { return redirect()->route('admin.sumber-dana.index'); }

    public function edit(string $id)
    {
        $sumberDana = SumberDana::findOrFail($id);
        return view('admin.sumber-dana.edit', compact('sumberDana'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate(['nama_sumber_dana' => "required|string|max:100|unique:sumber_dana,nama_sumber_dana,{$id},id_sumber_dana"]);

        $sd = SumberDana::findOrFail($id);
        $sd->update(['nama_sumber_dana' => $request->nama_sumber_dana]);
        AuditService::catat('ubah', 'sumber_dana', $id);

        return redirect()->route('admin.sumber-dana.index')->with('sukses', 'Sumber dana diperbarui.');
    }

    public function destroy(string $id)
    {
        $sd = SumberDana::findOrFail($id);
        if ($sd->aset()->exists()) {
            return back()->with('error', 'Sumber dana masih digunakan oleh aset.');
        }
        $sd->delete();
        return redirect()->route('admin.sumber-dana.index')->with('sukses', 'Sumber dana dihapus.');
    }
}
