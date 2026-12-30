<?php

namespace App\Http\Controllers\Departemen;

use App\Http\Controllers\Controller;
use App\Http\Traits\DepartemenHelper;
use App\Models\Aset;
use App\Models\Departemen;
use App\Models\LogAktivitas;
use App\Models\MutasiAset;
use App\Models\Notifikasi;
use App\Models\Pengguna;
use App\Models\RiwayatAset;
use App\Models\TemplateSurat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MutasiController extends Controller
{
    use DepartemenHelper;

    public function index(Request $request)
    {
        $idDept = $this->getDepartemenId();

        $query = MutasiAset::with(['aset', 'departemenAsal', 'departemenTujuan', 'pengaju'])
            ->where(function ($q) use ($idDept) {
                $q->where('id_departemen_asal', $idDept)
                  ->orWhere('id_departemen_tujuan', $idDept);
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $mutasi = $query->orderByDesc('tanggal_pengajuan')->paginate(15)->withQueryString();

        return view('departemen.mutasi.index', compact('mutasi', 'idDept'));
    }

    public function create(Request $request)
    {
        $idDept = $this->getDepartemenId();

        $aset = Aset::where('id_departemen_pemilik', $idDept)
            ->aktif()
            ->where('status', 'tersedia')
            ->orderBy('nama_aset')
            ->get();

        $departemenTujuan = Departemen::with('entitas')
            ->aktif()
            ->where('id_departemen', '!=', $idDept)
            ->get();

        $selectedAset = null;
        if ($request->filled('id_aset')) {
            $selectedAset = Aset::where('id_departemen_pemilik', $idDept)->find($request->id_aset);
        }

        return view('departemen.mutasi.create', compact('aset', 'departemenTujuan', 'selectedAset'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_aset'               => 'required|uuid|exists:aset,id_aset',
            'id_departemen_tujuan'  => 'required|uuid|exists:departemen,id_departemen',
            'alasan_mutasi'         => 'required|string|min:10',
        ]);

        $idDept = $this->getDepartemenId();
        $aset   = Aset::where('id_departemen_pemilik', $idDept)
            ->where('status', 'tersedia')
            ->findOrFail($request->id_aset);

        if ($request->id_departemen_tujuan === $idDept) {
            return back()->withErrors(['id_departemen_tujuan' => 'Tidak dapat memutasi ke departemen sendiri.']);
        }

        DB::transaction(function () use ($request, $idDept, $aset) {
            $nomorBA = $this->generateNomorBA();

            $mutasi = MutasiAset::create([
                'id_aset'               => $aset->id_aset,
                'id_departemen_asal'    => $idDept,
                'id_departemen_tujuan'  => $request->id_departemen_tujuan,
                'nomor_berita_acara'    => $nomorBA,
                'alasan_mutasi'         => $request->alasan_mutasi,
                'status'                => 'diajukan',
                'id_pengaju'            => Auth::id(),
                'tanggal_pengajuan'     => now(),
            ]);

            // Notif ke admin support
            $adminSupport = Pengguna::where('peran', 'admin_support')->where('status_aktif', true)->get();
            foreach ($adminSupport as $admin) {
                Notifikasi::create([
                    'id_pengguna'    => $admin->id_pengguna,
                    'judul'          => 'Pengajuan Mutasi Aset',
                    'pesan'          => 'Pengajuan mutasi aset "' . $aset->nama_aset . '" menunggu persetujuan.',
                    'jenis'          => 'mutasi',
                    'tautan_terkait' => route('admin.verifikasi.mutasi'),
                ]);
            }

            RiwayatAset::create([
                'id_aset'         => $aset->id_aset,
                'jenis_aktivitas' => 'mutasi',
                'keterangan'      => 'Pengajuan mutasi diajukan. Alasan: ' . $request->alasan_mutasi,
                'id_referensi'    => $mutasi->id_mutasi,
                'id_pengguna'     => Auth::id(),
            ]);

            LogAktivitas::create([
                'id_pengguna'      => Auth::id(),
                'aksi'             => 'tambah',
                'modul'            => 'mutasi_aset',
                'id_referensi'     => $mutasi->id_mutasi,
                'detail_perubahan' => json_encode(['aset' => $aset->nama_aset, 'nomor_ba' => $nomorBA]),
                'alamat_ip'        => request()->ip(),
            ]);
        });

        return redirect()->route('departemen.mutasi.index')
            ->with('sukses', 'Pengajuan mutasi berhasil dikirim ke Admin Support.');
    }

    public function show(string $id)
    {
        $idDept = $this->getDepartemenId();
        $mutasi = MutasiAset::with(['aset', 'departemenAsal.entitas', 'departemenTujuan.entitas', 'pengaju', 'penyetuju'])
            ->where(function ($q) use ($idDept) {
                $q->where('id_departemen_asal', $idDept)
                  ->orWhere('id_departemen_tujuan', $idDept);
            })
            ->findOrFail($id);

        return view('departemen.mutasi.show', compact('mutasi', 'idDept'));
    }

    public function edit(string $id) { return back(); }
    public function update(Request $request, string $id) { return back(); }

    public function destroy(string $id)
    {
        $idDept = $this->getDepartemenId();
        $mutasi = MutasiAset::where('id_departemen_asal', $idDept)
            ->where('status', 'diajukan')
            ->findOrFail($id);

        $mutasi->delete();

        return redirect()->route('departemen.mutasi.index')
            ->with('sukses', 'Pengajuan mutasi dibatalkan.');
    }

    public function cetakBeritaAcara(string $id)
    {
        $idDept = $this->getDepartemenId();
        $mutasi = MutasiAset::with(['aset', 'departemenAsal.entitas', 'departemenTujuan.entitas', 'pengaju', 'penyetuju'])
            ->where(function ($q) use ($idDept) {
                $q->where('id_departemen_asal', $idDept)
                  ->orWhere('id_departemen_tujuan', $idDept);
            })
            ->where('status', 'disetujui')
            ->findOrFail($id);

        $template = TemplateSurat::where('id_entitas', $mutasi->departemenAsal->id_entitas)
            ->where('jenis_surat', 'berita_acara_mutasi')
            ->first();

        $pdf = Pdf::loadView('pdf.berita-acara-mutasi', compact('mutasi', 'template'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('ba-mutasi-' . $mutasi->nomor_berita_acara . '.pdf');
    }

    private function generateNomorBA(): string
    {
        $tahun  = date('Y');
        $bulan  = date('m');
        $urutan = MutasiAset::whereYear('tanggal_pengajuan', $tahun)->count() + 1;
        return 'BA-MUTASI/' . $tahun . '/' . $bulan . '/' . str_pad($urutan, 4, '0', STR_PAD_LEFT);
    }
}



