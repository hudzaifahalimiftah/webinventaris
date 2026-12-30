<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aset;
use App\Models\LogAktivitas;
use App\Models\MutasiAset;
use App\Models\Notifikasi;
use App\Models\PengajuanPerbaikan;
use App\Models\PenghapusanAset;
use App\Models\RiwayatAset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VerifikasiController extends Controller
{
    // ─── PERBAIKAN ────────────────────────────────────────────────────────────

    public function perbaikan(Request $request)
    {
        $query = PengajuanPerbaikan::with(['aset.departemenPemilik.entitas', 'pengaju', 'departemenPengaju.entitas']);

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('entitas')) {
            $query->whereHas('departemenPengaju.entitas', fn($q) => $q->where('id_entitas', $request->entitas));
        }

        $perbaikan = $query->orderByDesc('tanggal_pengajuan')->paginate(20)->withQueryString();
        $entitas   = \App\Models\Entitas::aktif()->get();

        return view('admin.verifikasi.perbaikan', compact('perbaikan', 'entitas'));
    }

    public function setujuiPerbaikan(Request $request, string $id)
    {
        $perbaikan = PengajuanPerbaikan::whereIn('status', ['diajukan'])->findOrFail($id);

        DB::transaction(function () use ($request, $perbaikan) {
            $perbaikan->update([
                'status'             => 'diverifikasi',
                'id_verifikator'     => Auth::id(),
                'tanggal_verifikasi' => now(),
                'catatan_verifikasi' => $request->catatan,
            ]);

            $perbaikan->aset->update(['status' => 'dalam_perbaikan']);

            Notifikasi::create([
                'id_pengguna'    => $perbaikan->id_pengaju,
                'judul'          => 'Pengajuan Perbaikan Disetujui',
                'pesan'          => 'Pengajuan perbaikan aset "' . $perbaikan->aset->nama_aset . '" telah disetujui.',
                'jenis'          => 'perbaikan',
                'tautan_terkait' => route('departemen.perbaikan.show', $perbaikan->id_pengajuan),
            ]);

            $this->log('setujui', 'pengajuan_perbaikan', $perbaikan->id_pengajuan);
        });

        return back()->with('sukses', 'Pengajuan perbaikan disetujui.');
    }

    public function tolakPerbaikan(Request $request, string $id)
    {
        $request->validate(['catatan' => 'required|string|min:5']);
        $perbaikan = PengajuanPerbaikan::whereIn('status', ['diajukan'])->findOrFail($id);

        $perbaikan->update([
            'status'             => 'ditolak',
            'id_verifikator'     => Auth::id(),
            'tanggal_verifikasi' => now(),
            'catatan_verifikasi' => $request->catatan,
        ]);

        Notifikasi::create([
            'id_pengguna'    => $perbaikan->id_pengaju,
            'judul'          => 'Pengajuan Perbaikan Ditolak',
            'pesan'          => 'Pengajuan perbaikan "' . $perbaikan->aset->nama_aset . '" ditolak. Alasan: ' . $request->catatan,
            'jenis'          => 'perbaikan',
            'tautan_terkait' => route('departemen.perbaikan.show', $perbaikan->id_pengajuan),
        ]);

        $this->log('tolak', 'pengajuan_perbaikan', $perbaikan->id_pengajuan);

        return back()->with('sukses', 'Pengajuan perbaikan ditolak.');
    }

    public function selesaikanPerbaikan(Request $request, string $id)
    {
        $request->validate([
            'vendor_teknisi' => 'nullable|string|max:150',
            'biaya_aktual'   => 'nullable|numeric|min:0',
        ]);

        $perbaikan = PengajuanPerbaikan::where('status', 'diverifikasi')->findOrFail($id);

        DB::transaction(function () use ($request, $perbaikan) {
            $perbaikan->update([
                'status'          => 'selesai',
                'vendor_teknisi'  => $request->vendor_teknisi,
                'biaya_aktual'    => $request->biaya_aktual,
                'tanggal_selesai' => now(),
            ]);

            $perbaikan->aset->update([
                'status'  => 'tersedia',
                'kondisi' => 'baik',
            ]);

            RiwayatAset::create([
                'id_aset'         => $perbaikan->id_aset,
                'jenis_aktivitas' => 'perbaikan',
                'keterangan'      => 'Perbaikan selesai. Vendor: ' . ($request->vendor_teknisi ?? '-'),
                'id_referensi'    => $perbaikan->id_pengajuan,
                'id_pengguna'     => Auth::id(),
            ]);

            Notifikasi::create([
                'id_pengguna'    => $perbaikan->id_pengaju,
                'judul'          => 'Perbaikan Selesai',
                'pesan'          => 'Perbaikan aset "' . $perbaikan->aset->nama_aset . '" telah selesai.',
                'jenis'          => 'perbaikan',
                'tautan_terkait' => route('departemen.perbaikan.show', $perbaikan->id_pengajuan),
            ]);

            $this->log('ubah', 'pengajuan_perbaikan', $perbaikan->id_pengajuan);
        });

        return back()->with('sukses', 'Perbaikan ditandai selesai.');
    }

    // ─── MUTASI ───────────────────────────────────────────────────────────────

    public function mutasi(Request $request)
    {
        $query = MutasiAset::with(['aset', 'departemenAsal.entitas', 'departemenTujuan.entitas', 'pengaju']);

        if ($request->filled('status')) $query->where('status', $request->status);

        $mutasi  = $query->orderByDesc('tanggal_pengajuan')->paginate(20)->withQueryString();
        $entitas = \App\Models\Entitas::aktif()->get();

        return view('admin.verifikasi.mutasi', compact('mutasi', 'entitas'));
    }

    public function setujuiMutasi(Request $request, string $id)
    {
        $mutasi = MutasiAset::where('status', 'diajukan')->findOrFail($id);

        DB::transaction(function () use ($mutasi) {
            $mutasi->update([
                'status'              => 'disetujui',
                'id_penyetuju'        => Auth::id(),
                'tanggal_persetujuan' => now(),
            ]);

            // Pindah kepemilikan aset
            $mutasi->aset->update([
                'id_departemen_pemilik' => $mutasi->id_departemen_tujuan,
            ]);

            RiwayatAset::create([
                'id_aset'         => $mutasi->id_aset,
                'jenis_aktivitas' => 'mutasi',
                'keterangan'      => 'Mutasi disetujui. Kepemilikan berpindah ke ' . $mutasi->departemenTujuan->nama_departemen,
                'id_referensi'    => $mutasi->id_mutasi,
                'id_pengguna'     => Auth::id(),
            ]);

            Notifikasi::create([
                'id_pengguna'    => $mutasi->id_pengaju,
                'judul'          => 'Mutasi Aset Disetujui',
                'pesan'          => 'Mutasi aset "' . $mutasi->aset->nama_aset . '" telah disetujui.',
                'jenis'          => 'mutasi',
                'tautan_terkait' => route('departemen.mutasi.show', $mutasi->id_mutasi),
            ]);

            $this->log('setujui', 'mutasi_aset', $mutasi->id_mutasi);
        });

        return back()->with('sukses', 'Mutasi aset disetujui. Kepemilikan sudah berpindah.');
    }

    public function tolakMutasi(Request $request, string $id)
    {
        $request->validate(['catatan' => 'required|string|min:5']);
        $mutasi = MutasiAset::where('status', 'diajukan')->findOrFail($id);

        $mutasi->update([
            'status'              => 'ditolak',
            'id_penyetuju'        => Auth::id(),
            'tanggal_persetujuan' => now(),
        ]);

        Notifikasi::create([
            'id_pengguna'    => $mutasi->id_pengaju,
            'judul'          => 'Mutasi Aset Ditolak',
            'pesan'          => 'Mutasi aset "' . $mutasi->aset->nama_aset . '" ditolak. Alasan: ' . $request->catatan,
            'jenis'          => 'mutasi',
            'tautan_terkait' => route('departemen.mutasi.show', $mutasi->id_mutasi),
        ]);

        $this->log('tolak', 'mutasi_aset', $mutasi->id_mutasi);

        return back()->with('sukses', 'Mutasi aset ditolak.');
    }

    // ─── PENGHAPUSAN ──────────────────────────────────────────────────────────

    public function penghapusan(Request $request)
    {
        $query = PenghapusanAset::with(['aset.departemenPemilik.entitas', 'pengaju']);

        if ($request->filled('status')) $query->where('status', $request->status);

        $penghapusan = $query->orderByDesc('tanggal_pengajuan')->paginate(20)->withQueryString();

        return view('admin.verifikasi.penghapusan', compact('penghapusan'));
    }

    public function setujuiPenghapusan(Request $request, string $id)
    {
        $penghapusan = PenghapusanAset::where('status', 'diajukan')->findOrFail($id);

        DB::transaction(function () use ($penghapusan) {
            $penghapusan->update([
                'status'              => 'disetujui',
                'id_penyetuju'        => Auth::id(),
                'tanggal_persetujuan' => now(),
            ]);

            // Soft-delete: ubah status jadi dihapuskan (tidak hard delete)
            $penghapusan->aset->update(['status' => 'dihapuskan']);

            RiwayatAset::create([
                'id_aset'         => $penghapusan->id_aset,
                'jenis_aktivitas' => 'penghapusan',
                'keterangan'      => 'Penghapusan disetujui. Aset berstatus dihapuskan.',
                'id_referensi'    => $penghapusan->id_penghapusan,
                'id_pengguna'     => Auth::id(),
            ]);

            Notifikasi::create([
                'id_pengguna'    => $penghapusan->id_pengaju,
                'judul'          => 'Penghapusan Aset Disetujui',
                'pesan'          => 'Penghapusan aset "' . $penghapusan->aset->nama_aset . '" telah disetujui.',
                'jenis'          => 'penghapusan',
                'tautan_terkait' => route('departemen.penghapusan.show', $penghapusan->id_penghapusan),
            ]);

            $this->log('setujui', 'penghapusan_aset', $penghapusan->id_penghapusan);
        });

        return back()->with('sukses', 'Penghapusan aset disetujui.');
    }

    public function tolakPenghapusan(Request $request, string $id)
    {
        $request->validate(['catatan' => 'required|string|min:5']);
        $penghapusan = PenghapusanAset::where('status', 'diajukan')->findOrFail($id);

        $penghapusan->update([
            'status'              => 'ditolak',
            'id_penyetuju'        => Auth::id(),
            'tanggal_persetujuan' => now(),
        ]);

        Notifikasi::create([
            'id_pengguna'    => $penghapusan->id_pengaju,
            'judul'          => 'Penghapusan Aset Ditolak',
            'pesan'          => 'Penghapusan aset "' . $penghapusan->aset->nama_aset . '" ditolak. Alasan: ' . $request->catatan,
            'jenis'          => 'penghapusan',
            'tautan_terkait' => route('departemen.penghapusan.show', $penghapusan->id_penghapusan),
        ]);

        $this->log('tolak', 'penghapusan_aset', $penghapusan->id_penghapusan);

        return back()->with('sukses', 'Penghapusan aset ditolak.');
    }

    // ─── Helper ───────────────────────────────────────────────────────────────

    private function log(string $aksi, string $modul, string $idRef): void
    {
        LogAktivitas::create([
            'id_pengguna'  => Auth::id(),
            'aksi'         => $aksi,
            'modul'        => $modul,
            'id_referensi' => $idRef,
            'alamat_ip'    => request()->ip(),
        ]);
    }
}
