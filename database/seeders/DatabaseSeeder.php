<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal untuk fresh install / production.
     *
     * Isi:
     *   - EntitasSeeder    : 6 entitas tetap organisasi Ar Rahman
     *   - MasterDataSeeder : kategori aset, sumber dana, dll
     *   - AdminSupportSeeder : 1 akun Admin Support (superadmin)
     *
     * Departemen TIDAK di-seed di sini.
     * Admin Support membuat departemen satu per satu lewat fitur Tambah Departemen.
     *
     * Untuk data demo/testing, jalankan manual:
     *   php artisan db:seed --class=DemoDepartemenSeeder
     */
    public function run(): void
    {
        $this->call([
            EntitasSeeder::class,
            MasterDataSeeder::class,
            AdminSupportSeeder::class,
        ]);
    }
}
