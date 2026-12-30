<?php

namespace App\Http\Controllers\Departemen;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePeminjamanRequest;
use App\Http\Traits\DepartemenHelper;
use App\Models\Aset;
use App\Models\Departemen;
use App\Models\KategoriAset;
use App\Models\PeminjamanAset;
use App\Models\TemplateSurat;
use App\Services\PeminjamanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    use DepartemenHelper;

    public function __construct(private readonly PeminjamanService $service) {}

    /**
     * Halaman utama: cari aset + tab Peminjaman Saya + Permintaan Masuk.
     */
    public function index(Request $request)
    {
        $idDept  = $this->getDepartemenId();
        $tab     = $request->get('tab', 'cari');

        $kategori   = KategoriAset::orderBy('nama_kategori')->get();
        $daftarDept = Departemen::with('entitas')->aktif()->where('id_departemen', '!=', $idDept)->get();

        $asetTersedia    = collect();
        $peminjamanSaya  = collect();
        $permintaanMasuk = collect();

        if ($tab === 'cari') {
            $queryAset = Aset::with(['departemenPemilik.entitas', 'kategori', 'ruangan'])
                ->where('id_departemen_pemilik', '!=', $idDept)
                ->where('status', 'tersedia');

            if ($request->filled('q'))                    $queryAset->where('nama_aset', 'like', '%' . $request->q . '%');
            if ($request->filled('id_kategori'))          $queryAset->where('id_kategori', $request->id_kategori);
            if ($request->filled('id_departemen_pemilik'))$queryAset->where('id_departemen_pemilik', $request->id_departemen_pemilik);

            $asetTersedia = $queryAset->orderBy('nama_aset')->paginate(12)->withQueryString();
        }

        if ($tab === 'saya') {
            $q = PeminjamanAset::with(['aset', 'departemenPemilik.entitas', 'pengaju'])
                ->where('id_departemen_peminjam', $idDept);
            if ($request->filled('status')) $q->where('status', $request->status);
            $peminjamanSaya = $q->orderByDesc('tanggal_pinjam')->paginate(15)->withQueryString();
        }

        if ($tab === 'masuk') {
            $q = PeminjamanAset::with(['aset', 'departemenPeminjam.entitas', 'pengaju'])
                ->where('id_departemen_pemilik', $idDept);
            if ($request->filled('status')) $q->where('status', $request->status);
            $permintaanMasuk = $q->orderByDesc('tanggal_pinjam')->paginate(15)->withQueryString();
        }

        $jumlahPermintaanPending = PeminjamanAset::where('id_departemen_pemilik', $idDept)
            ->where('status', 'diajukan')
            ->count();

        return view('departemen.peminjaman.index', compact(
            'tab', 'asetTersedia', 'peminjamanSaya', 'permintaanMasuk',
            'kategori', 'daftarDept', 'idDept', 'jumlahPermintaanPending'
        ));
    }

    /**
     * Form pengajuan peminjaman aset tertentu.
     */
    public function create(Request $request)
    {
        $idDept = $this->getDepartemenId();
        $aset   = null;

        if ($request->filled('id_aset')) {
            $aset = Aset::with(['departemenPemilik.entitas', 'kategori', 'ruangan'])
                ->where('id_departemen_pemilik', '!=', $idDept)
                ->where('status', 'tersedia')
                ->find($request->id_aset);
        }

        return view('departemen.peminjaman.create', compact('aset', 'idDept'));
    }

    /**
     * Simpan pengajuan — delegasi ke PeminjamanService.
     */
    public function store(StorePeminjamanRequest $request)
    {
        $idDept = $this->getDepartemenId();

        $this->service->ajukan(
            $request->id_aset,
            $idDept,
            $request->only(['tanggal_pinjam', 'tanggal_rencana_kembali', 'catatan'])
        );

        return redirect()->route('departemen.peminjaman.index', ['tab' => 'saya'])
            ->with('sukses', 'Pengajuan peminjaman berhasil dikirim. Menunggu persetujuan departemen pemilik.');
    }

    public function show(string $id)
    {
        $idDept = $this->getDepartemenId();
        $peminjaman = PeminjamanAset::with([
                'aset', 'departemenPeminjam.entitas', 'departemenPemilik.entitas', 'pengaju', 'penyetuju',
            ])
            ->where(fn($q) => $q->where('id_departemen_peminjam', $idDept)->orWhere('id_departemen_pemilik', $idDept))
            ->findOrFail($id);

        return view('departemen.peminjaman.show', compact('peminjaman', 'idDept'));
    }

    public function edit(string $id)   { return back(); }
    public function update(Request $request, string $id) { return back(); }
    public function destroy(string $id){ return back(); }

    /**
     * Setujui peminjaman (hanya pemilik).
     */
    public function setujui(Request $request, string $id)
    {
        $idDept     = $this->getDepartemenId();
        $peminjaman = PeminjamanAset::where('id_departemen_pemilik', $idDept)
            ->where('status', 'diajukan')
            ->with('aset')
            ->findOrFail($id);

        $this->service->setujui($peminjaman);

        return back()->with('sukses', 'Peminjaman disetujui.');
    }

    /**
     * Tolak peminjaman (hanya pemilik).
     */
    public function tolak(Request $request, string $id)
    {
        $request->validate(['alasan' => 'nullable|string|max:500']);

        $idDept     = $this->getDepartemenId();
        $peminjaman = PeminjamanAset::where('id_departemen_pemilik', $idDept)
            ->where('status', 'diajukan')
            ->with('aset')
            ->findOrFail($id);

        $this->service->tolak($peminjaman, $request->alasan);

        return back()->with('sukses', 'Peminjaman ditolak.');
    }

    /**
     * Kembalikan aset (pemilik atau peminjam).
     */
    public function kembalikan(Request $request, string $id)
    {
        $request->validate(['kondisi_saat_kembali' => 'required|string|max:50']);

        $idDept     = $this->getDepartemenId();
        $peminjaman = PeminjamanAset::where(fn($q) => $q
                ->where('id_departemen_peminjam', $idDept)
                ->orWhere('id_departemen_pemilik', $idDept))
            ->where('status', 'dipinjam')
            ->with('aset')
            ->findOrFail($id);

        $this->service->kembalikan($peminjaman, $request->kondisi_saat_kembali);

        return back()->with('sukses', 'Aset berhasil dikembalikan.');
    }

    /**
     * Cetak surat peminjaman PDF.
     */
    public function cetakSurat(string $id)
    {
        $idDept     = $this->getDepartemenId();
        $peminjaman = PeminjamanAset::with([
                'aset', 'departemenPeminjam.entitas', 'departemenPemilik.entitas', 'pengaju', 'penyetuju',
            ])
            ->where(fn($q) => $q->where('id_departemen_peminjam', $idDept)->orWhere('id_departemen_pemilik', $idDept))
            ->findOrFail($id);

        $template = TemplateSurat::where('id_entitas', $peminjaman->departemenPemilik->id_entitas)
            ->where('jenis_surat', 'peminjaman')
            ->first();

        $pdf = Pdf::loadView('pdf.surat-peminjaman', compact('peminjaman', 'template'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('surat-peminjaman-' . $peminjaman->nomor_surat_peminjaman . '.pdf');
    }
}
