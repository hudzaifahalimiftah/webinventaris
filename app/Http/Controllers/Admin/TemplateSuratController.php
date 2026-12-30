<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entitas;
use App\Models\TemplateSurat;
use App\Services\AuditService;
use Illuminate\Http\Request;

class TemplateSuratController extends Controller
{
    public function index()
    {
        $template = TemplateSurat::with('entitas')->orderBy('jenis_surat')->get();
        return view('admin.template-surat.index', compact('template'));
    }

    public function create()
    {
        $entitas = Entitas::aktif()->orderBy('nama_entitas')->get();
        return view('admin.template-surat.create', compact('entitas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_entitas'       => 'required|exists:entitas,id_entitas',
            'jenis_surat'      => 'required|in:peminjaman,berita_acara_mutasi,berita_acara_penghapusan',
            'nama_template'    => 'required|string|max:100',
            'konten_template'  => 'required|string',
        ]);

        $t = TemplateSurat::create($request->only(['id_entitas','jenis_surat','nama_template','konten_template']));
        AuditService::catat('tambah', 'template_surat', $t->id_template);

        return redirect()->route('admin.template-surat.index')
            ->with('sukses', 'Template surat berhasil disimpan.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.template-surat.edit', $id);
    }

    public function edit(string $id)
    {
        $template = TemplateSurat::findOrFail($id);
        $entitas  = Entitas::aktif()->orderBy('nama_entitas')->get();
        return view('admin.template-surat.edit', compact('template', 'entitas'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_entitas'       => 'required|exists:entitas,id_entitas',
            'jenis_surat'      => 'required|in:peminjaman,berita_acara_mutasi,berita_acara_penghapusan',
            'nama_template'    => 'required|string|max:100',
            'konten_template'  => 'required|string',
        ]);

        $t = TemplateSurat::findOrFail($id);
        $t->update($request->only(['id_entitas','jenis_surat','nama_template','konten_template']));
        AuditService::catat('ubah', 'template_surat', $id);

        return redirect()->route('admin.template-surat.index')
            ->with('sukses', 'Template surat diperbarui.');
    }

    public function destroy(string $id)
    {
        TemplateSurat::findOrFail($id)->delete();
        return redirect()->route('admin.template-surat.index')
            ->with('sukses', 'Template surat dihapus.');
    }
}
