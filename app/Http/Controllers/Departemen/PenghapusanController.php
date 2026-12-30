<?php

namespace App\Http\Controllers\Departemen;

use App\Http\Controllers\Controller;
use App\Http\Traits\DepartemenHelper;
use App\Models\Aset;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\Pengguna;
use App\Models\PenghapusanAset;
use App\Models\RiwayatAset;
use App\Models\TemplateSurat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenghapusanController extends Controller
{
    use DepartemenHelper;

    public function index(Request $request)
    {
        $idDept = $this->getDepartemenId();

        $query = PenghapusanAset::with(['aset', 'pengaju'])
            ->whereHas('aset', fn($q) => $q->where('id_departemen_pemilik', $idDept));

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $penghapusan = $query->orderByDesc('tanggal_pengajuan')->paginate(15)->withQueryString();

        return view('departemen.penghapusan.index', compact('penghapusan'));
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
            $selectedAset = Aset::where('id_departemen_pemilik', $idDept)->find($request->id_aset);
        }

        return view('departemen.penghapusan.create', compact('aset', 'selectedAset'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_aset'            => 'required|uuid|exists:aset,id_aset',
            'alasan_penghapusan' => 'required|string|min:10',
        ]);

        $idDept = $this->getDepartemenId();
        $aset   = Aset::where('id_departemen_pemilik', $idDept)
            ->aktif()
            ->findOrFail($request->id_aset);

        DB::transaction(function () use ($request, $idDept, $aset) {
            $nomorBA = 'BA-HAPUS/' . date('Y') . '/' . date('m') . '/' .
                str_pad(PenghapusanAset::whereYear('tanggal_pengajuan', date('Y'))->count() + 1, 4, '0', STR_PAD_LEFT);

            $penghapusan = PenghapusanAset::create([
                'id_aset'            => $aset->id_aset,
                'alasan_penghapusan' => $request->alasan_penghapusan,
                'nomor_berita_acara' => $nomorBA,
                'status'             => 'diajukan',
                'id_pengaju'         => Auth::id(),
                'tanggal_pengajuan'  => now(),
            ]);

            // Notifikasi ke Admin Support
            $adminSupport = Pengguna::where('peran', 'admin_support')->where('status_aktif', true)->get();
            foreach ($adminSupport as $admin) {
                Notifikasi::create([
                    'id_pengguna'    => $admin->id_pengguna,
                    'judul'          => 'Pengajuan Penghapusan Aset',
                    'pesan'          => 'Pengajuan penghapusan (write-off) aset "' . $aset->nama_aset . '" menunggu persetujuan.',
                    'jenis'          => 'penghapusan',
                    'tautan_terkait' => route('admin.verifikasi.penghapusan'),
                ]);
            }

            RiwayatAset::create([
                'id_aset'         => $aset->id_aset,
                'jenis_aktivitas' => 'penghapusan',
                'keterangan'      => 'Pengajuan penghapusan diajukan. Alasan: ' . $request->alasan_penghapusan,
                'id_referensi'    => $penghapusan->id_penghapusan,
                'id_pengguna'     => Auth::id(),
            ]);

            LogAktivitas::create([
                'id_pengguna'      => Auth::id(),
                'aksi'             => 'tambah',
                'modul'            => 'penghapusan_aset',
                'id_referensi'     => $penghapusan->id_penghapusan,
                'detail_perubahan' => json_encode(['aset' => $aset->nama_aset]),
                'alamat_ip'        => request()->ip(),
            ]);
        });

        return redirect()->route('departemen.penghapusan.index')
            ->with('sukses', 'Pengajuan penghapusan berhasil dikirim ke Admin Support.');
    }

    public function show(string $id)
    {
        $idDept      = $this->getDepartemenId();
        $penghapusan = PenghapusanAset::with(['aset', 'pengaju', 'penyetuju'])
            ->whereHas('aset', fn($q) => $q->where('id_departemen_pemilik', $idDept))
            ->findOrFail($id);

        return view('departemen.penghapusan.show', compact('penghapusan'));
    }

    public function edit(string $id) { return back(); }
    public function update(Request $request, string $id) { return back(); }

    public function destroy(string $id)
    {
        $idDept      = $this->getDepartemenId();
        $penghapusan = PenghapusanAset::whereHas('aset', fn($q) => $q->where('id_departemen_pemilik', $idDept))
            ->where('status', 'diajukan')
            ->findOrFail($id);

        $penghapusan->delete();

        return redirect()->route('departemen.penghapusan.index')
            ->with('sukses', 'Pengajuan penghapusan dibatalkan.');
    }

    public function cetakBeritaAcara(string $id)
    {
        $idDept      = $this->getDepartemenId();
        $penghapusan = PenghapusanAset::with(['aset.departemenPemilik.entitas', 'pengaju', 'penyetuju'])
            ->whereHas('aset', fn($q) => $q->where('id_departemen_pemilik', $idDept))
            ->where('status', 'disetujui')
            ->findOrFail($id);

        $template = TemplateSurat::where('id_entitas', $penghapusan->aset->departemenPemilik->id_entitas)
            ->where('jenis_surat', 'berita_acara_penghapusan')
            ->first();

        $pdf = Pdf::loadView('pdf.berita-acara-penghapusan', compact('penghapusan', 'template'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('ba-penghapusan-' . $penghapusan->nomor_berita_acara . '.pdf');
    }
}



