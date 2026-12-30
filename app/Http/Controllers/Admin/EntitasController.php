<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entitas;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EntitasController extends Controller
{
    public function index()
    {
        $query = Entitas::withCount('departemen')->orderBy('nama_entitas');

        if (request('cari')) {
            $query->where('nama_entitas', 'like', '%' . request('cari') . '%');
        }
        if (request('jenis')) {
            $query->where('jenis_entitas', request('jenis'));
        }

        $items        = $query->paginate(20)->withQueryString();
        $jenisOptions = ['pendidikan', 'pt', 'toko', 'yayasan'];

        return view('admin.entitas.index', compact('items', 'jenisOptions'));
    }

    public function create()
    {
        return view('admin.entitas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_entitas'     => 'required|string|max:20|unique:entitas,kode_entitas|regex:/^[A-Za-z0-9]+$/',
            'nama_entitas'     => 'required|string|max:150',
            'jenis_entitas'    => 'required|in:pendidikan,pt,toko,yayasan',
            'induk_direktorat' => 'nullable|string|max:150',
            'alamat'           => 'nullable|string',
            'logo'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status_aktif'     => 'boolean',
        ], [
            'kode_entitas.regex' => 'Kode hanya boleh huruf dan angka, tanpa spasi/simbol.',
            'logo.image'        => 'File logo harus berupa gambar.',
            'logo.max'          => 'Ukuran logo maksimal 2MB.',
        ]);

        $data['kode_entitas'] = strtoupper($data['kode_entitas']);
        $data['status_aktif'] = $request->boolean('status_aktif', true);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logo-entitas', 'public');
        }

        $entitas = Entitas::create($data);

        AuditService::catat('tambah', 'entitas', $entitas->id_entitas, ['after' => $data]);

        return redirect()->route('admin.entitas.index')
            ->with('sukses', "Entitas \"{$entitas->nama_entitas}\" berhasil ditambahkan.");
    }

    public function show(Entitas $entitas)
    {
        $entitas->load(['departemen.pengguna', 'gedung']);
        return view('admin.entitas.show', compact('entitas'));
    }

    public function edit(Entitas $entitas)
    {
        return view('admin.entitas.edit', compact('entitas'));
    }

    public function update(Request $request, Entitas $entitas)
    {
        $data = $request->validate([
            'kode_entitas'     => "required|string|max:20|unique:entitas,kode_entitas,{$entitas->id_entitas},id_entitas|regex:/^[A-Za-z0-9]+$/",
            'nama_entitas'     => 'required|string|max:150',
            'jenis_entitas'    => 'required|in:pendidikan,pt,toko,yayasan',
            'induk_direktorat' => 'nullable|string|max:150',
            'alamat'           => 'nullable|string',
            'logo'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status_aktif'     => 'boolean',
        ], [
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.max'   => 'Ukuran logo maksimal 2MB.',
        ]);

        $data['kode_entitas'] = strtoupper($data['kode_entitas']);
        $data['status_aktif'] = $request->boolean('status_aktif');

        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if ($entitas->logo) {
                Storage::disk('public')->delete($entitas->logo);
            }
            $data['logo'] = $request->file('logo')->store('logo-entitas', 'public');
        } else {
            // Jangan overwrite dengan null jika tidak upload baru
            unset($data['logo']);
        }

        $before = $entitas->toArray();
        $entitas->update($data);

        AuditService::catat('ubah', 'entitas', $entitas->id_entitas, ['before' => $before, 'after' => $data]);

        return redirect()->route('admin.entitas.index')
            ->with('sukses', "Entitas \"{$entitas->nama_entitas}\" berhasil diperbarui.");
    }

    /**
     * Hapus logo entitas saja (tanpa hapus entitasnya).
     */
    public function hapusLogo(Entitas $entitas)
    {
        if ($entitas->logo) {
            Storage::disk('public')->delete($entitas->logo);
            $entitas->update(['logo' => null]);
        }

        return back()->with('sukses', 'Logo entitas berhasil dihapus.');
    }

    public function destroy(Entitas $entitas)
    {
        if ($entitas->departemen()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus entitas yang masih memiliki departemen.');
        }

        // Hapus logo jika ada
        if ($entitas->logo) {
            Storage::disk('public')->delete($entitas->logo);
        }

        AuditService::catat('hapus', 'entitas', $entitas->id_entitas, ['before' => $entitas->toArray()]);
        $entitas->delete();

        return redirect()->route('admin.entitas.index')
            ->with('sukses', 'Entitas berhasil dihapus.');
    }
}
