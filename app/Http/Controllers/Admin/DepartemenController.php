<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Entitas;
use App\Models\Pengguna;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DepartemenController extends Controller
{
    public function index(Request $request)
    {
        $query = Departemen::with('entitas')->withCount('aset');

        if ($request->filled('id_entitas')) {
            $query->where('id_entitas', $request->id_entitas);
        }
        if ($request->filled('cari')) {
            $query->where('nama_departemen', 'like', '%' . $request->cari . '%');
        }

        $departemen = $query->orderBy('id_entitas')->orderBy('nama_departemen')->paginate(20);
        $entitas    = Entitas::aktif()->orderBy('nama_entitas')->get();

        return view('admin.departemen.index', [
            'items'       => $departemen,
            'entitasList' => $entitas,
        ]);
    }

    public function create()
    {
        $entitas = Entitas::aktif()->orderBy('nama_entitas')->get();
        return view('admin.departemen.create', ['entitasList' => $entitas]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_entitas'      => 'required|exists:entitas,id_entitas',
            'kode_departemen' => 'required|string|max:20|unique:departemen,kode_departemen|regex:/^[A-Za-z0-9\-]+$/',
            'nama_departemen' => 'required|string|max:150',
            'username_admin'  => [
                'required',
                'string',
                'max:50',
                'unique:pengguna,username',
                'regex:/^[a-zA-Z0-9._]+$/',
            ],
            'status_aktif'    => 'boolean',
        ], [
            'kode_departemen.regex'  => 'Kode hanya boleh huruf, angka, dan tanda hubung.',
            'username_admin.required' => 'Username Admin Departemen wajib diisi.',
            'username_admin.unique'   => 'Username ini sudah digunakan oleh akun lain.',
            'username_admin.regex'    => 'Username hanya boleh huruf, angka, titik, dan underscore.',
        ]);

        $data['kode_departemen'] = strtoupper($data['kode_departemen']);
        $data['status_aktif']    = $request->boolean('status_aktif', true);

        $departemen = Departemen::create([
            'id_entitas'      => $data['id_entitas'],
            'kode_departemen' => $data['kode_departemen'],
            'nama_departemen' => $data['nama_departemen'],
            'status_aktif'    => $data['status_aktif'],
        ]);

        // Password default dari config — satu sumber kebenaran, mudah diganti via .env
        $passwordDefault = config('inventaris.password_default_admin_departemen');

        Pengguna::create([
            'nama_lengkap'        => 'Admin ' . $departemen->nama_departemen,
            'username'            => strtolower($data['username_admin']),
            'email'               => null,
            'email_terverifikasi' => false,
            'kata_sandi_hash'     => Hash::make($passwordDefault),
            'peran'               => 'admin_departemen',
            'id_departemen'       => $departemen->id_departemen,
            'status_aktif'        => true,
        ]);

        AuditService::catat('tambah', 'departemen', $departemen->id_departemen);

        return redirect()->route('admin.departemen.index')
            ->with('sukses_akun', [
                'departemen' => $departemen->nama_departemen,
                'username'   => strtolower($data['username_admin']),
                'password'   => $passwordDefault,
            ]);
    }

    public function show(Departemen $departemen)
    {
        $departemen->load(['entitas', 'pengguna', 'ruangan.lantai.gedung', 'aset' => fn($q) => $q->aktif()->limit(5)]);
        return view('admin.departemen.show', compact('departemen'));
    }

    public function edit(Departemen $departemen)
    {
        $entitas = Entitas::aktif()->orderBy('nama_entitas')->get();
        return view('admin.departemen.edit', compact('departemen', 'entitas'));
    }

    public function update(Request $request, Departemen $departemen)
    {
        $data = $request->validate([
            'id_entitas'      => 'required|exists:entitas,id_entitas',
            'kode_departemen' => "required|string|max:20|unique:departemen,kode_departemen,{$departemen->id_departemen},id_departemen|regex:/^[A-Za-z0-9\-]+$/",
            'nama_departemen' => 'required|string|max:150',
            'status_aktif'    => 'boolean',
        ]);

        $data['kode_departemen'] = strtoupper($data['kode_departemen']);
        $data['status_aktif']    = $request->boolean('status_aktif');
        $before = $departemen->toArray();

        $departemen->update($data);

        AuditService::catat('ubah', 'departemen', $departemen->id_departemen, ['before' => $before, 'after' => $data]);

        return redirect()->route('admin.departemen.index')
            ->with('sukses', "Departemen \"{$departemen->nama_departemen}\" berhasil diperbarui.");
    }

    public function destroy(Departemen $departemen)
    {
        if ($departemen->aset()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus departemen yang masih memiliki aset.');
        }

        AuditService::catat('hapus', 'departemen', $departemen->id_departemen, ['before' => $departemen->toArray()]);
        $departemen->pengguna()->delete();
        $departemen->delete();

        return redirect()->route('admin.departemen.index')
            ->with('sukses', 'Departemen berhasil dihapus.');
    }
}
