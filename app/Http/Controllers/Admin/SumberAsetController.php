<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SumberAset;
use App\Services\AuditService;
use App\Services\CacheService;
use Illuminate\Http\Request;

class SumberAsetController extends Controller
{
    public function index()
    {
        $sumberAset = SumberAset::withCount('aset')->orderBy('nama_sumber_aset')->get();
        return view('admin.sumber-aset.index', compact('sumberAset'));
    }

    public function create()
    {
        return view('admin.sumber-aset.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama_sumber_aset' => 'required|string|max:100|unique:sumber_aset,nama_sumber_aset']);

        $sa = SumberAset::create(['nama_sumber_aset' => $request->nama_sumber_aset]);
        AuditService::catat('tambah', 'sumber_aset', $sa->id_sumber_aset);
        CacheService::hapusSumberAset();

        return redirect()->route('admin.sumber-aset.index')->with('sukses', 'Sumber aset ditambahkan.');
    }

    public function show(string $id) { return redirect()->route('admin.sumber-aset.index'); }

    public function edit(string $id)
    {
        $sumberAset = SumberAset::findOrFail($id);
        return view('admin.sumber-aset.edit', compact('sumberAset'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate(['nama_sumber_aset' => "required|string|max:100|unique:sumber_aset,nama_sumber_aset,{$id},id_sumber_aset"]);

        $sa = SumberAset::findOrFail($id);
        $sa->update(['nama_sumber_aset' => $request->nama_sumber_aset]);
        AuditService::catat('ubah', 'sumber_aset', $id);
        CacheService::hapusSumberAset();

        return redirect()->route('admin.sumber-aset.index')->with('sukses', 'Sumber aset diperbarui.');
    }

    public function destroy(string $id)
    {
        $sa = SumberAset::findOrFail($id);
        if ($sa->aset()->exists()) {
            return back()->with('error', 'Sumber aset masih digunakan oleh aset.');
        }
        CacheService::hapusSumberAset();
        $sa->delete();
        return redirect()->route('admin.sumber-aset.index')->with('sukses', 'Sumber aset dihapus.');
    }
}
