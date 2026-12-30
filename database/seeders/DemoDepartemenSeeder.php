<?php

namespace Database\Seeders;

use App\Models\Departemen;
use App\Models\Entitas;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDepartemenSeeder extends Seeder
{
    /**
     * Data demo untuk keperluan testing / presentasi lokal.
     *
     * ⚠ JANGAN jalankan di produksi.
     * Jalankan manual saat diperlukan:
     *   php artisan db:seed --class=DemoDepartemenSeeder
     *
     * Seeder ini membuat departemen contoh untuk beberapa entitas
     * beserta 1 akun admin_departemen per departemen.
     * Semua password demo: "password" (ubah sebelum presentasi jika perlu)
     */
    public function run(): void
    {
        $struktur = [
            'SAQ' => [
                'SAQ-TU'      => 'Tata Usaha',
                'SAQ-SARPRAS' => 'Sarana Prasarana',
                'SAQ-KEU'     => 'Keuangan',
            ],
            'PTDA' => [
                'PTDA-TU'     => 'Tata Usaha',
                'PTDA-SARPRAS'=> 'Sarana Prasarana',
            ],
            'AMW' => [
                'AMW-OPS'     => 'Operasional',
                'AMW-KEU'     => 'Keuangan',
            ],
        ];

        foreach ($struktur as $kodeEntitas => $departemenList) {
            $entitas = Entitas::where('kode_entitas', $kodeEntitas)->first();
            if (! $entitas) {
                $this->command->warn("Entitas {$kodeEntitas} tidak ditemukan, dilewati.");
                continue;
            }

            foreach ($departemenList as $kodeDept => $namaDept) {
                $departemen = Departemen::firstOrCreate(
                    ['kode_departemen' => $kodeDept],
                    [
                        'id_entitas'      => $entitas->id_entitas,
                        'nama_departemen' => $namaDept,
                        'status_aktif'    => true,
                    ]
                );

                // Buat akun admin jika departemen belum punya
                $sudahPunyaAdmin = Pengguna::where('peran', 'admin_departemen')
                    ->where('id_departemen', $departemen->id_departemen)
                    ->exists();

                if (! $sudahPunyaAdmin) {
                    $username = 'admin.' . strtolower(str_replace('-', '.', $kodeDept));
                    Pengguna::create([
                        'nama_lengkap'        => 'Admin ' . $namaDept . ' (' . $kodeEntitas . ')',
                        'username'            => $username,
                        'email'               => null,
                        'email_terverifikasi' => false,
                        'kata_sandi_hash'     => Hash::make('password'),
                        'peran'               => 'admin_departemen',
                        'id_departemen'       => $departemen->id_departemen,
                        'status_aktif'        => true,
                    ]);

                    $this->command->line("  + Dibuat: {$kodeDept} → username: {$username}");
                } else {
                    $this->command->line("  ~ Skip:   {$kodeDept} (sudah punya admin)");
                }
            }
        }

        $this->command->info('Demo departemen selesai. Password semua akun: "password"');
    }
}
