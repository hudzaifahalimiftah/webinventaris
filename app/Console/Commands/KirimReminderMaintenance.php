<?php

namespace App\Console\Commands;

use App\Models\JadwalMaintenance;
use App\Models\Notifikasi;
use App\Models\Pengguna;
use Illuminate\Console\Command;

/**
 * Kirim notifikasi reminder maintenance yang jatuh tempo dalam N hari ke depan.
 * Jalankan via Scheduler (setiap hari pagi).
 *
 * Usage: php artisan notifikasi:reminder-maintenance
 */
class KirimReminderMaintenance extends Command
{
    protected $signature   = 'notifikasi:reminder-maintenance {--hari=7 : Jangkauan hari ke depan}';
    protected $description = 'Kirim notifikasi ke admin departemen untuk jadwal maintenance yang akan jatuh tempo';

    public function handle(): int
    {
        $hariKedepan = (int) $this->option('hari');

        $jadwalJatuhTempo = JadwalMaintenance::with(['aset.departemenPemilik'])
            ->where('status_aktif', true)
            ->whereBetween('tanggal_berikutnya', [
                now()->toDateString(),
                now()->addDays($hariKedepan)->toDateString(),
            ])
            ->get();

        if ($jadwalJatuhTempo->isEmpty()) {
            $this->info("Tidak ada jadwal maintenance yang jatuh tempo dalam {$hariKedepan} hari ke depan.");
            return self::SUCCESS;
        }

        $terkirim = 0;

        foreach ($jadwalJatuhTempo as $jadwal) {
            $aset      = $jadwal->aset;
            $idDept    = $aset->id_departemen_pemilik ?? null;

            if (!$idDept) {
                continue;
            }

            // Cari admin aktif di departemen pemilik aset
            $admins = Pengguna::where('id_departemen', $idDept)
                ->where('status_aktif', true)
                ->get();

            foreach ($admins as $admin) {
                // Cegah duplikasi: cek apakah notifikasi untuk jadwal ini hari ini sudah ada
                $sudahAda = Notifikasi::where('id_pengguna', $admin->id_pengguna)
                    ->where('jenis', 'maintenance')
                    ->where('tautan_terkait', 'like', "%{$jadwal->id_jadwal}%")
                    ->whereDate('dibuat_pada', now()->toDateString())
                    ->exists();

                if ($sudahAda) {
                    continue;
                }

                $sisaHari = now()->startOfDay()->diffInDays($jadwal->tanggal_berikutnya);
                $labelHari = $sisaHari === 0 ? 'hari ini' : "dalam {$sisaHari} hari";

                Notifikasi::create([
                    'id_pengguna'    => $admin->id_pengguna,
                    'judul'          => 'Jadwal Maintenance Jatuh Tempo',
                    'pesan'          => "Jadwal maintenance \"{$jadwal->jenis_maintenance}\" untuk aset \"{$aset->nama_aset}\" jatuh tempo {$labelHari}.",
                    'jenis'          => 'maintenance',
                    'tautan_terkait' => route('departemen.maintenance.show', $jadwal->id_jadwal),
                ]);

                $terkirim++;
            }
        }

        $this->info("Berhasil mengirim {$terkirim} notifikasi maintenance.");
        return self::SUCCESS;
    }
}
