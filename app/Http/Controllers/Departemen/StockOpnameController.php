<?php

namespace App\Http\Controllers\Departemen;

use App\Http\Controllers\Controller;
use App\Http\Traits\DepartemenHelper;
use App\Models\Aset;
use App\Models\DetailStockOpname;
use App\Models\FotoAset;
use App\Models\LogAktivitas;
use App\Models\RiwayatAset;
use App\Models\SesiStockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    use DepartemenHelper;

    public function index()
    {
        $idDept = $this->getDepartemenId();
        $sesi   = SesiStockOpname::where('id_departemen', $idDept)
            ->withCount('detail')
            ->orderByDesc('tanggal_mulai')
            ->paginate(10);

        return view('departemen.stock-opname.index', compact('sesi'));
    }

    public function create()
    {
        return view('departemen.stock-opname.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_sesi'     => 'required|string|max:100',
            'tanggal_mulai' => 'required|date',
        ]);

        $idDept = $this->getDepartemenId();

        // Pastikan tidak ada sesi yang sedang berjalan
        $sesiAktif = SesiStockOpname::where('id_departemen', $idDept)
            ->where('status', 'berjalan')->first();
        if ($sesiAktif) {
            return back()->with('error', 'Masih ada sesi stock opname yang sedang berjalan. Selesaikan terlebih dahulu.');
        }

        $sesi = SesiStockOpname::create([
            'id_departemen' => $idDept,
            'nama_sesi'     => $request->nama_sesi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'status'        => 'berjalan',
            'id_pembuat'    => Auth::id(),
        ]);

        return redirect()->route('departemen.stock-opname.show', $sesi->id_sesi)
            ->with('sukses', 'Sesi stock opname berhasil dibuat. Mulai scan aset.');
    }

    public function show(string $id)
    {
        $idDept = $this->getDepartemenId();
        $sesi   = SesiStockOpname::with(['detail.aset'])
            ->where('id_departemen', $idDept)
            ->findOrFail($id);

        // Ambil aset departemen yang belum di-scan dalam sesi ini
        $asetBelumScan = Aset::where('id_departemen_pemilik', $idDept)
            ->aktif()
            ->whereNotIn('id_aset', $sesi->detail->whereNotNull('id_aset')->pluck('id_aset'))
            ->count();

        return view('departemen.stock-opname.show', compact('sesi', 'asetBelumScan'));
    }

    public function edit(string $id) { return back(); }
    public function update(Request $request, string $id) { return back(); }
    public function destroy(string $id) { return back(); }

    /** Scan barcode / input kode aset */
    public function scan(Request $request, string $id)
    {
        $request->validate([
            'kode_aset'        => 'required|string',
            'kondisi_ditemukan'=> 'nullable|string|max:50',
            'catatan'          => 'nullable|string',
        ]);

        $idDept = $this->getDepartemenId();
        $sesi   = SesiStockOpname::where('id_departemen', $idDept)
            ->where('status', 'berjalan')
            ->findOrFail($id);

        $kode = trim($request->kode_aset);
        $aset = Aset::where('kode_aset', $kode)->first();

        DB::transaction(function () use ($request, $sesi, $aset, $kode, $idDept) {
            if (!$aset) {
                // Aset tidak terdaftar sama sekali
                DetailStockOpname::updateOrCreate(
                    ['id_sesi' => $sesi->id_sesi, 'id_aset' => null, 'catatan' => $kode],
                    [
                        'status_temuan'     => 'tidak_terdaftar',
                        'kondisi_ditemukan' => null,
                        'catatan'           => 'Kode tidak dikenal: ' . $kode,
                        'dipindai_pada'     => now(),
                    ]
                );
                return;
            }

            $statusTemuan = $aset->id_departemen_pemilik === $idDept ? 'ditemukan' : 'tidak_terdaftar';

            DetailStockOpname::updateOrCreate(
                ['id_sesi' => $sesi->id_sesi, 'id_aset' => $aset->id_aset],
                [
                    'status_temuan'     => $statusTemuan,
                    'kondisi_ditemukan' => $request->kondisi_ditemukan ?? ucfirst($aset->kondisi),
                    'catatan'           => $request->catatan,
                    'dipindai_pada'     => now(),
                ]
            );
        });

        if (request()->expectsJson()) {
            return response()->json([
                'status'  => 'ok',
                'aset'    => $aset ? ['nama' => $aset->nama_aset, 'kode' => $aset->kode_aset] : null,
                'temuan'  => $aset ? ($aset->id_departemen_pemilik === $idDept ? 'ditemukan' : 'tidak_terdaftar') : 'tidak_terdaftar',
            ]);
        }

        return back()->with('sukses', $aset ? 'Aset "' . $aset->nama_aset . '" berhasil discan.' : 'Kode tidak dikenali, dicatat sebagai tidak terdaftar.');
    }

    /** Selesaikan sesi opname */
    public function selesai(Request $request, string $id)
    {
        $idDept = $this->getDepartemenId();
        $sesi   = SesiStockOpname::where('id_departemen', $idDept)
            ->where('status', 'berjalan')
            ->findOrFail($id);

        DB::transaction(function () use ($sesi, $idDept) {
            // Tandai semua aset yang tidak ditemukan
            $asetDitemukan = $sesi->detail->whereNotNull('id_aset')->pluck('id_aset');
            $asetTidakDitemukan = Aset::where('id_departemen_pemilik', $idDept)
                ->aktif()
                ->whereNotIn('id_aset', $asetDitemukan)
                ->get();

            foreach ($asetTidakDitemukan as $aset) {
                DetailStockOpname::firstOrCreate(
                    ['id_sesi' => $sesi->id_sesi, 'id_aset' => $aset->id_aset],
                    [
                        'status_temuan' => 'tidak_ditemukan',
                        'dipindai_pada' => now(),
                    ]
                );

                RiwayatAset::create([
                    'id_aset'         => $aset->id_aset,
                    'jenis_aktivitas' => 'opname',
                    'keterangan'      => 'Tidak ditemukan saat stock opname: ' . $sesi->nama_sesi,
                    'id_referensi'    => $sesi->id_sesi,
                    'id_pengguna'     => Auth::id(),
                ]);
            }

            $sesi->update([
                'status'          => 'selesai',
                'tanggal_selesai' => now()->toDateString(),
            ]);

            LogAktivitas::create([
                'id_pengguna'  => Auth::id(),
                'aksi'         => 'ubah',
                'modul'        => 'sesi_stock_opname',
                'id_referensi' => $sesi->id_sesi,
                'alamat_ip'    => request()->ip(),
            ]);
        });

        return redirect()->route('departemen.stock-opname.laporan', $sesi->id_sesi)
            ->with('sukses', 'Sesi stock opname selesai. Berikut laporan hasilnya.');
    }

    /** Laporan hasil opname */
    public function laporan(string $id)
    {
        $idDept = $this->getDepartemenId();
        $sesi   = SesiStockOpname::with(['detail.aset.kategori', 'pembuat'])
            ->where('id_departemen', $idDept)
            ->findOrFail($id);

        $ditemukan       = $sesi->detail->where('status_temuan', 'ditemukan');
        $tidakDitemukan  = $sesi->detail->where('status_temuan', 'tidak_ditemukan');
        $tidakTerdaftar  = $sesi->detail->where('status_temuan', 'tidak_terdaftar');

        return view('departemen.stock-opname.laporan', compact('sesi', 'ditemukan', 'tidakDitemukan', 'tidakTerdaftar'));
    }
}



