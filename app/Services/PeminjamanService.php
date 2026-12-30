<?php

namespace App\Services;

use App\Models\Aset;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\PeminjamanAset;
use App\Models\Pengguna;
use App\Models\RiwayatAset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Logika bisnis peminjaman aset.
 * Controller hanya menjadi jembatan request → service → response.
 */
class PeminjamanService
{
    /**
     * Buat pengajuan peminjaman baru (consumer model: dept login = peminjam).
     *
     * @param string $idAset     UUID aset yang ingin dipinjam
     * @param string $idDept     UUID departemen peminjam (yang login)
     * @param array  $data       [tanggal_pinjam, tanggal_rencana_kembali, catatan]
     * @return PeminjamanAset
     */
    public function ajukan(string $idAset, string $idDept, array $data): PeminjamanAset
    {
        $aset = Aset::where('id_departemen_pemilik', '!=', $idDept)
            ->where('status', 'tersedia')
            ->findOrFail($idAset);

        return DB::transaction(function () use ($aset, $idDept, $data) {
            $peminjaman = PeminjamanAset::create([
                'id_aset'                 => $aset->id_aset,
                'id_departemen_peminjam'  => $idDept,
                'id_departemen_pemilik'   => $aset->id_departemen_pemilik,
                'nomor_surat_peminjaman'  => $this->generateNomor(),
                'tanggal_pinjam'          => $data['tanggal_pinjam'],
                'tanggal_rencana_kembali' => $data['tanggal_rencana_kembali'],
                'kondisi_saat_pinjam'     => $aset->kondisi,
                'status'                  => 'diajukan',
                'id_pengaju'              => Auth::id(),
                'catatan'                 => $data['catatan'] ?? null,
            ]);

            $this->notifikasiPemilik($peminjaman, $aset);
            $this->catatRiwayat($aset->id_aset, $peminjaman->id_peminjaman, 'Pengajuan peminjaman oleh ' . Auth::user()->departemen->nama_departemen);
            $this->catatLog('tambah', $peminjaman->id_peminjaman, ['aset' => $aset->nama_aset, 'nomor_surat' => $peminjaman->nomor_surat_peminjaman]);

            return $peminjaman;
        });
    }

    /**
     * Setujui peminjaman oleh departemen pemilik.
     */
    public function setujui(PeminjamanAset $peminjaman): void
    {
        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update([
                'status'       => 'dipinjam',
                'id_penyetuju' => Auth::id(),
            ]);

            $peminjaman->aset->update(['status' => 'dipinjam']);

            $this->catatRiwayat($peminjaman->id_aset, $peminjaman->id_peminjaman, 'Peminjaman disetujui oleh ' . Auth::user()->nama_lengkap);

            Notifikasi::create([
                'id_pengguna'    => $peminjaman->id_pengaju,
                'judul'          => 'Peminjaman Disetujui',
                'pesan'          => 'Pengajuan peminjaman aset "' . $peminjaman->aset->nama_aset . '" telah disetujui.',
                'jenis'          => 'peminjaman',
                'tautan_terkait' => route('departemen.peminjaman.show', $peminjaman->id_peminjaman),
            ]);
        });
    }

    /**
     * Tolak peminjaman oleh departemen pemilik.
     */
    public function tolak(PeminjamanAset $peminjaman, ?string $alasan): void
    {
        $peminjaman->update([
            'status'       => 'ditolak',
            'id_penyetuju' => Auth::id(),
            'catatan'      => $alasan ?? $peminjaman->catatan,
        ]);

        Notifikasi::create([
            'id_pengguna'    => $peminjaman->id_pengaju,
            'judul'          => 'Peminjaman Ditolak',
            'pesan'          => 'Pengajuan peminjaman aset "' . $peminjaman->aset->nama_aset . '" ditolak oleh pemilik.',
            'jenis'          => 'peminjaman',
            'tautan_terkait' => route('departemen.peminjaman.show', $peminjaman->id_peminjaman),
        ]);
    }

    /**
     * Kembalikan aset yang sedang dipinjam.
     */
    public function kembalikan(PeminjamanAset $peminjaman, string $kondisiKembali): void
    {
        DB::transaction(function () use ($peminjaman, $kondisiKembali) {
            $peminjaman->update([
                'status'                 => 'dikembalikan',
                'tanggal_kembali_aktual' => now()->toDateString(),
                'kondisi_saat_kembali'   => $kondisiKembali,
            ]);

            $peminjaman->aset->update(['status' => 'tersedia']);

            $this->catatRiwayat($peminjaman->id_aset, $peminjaman->id_peminjaman, 'Aset dikembalikan. Kondisi: ' . $kondisiKembali);

            Notifikasi::create([
                'id_pengguna'    => $peminjaman->id_pengaju,
                'judul'          => 'Aset Dikembalikan',
                'pesan'          => 'Aset "' . $peminjaman->aset->nama_aset . '" telah dikembalikan.',
                'jenis'          => 'peminjaman',
                'tautan_terkait' => route('departemen.peminjaman.show', $peminjaman->id_peminjaman),
            ]);
        });
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    private function notifikasiPemilik(PeminjamanAset $peminjaman, Aset $aset): void
    {
        $admin = Pengguna::where('id_departemen', $aset->id_departemen_pemilik)
            ->where('status_aktif', true)
            ->first();

        if ($admin) {
            Notifikasi::create([
                'id_pengguna'    => $admin->id_pengguna,
                'judul'          => 'Permintaan Peminjaman Aset',
                'pesan'          => 'Departemen ' . Auth::user()->departemen->nama_departemen
                                   . ' mengajukan peminjaman aset "' . $aset->nama_aset . '".',
                'jenis'          => 'peminjaman',
                'tautan_terkait' => route('departemen.peminjaman.show', $peminjaman->id_peminjaman),
            ]);
        }
    }

    private function catatRiwayat(string $idAset, string $idRef, string $keterangan): void
    {
        RiwayatAset::create([
            'id_aset'         => $idAset,
            'jenis_aktivitas' => 'peminjaman',
            'keterangan'      => $keterangan,
            'id_referensi'    => $idRef,
            'id_pengguna'     => Auth::id(),
        ]);
    }

    private function catatLog(string $aksi, string $idRef, array $detail): void
    {
        LogAktivitas::create([
            'id_pengguna'      => Auth::id(),
            'aksi'             => $aksi,
            'modul'            => 'peminjaman_aset',
            'id_referensi'     => $idRef,
            'detail_perubahan' => json_encode($detail),
            'alamat_ip'        => request()->ip(),
        ]);
    }

    private function generateNomor(): string
    {
        $tahun  = date('Y');
        $bulan  = date('m');
        $urutan = PeminjamanAset::whereYear('tanggal_pinjam', $tahun)->count() + 1;
        return 'PINJAM/' . $tahun . '/' . $bulan . '/' . str_pad($urutan, 4, '0', STR_PAD_LEFT);
    }
}
