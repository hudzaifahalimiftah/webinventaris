<?php

namespace App\Http\Controllers\Departemen;

use App\Http\Controllers\Controller;
use App\Http\Traits\DepartemenHelper;
use App\Models\Aset;
use App\Models\JadwalMaintenance;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\RiwayatAset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceController extends Controller
{
    use DepartemenHelper;

    public function index(Request $request)
    {
        $idDept = $this->getDepartemenId();

        $query = JadwalMaintenance::with(['aset'])
            ->whereHas('aset', fn($q) => $q->where('id_departemen_pemilik', $idDept));

        if ($request->filled('filter')) {
            if ($request->filter === 'jatuh_tempo') $query->jatuhTempo();
            if ($request->filter === 'aktif') $query->aktif();
        }

        $jadwal = $query->orderBy('tanggal_berikutnya')->paginate(15)->withQueryString();

        return view('departemen.maintenance.index', compact('jadwal'));
    }

    public function create(Request $request)
    {
        $idDept = $this->getDepartemenId();
        $aset   = Aset::where('id_departemen_pemilik', $idDept)->aktif()->orderBy('nama_aset')->get();

        $selectedAset = null;
        if ($request->filled('id_aset')) {
            $selectedAset = Aset::where('id_departemen_pemilik', $idDept)->find($request->id_aset);
        }

        return view('departemen.maintenance.create', compact('aset', 'selectedAset'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_aset'                  => 'required|uuid|exists:aset,id_aset',
            'jenis_maintenance'        => 'required|string|max:100',
            'interval_hari'            => 'required|integer|min:1',
            'tanggal_terakhir_servis'  => 'nullable|date',
            'tanggal_berikutnya'       => 'required|date',
        ]);

        $idDept = $this->getDepartemenId();
        $aset   = Aset::where('id_departemen_pemilik', $idDept)->findOrFail($request->id_aset);

        $jadwal = JadwalMaintenance::create([
            'id_aset'                 => $aset->id_aset,
            'jenis_maintenance'       => $request->jenis_maintenance,
            'interval_hari'           => $request->interval_hari,
            'tanggal_terakhir_servis' => $request->tanggal_terakhir_servis,
            'tanggal_berikutnya'      => $request->tanggal_berikutnya,
            'status_aktif'            => true,
        ]);

        LogAktivitas::create([
            'id_pengguna'  => Auth::id(),
            'aksi'         => 'tambah',
            'modul'        => 'jadwal_maintenance',
            'id_referensi' => $jadwal->id_jadwal,
            'alamat_ip'    => request()->ip(),
        ]);

        return redirect()->route('departemen.maintenance.index')
            ->with('sukses', 'Jadwal maintenance berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $idDept = $this->getDepartemenId();
        $jadwal = JadwalMaintenance::with('aset')
            ->whereHas('aset', fn($q) => $q->where('id_departemen_pemilik', $idDept))
            ->findOrFail($id);

        return view('departemen.maintenance.show', compact('jadwal'));
    }

    public function edit(string $id)
    {
        $idDept = $this->getDepartemenId();
        $jadwal = JadwalMaintenance::whereHas('aset', fn($q) => $q->where('id_departemen_pemilik', $idDept))
            ->findOrFail($id);
        $aset = Aset::where('id_departemen_pemilik', $idDept)->aktif()->orderBy('nama_aset')->get();

        return view('departemen.maintenance.edit', compact('jadwal', 'aset'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'jenis_maintenance'        => 'required|string|max:100',
            'interval_hari'            => 'required|integer|min:1',
            'tanggal_terakhir_servis'  => 'nullable|date',
            'tanggal_berikutnya'       => 'required|date',
            'status_aktif'             => 'boolean',
        ]);

        $idDept = $this->getDepartemenId();
        $jadwal = JadwalMaintenance::whereHas('aset', fn($q) => $q->where('id_departemen_pemilik', $idDept))
            ->findOrFail($id);

        $jadwal->update([
            'jenis_maintenance'       => $request->jenis_maintenance,
            'interval_hari'           => $request->interval_hari,
            'tanggal_terakhir_servis' => $request->tanggal_terakhir_servis,
            'tanggal_berikutnya'      => $request->tanggal_berikutnya,
            'status_aktif'            => $request->boolean('status_aktif', true),
        ]);

        // Jika servis baru selesai, generate tanggal berikutnya otomatis
        if ($request->filled('tandai_selesai')) {
            $berikutnya = now()->addDays($jadwal->interval_hari)->toDateString();
            $jadwal->update([
                'tanggal_terakhir_servis' => now()->toDateString(),
                'tanggal_berikutnya'      => $berikutnya,
            ]);

            RiwayatAset::create([
                'id_aset'         => $jadwal->id_aset,
                'jenis_aktivitas' => 'perbaikan',
                'keterangan'      => 'Maintenance selesai: ' . $jadwal->jenis_maintenance . '. Jadwal berikutnya: ' . $berikutnya,
                'id_referensi'    => $jadwal->id_jadwal,
                'id_pengguna'     => Auth::id(),
            ]);
        }

        return redirect()->route('departemen.maintenance.index')
            ->with('sukses', 'Jadwal maintenance diperbarui.');
    }

    public function destroy(string $id)
    {
        $idDept = $this->getDepartemenId();
        $jadwal = JadwalMaintenance::whereHas('aset', fn($q) => $q->where('id_departemen_pemilik', $idDept))
            ->findOrFail($id);

        $jadwal->update(['status_aktif' => false]);

        return redirect()->route('departemen.maintenance.index')
            ->with('sukses', 'Jadwal maintenance dinonaktifkan.');
    }
}


