<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSupportSeeder extends Seeder
{
    /**
     * Buat 1 akun Admin Support untuk login pertama kali.
     * Username default: admin.support
     * Password default: password  ← ganti segera setelah pertama kali login!
     */
    public function run(): void
    {
        Pengguna::firstOrCreate(
            ['username' => 'admin.support'],
            [
                'nama_lengkap'        => 'Admin Support Pusat',
                'username'            => 'admin.support',
                'email'               => null,
                'email_terverifikasi' => false,
                'kata_sandi_hash'     => Hash::make('password'),
                'peran'               => 'admin_support',
                'id_departemen'       => null,
                'status_aktif'        => true,
            ]
        );
    }
}
