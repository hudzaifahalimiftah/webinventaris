<?php

namespace Database\Seeders;

use App\Models\Entitas;
use Illuminate\Database\Seeder;

class EntitasSeeder extends Seeder
{
    public function run(): void
    {
        $entitas = [
            // Direktorat Pendidikan
            [
                'kode_entitas'      => 'SAQ',
                'nama_entitas'      => 'Sekolah Alam Qurani Ar Rahman',
                'jenis_entitas'     => 'pendidikan',
                'induk_direktorat'  => 'Direktorat Pendidikan Ar Rahman',
                'alamat'            => 'Ar Rahman Islamic Center',
                'status_aktif'      => true,
            ],
            [
                'kode_entitas'      => 'PTDA',
                'nama_entitas'      => 'Pesantren Tahfidz dan Digital Ar Rahman',
                'jenis_entitas'     => 'pendidikan',
                'induk_direktorat'  => 'Direktorat Pendidikan Ar Rahman',
                'alamat'            => 'Ar Rahman Islamic Center',
                'status_aktif'      => true,
            ],
            [
                'kode_entitas'      => 'LPQA',
                'nama_entitas'      => 'Lembaga Pendidikan Al Quran Ar Rahman',
                'jenis_entitas'     => 'pendidikan',
                'induk_direktorat'  => 'Direktorat Pendidikan Ar Rahman',
                'alamat'            => 'Ar Rahman Islamic Center',
                'status_aktif'      => true,
            ],
            // Badan Usaha
            [
                'kode_entitas'      => 'AMW',
                'nama_entitas'      => 'PT Assalam Mitra Wisata (Travel Umroh)',
                'jenis_entitas'     => 'pt',
                'induk_direktorat'  => null,
                'alamat'            => 'Ar Rahman Islamic Center',
                'status_aktif'      => true,
            ],
            [
                'kode_entitas'      => 'PSF',
                'nama_entitas'      => 'PT PSF Medika',
                'jenis_entitas'     => 'pt',
                'induk_direktorat'  => null,
                'alamat'            => 'Ar Rahman Islamic Center',
                'status_aktif'      => true,
            ],
            [
                'kode_entitas'      => 'TPM',
                'nama_entitas'      => 'Toko Plastik 7 Menara',
                'jenis_entitas'     => 'toko',
                'induk_direktorat'  => null,
                'alamat'            => 'Ar Rahman Islamic Center',
                'status_aktif'      => true,
            ],
        ];

        foreach ($entitas as $data) {
            Entitas::firstOrCreate(['kode_entitas' => $data['kode_entitas']], $data);
        }
    }
}
