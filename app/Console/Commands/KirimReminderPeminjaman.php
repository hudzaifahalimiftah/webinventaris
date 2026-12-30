<?php

namespace App\Console\Commands;

use App\Models\Notifikasi;
use App\Models\PeminjamanAset;
use Illuminate\Console\Command;

/**
 * Kirim notifikasi pengingat untuk peminjaman aset yang akan jatuh tempo.
 * Jalankan via Scheduler setiap hari pagi.
 *
 * Usage: php artisan notifikasi:reminder-peminjaman
 */
class KirimReminderPeminjaman extends Command
{
    protected $signature   = 'notifikasi:reminder-peminjaman {--hari=3 : Hari sebelum jatuh tempo}';
    protected $description = 'Kirim notifikasi pengingat jatuh tempo peminjaman ke departemen peminjam dan pemilik';

    public function handle(): int
    {
        $hariSebelum = (int) $this->option('hari');

        // Peminjaman yang jatuh tempo tepat N hari lagi atau sudah terlambat
        $peminjaman = PeminjamanAset::with(['aset', 'pengaju'])
            ->whereIn('status', ['dipinjam'])
            ->where('tanggal_rencana_kembali', '<=', now()->addDays($hariSebelum)->toDateString())
            ->get();

        $terkirim = 0;

        foreach ($peminjaman as $pinjam) {
            $sisaHari = now()->startOfDay()->diffInDays($pinjam->tanggal_rencana_kembali, false);
            $labelWaktu = $sisaHari < 0
                ? abs($sisaHari) . ' hari yang lalu (terlambat)'
                : ($sisaHari === 0 ? 'hari ini' : "dalam {$sisaHari} hari");

            $judul = $sisaHari < 0
                ? '⚠ Peminjaman Terlambat Dikembalikan'
                : '⏰ Pengingat: Peminjaman Segera Jatuh Tempo';

            $pesan = "Peminjaman aset \"{$pinjam->aset->nama_aset}\" harus dikembalikan {$labelWaktu}. "
                   . "No. Surat: {$pinjam->nomor_surat_peminjaman}";

            // Cegah duplikasi notifikasi hari yang sama
            $sudahAda = Notifikasi::where('id_pengguna', $pinjam->id_pengaju)
                ->where('jenis', 'peminjaman')
                ->where('tautan_terkait', route('departemen.peminjaman.show', $pinjam->id_peminjaman))
                ->whereDate('dibuat_pada', now()->toDateString())
                ->exists();

            if (!$sudahAda) {
                Notifikasi::create([
                    'id_pengguna'    => $pinjam->id_pengaju,
                    'judul'          => $judul,
                    'pesan'          => $pesan,
                    'jenis'          => 'peminjaman',
                    'tautan_terkait' => route('departemen.peminjaman.show', $pinjam->id_peminjaman),
                ]);
                $terkirim++;
            }
        }

        $this->info("Berhasil mengirim {$terkirim} notifikasi pengingat peminjaman.");
        return self::SUCCESS;
    }
}
