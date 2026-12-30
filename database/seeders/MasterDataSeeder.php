<?php

namespace Database\Seeders;

use App\Models\KategoriAset;
use App\Models\SumberAset;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Sumber Aset
        $sumberAset = [
            'Pembelian',
            'Hibah / Donasi',
            'Wakaf',
            'Bantuan Pemerintah',
            'Lainnya',
        ];

        foreach ($sumberAset as $nama) {
            SumberAset::firstOrCreate(['nama_sumber_aset' => $nama]);
        }

        // Kategori Aset Umum (id_entitas = null → berlaku untuk semua entitas)
        $kategoriUmum = [
            'Elektronik',
            'Furnitur',
            'Kendaraan',
            'Peralatan Kantor',
            'Peralatan Kebersihan',
            'Peralatan Dapur',
            'Perlengkapan Keamanan',
            'Infrastruktur',
        ];

        foreach ($kategoriUmum as $nama) {
            KategoriAset::firstOrCreate(
                ['nama_kategori' => $nama, 'id_entitas' => null]
            );
        }

        // Kategori khusus untuk entitas pendidikan
        $kategoriPendidikan = [
            'Kitab / Mushaf',
            'Alat Peraga Pendidikan',
            'Alat Tahfidz',
            'Peralatan Laboratorium',
            'Buku Perpustakaan',
        ];

        // Ambil semua entitas pendidikan
        $entitasPendidikan = \App\Models\Entitas::where('jenis_entitas', 'pendidikan')->get();
        foreach ($entitasPendidikan as $entitas) {
            foreach ($kategoriPendidikan as $nama) {
                KategoriAset::firstOrCreate([
                    'nama_kategori' => $nama,
                    'id_entitas'    => $entitas->id_entitas,
                ]);
            }
        }

        // Kategori khusus Travel Umroh
        $entitasAmw = \App\Models\Entitas::where('kode_entitas', 'AMW')->first();
        if ($entitasAmw) {
            $kategoriTravel = ['Perlengkapan Jamaah', 'Peralatan Tour', 'Dokumen Perjalanan'];
            foreach ($kategoriTravel as $nama) {
                KategoriAset::firstOrCreate([
                    'nama_kategori' => $nama,
                    'id_entitas'    => $entitasAmw->id_entitas,
                ]);
            }
        }
    }
}
