<?php

namespace App\Http\Controllers\Departemen;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePerbaikanRequest;
use App\Http\Traits\DepartemenHelper;
use App\Models\Aset;
use App\Models\FotoAset;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\PengajuanPerbaikan;
use App\Models\Pengguna;
use App\Models\RiwayatAset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PerbaikanController extends Controller
{
    use DepartemenHelper;

    public function index(Request $request)
    {
        $idDept = $this->getDepartemenId();

        $query = PengajuanPerbaikan::with(['aset', 'pengaju'])
            ->where('id_departemen_pengaju', $idDept);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $perbaikan = $query->orderByDesc('tanggal_pengajuan')->paginate(15)->withQueryString();

        return view('departemen.perbaikan.index', compact('perbaikan'));
    }

    public function create(Request $request)
    {
        $idDept = $this->getDepartemenId();
        $aset   = Aset::where('id_departemen_pemilik', $idDept)
            ->aktif()
            ->orderBy('nama_aset')
            ->get();

        $selectedAset = null;
        if ($request->filled('id_aset')) {
            $selectedAset = Aset::where('id_departemen_pemilik', $idDept)
                ->find($request->id_aset);
        }

        return view('departemen.perbaikan.create', compact('aset', 'selectedAset'));
    }

    public function store(StorePerbaikanRequest $request)
    {        $idDept = $this->getDepartemenId();
        $aset   = Aset::where('id_departemen_pemilik', $idDept)->findOrFail($request->id_aset);

        DB::transaction(function () use ($request, $idDept, $aset) {
            $pengajuan = PengajuanPerbaikan::create([
                'id_aset'              => $aset->id_aset,
                'id_departemen_pengaju'=> $idDept,
                'deskripsi_kerusakan'  => $request->deskripsi_kerusakan,
                'estimasi_biaya'       => $request->estimasi_biaya,
                'status'               => 'diajukan',
                'tanggal_pengajuan'    => now(),
                'id_pengaju'           => Auth::id(),
            ]);

            // Upload foto kerusakan
            if ($request->hasFile('foto')) {
                foreach ($request->file('foto') as $file) {
                    $path = $file->store("perbaikan/{$pengajuan->id_pengajuan}", 'public');
                    FotoAset::create([
                        'id_aset'    => $aset->id_aset,
                        'url_foto'   => $path,
                        'jenis_foto' => 'kerusakan',
                    ]);
                }
            }

            // Update kondisi aset jika perlu
            if ($aset->kondisi === 'baik') {
                $aset->update(['kondisi' => 'rusak_ringan']);
            }

            // Catat riwayat
            RiwayatAset::create([
                'id_aset'          => $aset->id_aset,
                'jenis_aktivitas'  => 'perbaikan',
                'keterangan'       => 'Pengajuan perbaikan diajukan: ' . $request->deskripsi_kerusakan,
                'id_referensi'     => $pengajuan->id_pengajuan,
                'id_pengguna'      => Auth::id(),
            ]);

            // Notifikasi ke Admin Support
            $adminSupport = Pengguna::where('peran', 'admin_support')->where('status_aktif', true)->get();
            foreach ($adminSupport as $admin) {
                Notifikasi::create([
                    'id_pengguna'    => $admin->id_pengguna,
                    'judul'          => 'Pengajuan Perbaikan Baru',
                    'pesan'          => 'Ada pengajuan perbaikan untuk aset "' . $aset->nama_aset . '".',
                    'jenis'          => 'perbaikan',
                    'tautan_terkait' => route('admin.verifikasi.perbaikan'),
                ]);
            }

            LogAktivitas::create([
                'id_pengguna'      => Auth::id(),
                'aksi'             => 'tambah',
                'modul'            => 'pengajuan_perbaikan',
                'id_referensi'     => $pengajuan->id_pengajuan,
                'detail_perubahan' => json_encode(['aset' => $aset->nama_aset]),
                'alamat_ip'        => request()->ip(),
            ]);
        });

        return redirect()->route('departemen.perbaikan.index')
            ->with('sukses', 'Pengajuan perbaikan berhasil diajukan.');
    }

    public function show(string $id)
    {
        $idDept    = $this->getDepartemenId();
        $perbaikan = PengajuanPerbaikan::with(['aset.foto', 'pengaju', 'verifikator'])
            ->where('id_departemen_pengaju', $idDept)
            ->findOrFail($id);

        return view('departemen.perbaikan.show', compact('perbaikan'));
    }

    public function edit(string $id) { return back(); }

    public function update(Request $request, string $id)
    {
        // Update status (dalam_perbaikan → selesai) hanya untuk Admin Support
        // Admin Departemen tidak bisa edit setelah diajukan
        return back()->with('error', 'Tidak dapat mengubah pengajuan yang sudah diproses.');
    }

    public function destroy(string $id)
    {
        $idDept    = $this->getDepartemenId();
        $perbaikan = PengajuanPerbaikan::where('id_departemen_pengaju', $idDept)
            ->where('status', 'diajukan')
            ->findOrFail($id);

        $perbaikan->delete();

        return redirect()->route('departemen.perbaikan.index')
            ->with('sukses', 'Pengajuan perbaikan dibatalkan.');
    }

    public function updateStatus(Request $request, string $id)
    {
        // Hanya Admin Support yang bisa, tapi route ini ada di grup departemen untuk kemudahan akses
        // Sebenarnya update status dilakukan di Admin\VerifikasiController
        return back();
    }
}
