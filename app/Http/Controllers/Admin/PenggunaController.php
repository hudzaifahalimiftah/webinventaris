<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Pengguna;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    /**
     * Tampilkan daftar pengguna dengan role badge dan info departemen.
     */
    public function index(Request $request)
    {
        $query = Pengguna::with('departemen.entitas');

        // Search
        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->cari . '%')
                  ->orWhere('username', 'like', '%' . $request->cari . '%')
                  ->orWhere('email', 'like', '%' . $request->cari . '%');
            });
        }

        // Filter by peran
        if ($request->filled('peran')) {
            $query->where('peran', $request->peran);
        }

        $items = $query->orderBy('nama_lengkap')->paginate(15)->withQueryString();

        return view('admin.pengguna.index', compact('items'));
    }

    /**
     * Form tambah pengguna baru.
     */
    public function create()
    {
        $departemenList = Departemen::aktif()->with('entitas')->orderBy('nama_departemen')->get();

        return view('admin.pengguna.create', compact('departemenList'));
    }

    /**
     * Simpan pengguna baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'  => 'required|string|max:150',
            'username'      => ['required', 'string', 'max:50', 'unique:pengguna,username', 'regex:/^[a-zA-Z0-9._]+$/'],
            'email'         => 'nullable|email|max:150|unique:pengguna,email|regex:/^[a-zA-Z0-9._%+\-]+@gmail\.com$/i',
            'password'      => 'required|string|min:8|confirmed',
            'peran'         => 'required|in:admin_support,admin_departemen',
            'id_departemen' => 'nullable|required_if:peran,admin_departemen|exists:departemen,id_departemen',
            'nomor_telepon' => 'nullable|string|max:20',
            'status_aktif'  => 'boolean',
        ], [
            'username.regex' => 'Username hanya boleh huruf, angka, titik, dan underscore.',
            'email.regex'    => 'Email harus menggunakan alamat Gmail (contoh: nama@gmail.com).',
        ]);

        // ── Constraint: 1 departemen = 1 admin_departemen ──
        if (
            ($validated['peran'] ?? null) === 'admin_departemen' &&
            ! empty($validated['id_departemen'])
        ) {
            $sudahPunyaAdmin = Pengguna::where('peran', 'admin_departemen')
                ->where('id_departemen', $validated['id_departemen'])
                ->exists();

            if ($sudahPunyaAdmin) {
                return back()
                    ->withInput()
                    ->withErrors(['id_departemen' => 'Departemen ini sudah memiliki Admin Departemen. Satu departemen hanya boleh punya satu admin.']);
            }
        }

        $pengguna = Pengguna::create([
            'nama_lengkap'        => $validated['nama_lengkap'],
            'username'            => strtolower($validated['username']),
            'email'               => $validated['email'] ? strtolower($validated['email']) : null,
            'email_terverifikasi' => ! empty($validated['email']),
            'kata_sandi_hash'     => Hash::make($validated['password']),
            'peran'               => $validated['peran'],
            'id_departemen'       => $validated['id_departemen'] ?? null,
            'nomor_telepon'       => $validated['nomor_telepon'] ?? null,
            'status_aktif'        => $request->boolean('status_aktif', true),
        ]);

        AuditService::catat('tambah', 'pengguna', $pengguna->id_pengguna, [
            'after' => [
                'nama_lengkap' => $pengguna->nama_lengkap,
                'username'     => $pengguna->username,
                'peran'        => $pengguna->peran,
            ],
        ]);

        return redirect()->route('admin.pengguna.index')
            ->with('sukses', "Pengguna \"{$pengguna->nama_lengkap}\" berhasil ditambahkan.");
    }

    /**
     * Tampilkan detail pengguna.
     */
    public function show(string $id)
    {
        $pengguna = Pengguna::with('departemen.entitas')->findOrFail($id);
        return view('admin.pengguna.show', compact('pengguna'));
    }

    /**
     * Form edit pengguna.
     */
    public function edit(string $id)
    {
        $pengguna       = Pengguna::findOrFail($id);
        $departemenList = Departemen::aktif()->with('entitas')->orderBy('nama_departemen')->get();

        return view('admin.pengguna.edit', compact('pengguna', 'departemenList'));
    }

    /**
     * Simpan perubahan pengguna.
     */
    public function update(Request $request, string $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        $validated = $request->validate([
            'nama_lengkap'  => 'required|string|max:150',
            'username'      => ['required', 'string', 'max:50', 'unique:pengguna,username,' . $id . ',id_pengguna', 'regex:/^[a-zA-Z0-9._]+$/'],
            'email'         => 'nullable|email|max:150|unique:pengguna,email,' . $id . ',id_pengguna|regex:/^[a-zA-Z0-9._%+\-]+@gmail\.com$/i',
            'password'      => 'nullable|string|min:8|confirmed',
            'peran'         => 'required|in:admin_support,admin_departemen',
            'id_departemen' => 'nullable|required_if:peran,admin_departemen|exists:departemen,id_departemen',
            'nomor_telepon' => 'nullable|string|max:20',
            'status_aktif'  => 'boolean',
        ], [
            'username.regex' => 'Username hanya boleh huruf, angka, titik, dan underscore.',
            'email.regex'    => 'Email harus menggunakan alamat Gmail (contoh: nama@gmail.com).',
        ]);

        // ── Constraint: 1 departemen = 1 admin_departemen (kecuali user ini sendiri) ──
        if (
            ($validated['peran'] ?? null) === 'admin_departemen' &&
            ! empty($validated['id_departemen']) &&
            $validated['id_departemen'] !== $pengguna->id_departemen
        ) {
            $sudahPunyaAdmin = Pengguna::where('peran', 'admin_departemen')
                ->where('id_departemen', $validated['id_departemen'])
                ->where('id_pengguna', '!=', $pengguna->id_pengguna)
                ->exists();

            if ($sudahPunyaAdmin) {
                return back()
                    ->withInput()
                    ->withErrors(['id_departemen' => 'Departemen ini sudah memiliki Admin Departemen. Satu departemen hanya boleh punya satu admin.']);
            }
        }

        $before = $pengguna->toArray();

        $data = [
            'nama_lengkap'  => $validated['nama_lengkap'],
            'username'      => strtolower($validated['username']),
            'peran'         => $validated['peran'],
            'id_departemen' => $validated['id_departemen'] ?? null,
            'nomor_telepon' => $validated['nomor_telepon'] ?? null,
            'status_aktif'  => $request->boolean('status_aktif'),
        ];

        // Update email hanya jika diisi
        if (! empty($validated['email'])) {
            $data['email']               = strtolower($validated['email']);
            $data['email_terverifikasi'] = true;
        }

        // Hanya update password jika diisi
        if (! empty($validated['password'])) {
            $data['kata_sandi_hash'] = Hash::make($validated['password']);
        }

        $pengguna->update($data);

        AuditService::catat('ubah', 'pengguna', $pengguna->id_pengguna, [
            'before' => $before,
            'after'  => $pengguna->fresh()->toArray(),
        ]);

        return redirect()->route('admin.pengguna.index')
            ->with('sukses', "Data pengguna \"{$pengguna->nama_lengkap}\" berhasil diperbarui.");
    }

    /**
     * Nonaktifkan pengguna (soft-disable). Tidak bisa menonaktifkan akun sendiri.
     */
    public function destroy(string $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        // Cegah nonaktifkan akun sendiri
        if (Auth::id() === $pengguna->id_pengguna) {
            return redirect()->route('admin.pengguna.index')
                ->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $before = $pengguna->toArray();
        $pengguna->update(['status_aktif' => false]);

        AuditService::catat('hapus', 'pengguna', $pengguna->id_pengguna, [
            'before' => $before,
            'after'  => ['status_aktif' => false],
        ]);

        return redirect()->route('admin.pengguna.index')
            ->with('sukses', "Pengguna \"{$pengguna->nama_lengkap}\" berhasil dinonaktifkan.");
    }
}
