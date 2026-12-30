<?php

namespace App\Http\Controllers\Departemen;

use App\Http\Requests\StoreAsetRequest;
use App\Http\Requests\UpdateAsetRequest;
use App\Http\Traits\DepartemenHelper;
use App\Services\CacheService;
use App\Http\Controllers\Controller;
use App\Models\Aset;
use App\Models\FotoAset;
use App\Models\KategoriAset;
use App\Models\RiwayatAset;
use App\Models\Ruangan;
use App\Models\SumberAset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AsetController extends Controller
{
    use DepartemenHelper;

    public function index(Request $request)
    {
        $idDept     = $this->getDepartemenId();
        $departemen = \App\Models\Departemen::with('entitas')->findOrFail($idDept);

        $query = Aset::with(['kategori', 'ruangan.lantai.gedung', 'sumberAset'])
            ->where('id_departemen_pemilik', $idDept);

        // Filter
        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama_aset', 'like', "%{$cari}%")
                  ->orWhere('kode_aset', 'like', "%{$cari}%")
                  ->orWhere('merk', 'like', "%{$cari}%")
                  ->orWhere('nomor_seri', 'like', "%{$cari}%");
            });
        }
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        $aset     = $query->orderByDesc('dibuat_pada')->paginate(15)->withQueryString();
        $kategori = CacheService::kategoriAset($departemen->id_entitas);

        return view('departemen.aset.index', compact('aset', 'kategori', 'departemen'));
    }

    public function create()
    {
        $idDept     = $this->getDepartemenId();
        $departemen = \App\Models\Departemen::with('entitas')->findOrFail($idDept);

        $kategori   = CacheService::kategoriAset($departemen->id_entitas);
        $ruangan    = Ruangan::where('id_departemen', $idDept)->orderBy('nama_ruangan')->get();
        $sumberAset = CacheService::sumberAset();

        return view('departemen.aset.create', compact('kategori', 'ruangan', 'sumberAset', 'departemen'));
    }

    public function store(StoreAsetRequest $request)
    {        $idDept     = $this->getDepartemenId();
        $departemen = \App\Models\Departemen::with('entitas')->findOrFail($idDept);
        $jumlah     = max(1, (int) $request->input('jumlah_unit', 1));
        $kodeList   = [];

        DB::transaction(function () use ($request, $idDept, $departemen, $jumlah, &$kodeList) {
            for ($i = 0; $i < $jumlah; $i++) {
                $kodeAset = $this->generateKodeAset($departemen);

                $aset = Aset::create([
                    'kode_aset'              => $kodeAset,
                    'nama_aset'              => $request->nama_aset,
                    'id_kategori'            => $request->id_kategori,
                    'id_departemen_pemilik'  => $idDept,
                    'id_ruangan'             => $request->id_ruangan ?: null,
                    'merk'                   => $request->merk,
                    'nomor_seri'             => $jumlah === 1 ? $request->nomor_seri : null,
                    'tanggal_perolehan'      => $request->tanggal_perolehan,
                    'harga_perolehan'        => $request->harga_perolehan,
                    'id_sumber_aset'         => $request->id_sumber_aset ?: null,
                    'masa_manfaat_tahun'     => $request->masa_manfaat_tahun,
                    'nilai_residu'           => $request->nilai_residu,
                    'kondisi'                => $request->kondisi,
                    'status'                 => 'tersedia',
                    'keterangan'             => $request->keterangan,
                    'dibuat_oleh'            => Auth::id(),
                ]);

                // Upload foto hanya untuk unit pertama
                if ($i === 0 && $request->hasFile('foto')) {
                    foreach ($request->file('foto') as $file) {
                        $path = $file->store("aset/{$aset->id_aset}", 'public');
                        FotoAset::create([
                            'id_aset'    => $aset->id_aset,
                            'url_foto'   => $path,
                            'jenis_foto' => 'awal',
                        ]);
                    }
                }

                RiwayatAset::create([
                    'id_aset'         => $aset->id_aset,
                    'jenis_aktivitas' => 'input',
                    'keterangan'      => 'Aset baru ditambahkan' . ($jumlah > 1 ? " (bulk input {$jumlah} unit, unit ke-" . ($i + 1) . ')' : ''),
                    'id_pengguna'     => Auth::id(),
                ]);

                \App\Models\LogAktivitas::create([
                    'id_pengguna'      => Auth::id(),
                    'aksi'             => 'tambah',
                    'modul'            => 'aset',
                    'id_referensi'     => $aset->id_aset,
                    'detail_perubahan' => json_encode(['nama_aset' => $aset->nama_aset, 'kode_aset' => $aset->kode_aset]),
                    'alamat_ip'        => request()->ip(),
                ]);

                $kodeList[] = $kodeAset;
            }
        });

        // Jika bulk input, redirect ke halaman konfirmasi
        if ($jumlah > 1) {
            session(['bulk_aset_kode' => $kodeList, 'bulk_aset_nama' => $request->nama_aset]);
            return redirect()->route('departemen.aset.bulk-konfirmasi')
                ->with('sukses', "{$jumlah} unit aset berhasil ditambahkan.");
        }

        return redirect()->route('departemen.aset.index')
            ->with('sukses', 'Aset berhasil ditambahkan. Kode: ' . $kodeList[0]);
    }

    public function bulkKonfirmasi()
    {
        $kodeList = session('bulk_aset_kode', []);
        $namaAset = session('bulk_aset_nama', '');

        if (empty($kodeList)) {
            return redirect()->route('departemen.aset.index');
        }

        // Ambil data aset berdasarkan kode untuk tampil di konfirmasi
        $asetList = Aset::whereIn('kode_aset', $kodeList)
            ->orderBy('kode_aset')
            ->get();

        return view('departemen.aset.bulk-konfirmasi', compact('asetList', 'namaAset'));
    }

    public function show(string $id)
    {
        $idDept = $this->getDepartemenId();
        $aset   = Aset::with([
                'kategori', 'ruangan.lantai.gedung', 'sumberAset',
                'departemenPemilik.entitas', 'foto', 'dibuatOleh',
                'riwayat.pengguna',
                'pengajuanPerbaikan' => fn($q) => $q->latest('tanggal_pengajuan')->limit(3),
                'jadwalMaintenance',
            ])
            ->where('id_departemen_pemilik', $idDept)
            ->findOrFail($id);

        // Generate QR
        $qrCode = QrCode::format('svg')->size(150)->generate($aset->kode_aset);

        return view('departemen.aset.show', compact('aset', 'qrCode'));
    }

    public function edit(string $id)
    {
        $idDept     = $this->getDepartemenId();
        $aset       = Aset::where('id_departemen_pemilik', $idDept)->findOrFail($id);
        $departemen = \App\Models\Departemen::with('entitas')->findOrFail($idDept);

        $kategori   = CacheService::kategoriAset($departemen->id_entitas);
        $ruangan    = Ruangan::where('id_departemen', $idDept)->orderBy('nama_ruangan')->get();
        $sumberAset = CacheService::sumberAset();

        return view('departemen.aset.edit', compact('aset', 'kategori', 'ruangan', 'sumberAset', 'departemen'));
    }

    public function update(UpdateAsetRequest $request, string $id)
    {        $idDept = $this->getDepartemenId();
        $aset   = Aset::where('id_departemen_pemilik', $idDept)->findOrFail($id);

        // Jangan izinkan edit aset yang sudah dihapuskan
        if ($aset->status === 'dihapuskan') {
            return back()->with('error', 'Aset yang sudah dihapuskan tidak dapat diedit.');
        }

        $before = $aset->toArray();

        DB::transaction(function () use ($request, $aset, $before) {
            $aset->update([
                'nama_aset'           => $request->nama_aset,
                'id_kategori'         => $request->id_kategori,
                'id_ruangan'          => $request->id_ruangan ?: null,
                'merk'                => $request->merk,
                'nomor_seri'          => $request->nomor_seri,
                'tanggal_perolehan'   => $request->tanggal_perolehan,
                'harga_perolehan'     => $request->harga_perolehan,
                'id_sumber_aset'      => $request->id_sumber_aset ?: null,
                'masa_manfaat_tahun'  => $request->masa_manfaat_tahun,
                'nilai_residu'        => $request->nilai_residu,
                'kondisi'             => $request->kondisi,
                'keterangan'          => $request->keterangan,
            ]);

            // Upload foto baru
            if ($request->hasFile('foto')) {
                foreach ($request->file('foto') as $file) {
                    $path = $file->store("aset/{$aset->id_aset}", 'public');
                    FotoAset::create([
                        'id_aset'    => $aset->id_aset,
                        'url_foto'   => $path,
                        'jenis_foto' => 'awal',
                    ]);
                }
            }

            RiwayatAset::create([
                'id_aset'         => $aset->id_aset,
                'jenis_aktivitas' => 'edit',
                'keterangan'      => 'Data aset diperbarui.',
                'id_pengguna'     => Auth::id(),
            ]);

            \App\Models\LogAktivitas::create([
                'id_pengguna'      => Auth::id(),
                'aksi'             => 'ubah',
                'modul'            => 'aset',
                'id_referensi'     => $aset->id_aset,
                'detail_perubahan' => json_encode(['before' => $before, 'after' => $aset->fresh()->toArray()]),
                'alamat_ip'        => request()->ip(),
            ]);
        });

        return redirect()->route('departemen.aset.show', $aset->id_aset)
            ->with('sukses', 'Data aset berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        // Aset tidak boleh hard delete, arahkan ke modul penghapusan
        return back()->with('error', 'Untuk menghapus aset, silakan ajukan melalui modul Penghapusan Aset.');
    }

    public function qrcode(string $id)
    {
        $idDept = $this->getDepartemenId();
        $aset   = Aset::with('departemenPemilik.entitas')
            ->where('id_departemen_pemilik', $idDept)
            ->findOrFail($id);

        $qrCode = QrCode::format('svg')->size(200)->generate($aset->kode_aset);

        return view('departemen.aset.qrcode', compact('aset', 'qrCode'));
    }

    public function riwayat(string $id)
    {
        $idDept  = $this->getDepartemenId();
        $aset    = Aset::where('id_departemen_pemilik', $idDept)->findOrFail($id);
        $riwayat = RiwayatAset::with('pengguna')
            ->where('id_aset', $id)
            ->orderByDesc('dibuat_pada')
            ->paginate(20);

        return view('departemen.aset.riwayat', compact('aset', 'riwayat'));
    }

    public function hapusFoto(string $foto)
    {
        $idDept = $this->getDepartemenId();
        $fotoModel = FotoAset::findOrFail($foto);

        // Pastikan foto milik aset milik departemen ini
        $aset = Aset::where('id_departemen_pemilik', $idDept)->where('id_aset', $fotoModel->id_aset)->firstOrFail();

        Storage::disk('public')->delete($fotoModel->url_foto);
        $fotoModel->delete();

        return back()->with('sukses', 'Foto berhasil dihapus.');
    }

    // ─── Helper: auto-generate kode aset ───────────────────────────────────────
    private function generateKodeAset(\App\Models\Departemen $departemen): string
    {
        $kodeEntitas = $departemen->entitas->kode_entitas ?? 'XX';
        $kodeDept    = $departemen->kode_departemen;
        $tahun       = date('Y');
        $prefix      = "{$kodeEntitas}-{$kodeDept}-{$tahun}-";

        // Cari nomor urut terakhir untuk prefix ini
        $last = Aset::where('kode_aset', 'like', "{$prefix}%")
            ->orderByDesc('kode_aset')
            ->value('kode_aset');

        $urutan = 1;
        if ($last) {
            $parts  = explode('-', $last);
            $urutan = (int) end($parts) + 1;
        }

        return $prefix . str_pad($urutan, 4, '0', STR_PAD_LEFT);
    }
}
