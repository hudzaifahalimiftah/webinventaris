<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * ResetDataSeeder
 *
 * Kosongkan semua data lalu isi ulang dengan:
 *   - 1 lembaga : Ar-Rahman Islamic Center
 *   - 1 gedung + 2 lantai + 4 ruangan
 *   - 2 departemen: Pesantren Tahfizh & Digital / PT Assalam Mitra Wisata
 *   - 2 akun admin departemen
 *   - 1 akun admin support
 *   - Kategori aset & sumber dana master
 *   - 20+ aset dummy per departemen
 *
 * Jalankan:
 *   php artisan migrate
 *   php artisan db:seed --class=ResetDataSeeder
 */
class ResetDataSeeder extends Seeder
{
    public function run(): void
    {
        // ═══════════════════════════════════════════════
        // 0. KOSONGKAN SEMUA DATA
        // ═══════════════════════════════════════════════
        $this->command->info('Mengosongkan data lama...');
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        foreach ([
            'detail_stock_opname','sesi_stock_opname','riwayat_aset',
            'mutasi_aset','penghapusan_aset','peminjaman_aset',
            'jadwal_maintenance','pengajuan_perbaikan','foto_aset','aset',
            'notifikasi','log_aktivitas','ruangan','lantai','gedung',
            'template_surat','kategori_aset','sumber_dana',
            'pengguna','departemen','entitas',
        ] as $t) {
            DB::table($t)->truncate();
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        $this->command->line('  Semua tabel dikosongkan.');

        // ═══════════════════════════════════════════════
        // 1. LEMBAGA
        // ═══════════════════════════════════════════════
        $this->command->info('Membuat lembaga...');
        $idEntitas = (string) Str::uuid();
        DB::table('entitas')->insert([
            'id_entitas'       => $idEntitas,
            'kode_entitas'     => 'ARR',
            'nama_entitas'     => 'Ar-Rahman Islamic Center',
            'jenis_entitas'    => 'yayasan',
            'induk_direktorat' => null,
            'alamat'           => 'Ar-Rahman Islamic Center, Bogor',
            'logo'             => null,
            'status_aktif'     => 1,
            'dibuat_pada'      => now(),
        ]);
        $this->command->line('  [ARR] Ar-Rahman Islamic Center');

        // ═══════════════════════════════════════════════
        // 2. KATEGORI ASET (master data)
        // ═══════════════════════════════════════════════
        $this->command->info('Membuat kategori aset...');
        $kategori = [
            'Elektronik & Komputer',
            'Furnitur & Perabot',
            'Peralatan Kantor',
            'Kendaraan',
            'Peralatan Dapur',
            'Buku & Pustaka',
            'Alat Olahraga',
            'Peralatan Ibadah',
        ];
        $idKategori = [];
        foreach ($kategori as $nama) {
            $id = (string) Str::uuid();
            DB::table('kategori_aset')->insert([
                'id_kategori'  => $id,
                'nama_kategori'=> $nama,
                'id_entitas'   => null, // umum
            ]);
            $idKategori[$nama] = $id;
        }

        // ═══════════════════════════════════════════════
        // 3. SUMBER DANA
        // ═══════════════════════════════════════════════
        $this->command->info('Membuat sumber dana...');
        $sumberDana = ['Dana Yayasan','Hibah','Dana Operasional','Pembelian Mandiri'];
        $idSumber   = [];
        foreach ($sumberDana as $nama) {
            $id = (string) Str::uuid();
            DB::table('sumber_dana')->insert([
                'id_sumber_dana'  => $id,
                'nama_sumber_dana'=> $nama,
            ]);
            $idSumber[$nama] = $id;
        }

        // ═══════════════════════════════════════════════
        // 4. ADMIN SUPPORT
        // ═══════════════════════════════════════════════
        $this->command->info('Membuat akun Admin Support...');
        $idAdminSupport = (string) Str::uuid();
        DB::table('pengguna')->insert([
            'id_pengguna'         => $idAdminSupport,
            'nama_lengkap'        => 'Admin Support Pusat',
            'username'            => 'admin.support',
            'email'               => null,
            'email_terverifikasi' => 0,
            'kata_sandi_hash'     => Hash::make('password'),
            'peran'               => 'admin_support',
            'id_departemen'       => null,
            'nomor_telepon'       => null,
            'foto_profil'         => null,
            'status_aktif'        => 1,
            'terakhir_login'      => null,
            'dibuat_pada'         => now(),
            'remember_token'      => null,
        ]);
        $this->command->line('  username: admin.support | password: password');

        // ═══════════════════════════════════════════════
        // 5. GEDUNG, LANTAI, RUANGAN
        // ═══════════════════════════════════════════════
        $this->command->info('Membuat gedung, lantai, ruangan...');
        $idGedung = (string) Str::uuid();
        DB::table('gedung')->insert([
            'id_gedung'   => $idGedung,
            'id_entitas'  => $idEntitas,
            'nama_gedung' => 'Gedung Utama Ar-Rahman',
        ]);

        $idLantai1 = (string) Str::uuid();
        $idLantai2 = (string) Str::uuid();
        DB::table('lantai')->insert([
            ['id_lantai' => $idLantai1, 'id_gedung' => $idGedung, 'nama_lantai' => 'Lantai 1', 'urutan' => 1],
            ['id_lantai' => $idLantai2, 'id_gedung' => $idGedung, 'nama_lantai' => 'Lantai 2', 'urutan' => 2],
        ]);

        // Ruangan akan dikaitkan ke departemen setelah departemen dibuat
        // disimpan sementara sebagai array untuk diinsert setelah dept ada

        // ═══════════════════════════════════════════════
        // 6. DEPARTEMEN + AKUN ADMIN
        // ═══════════════════════════════════════════════
        $this->command->info('Membuat departemen...');

        // — Dept 1: Pesantren Tahfizh & Digital —
        $idDeptPTD = (string) Str::uuid();
        DB::table('departemen')->insert([
            'id_departemen'        => $idDeptPTD,
            'id_entitas'           => $idEntitas,
            'kode_departemen'      => 'PTD',
            'nama_departemen'      => 'Pesantren Tahfizh & Digital Ar-Rahman',
            'status_aktif'         => 1,
            'setup_lokasi_selesai' => 1,
            'dibuat_pada'          => now(),
        ]);

        $idAdminPTD = (string) Str::uuid();
        DB::table('pengguna')->insert([
            'id_pengguna'         => $idAdminPTD,
            'nama_lengkap'        => 'Admin Pesantren Tahfizh & Digital',
            'username'            => 'admin.ptdarrahman',
            'email'               => null,
            'email_terverifikasi' => 0,
            'kata_sandi_hash'     => Hash::make('password123'),
            'peran'               => 'admin_departemen',
            'id_departemen'       => $idDeptPTD,
            'nomor_telepon'       => null,
            'foto_profil'         => null,
            'status_aktif'        => 1,
            'terakhir_login'      => null,
            'dibuat_pada'         => now(),
            'remember_token'      => null,
        ]);
        $this->command->line('  [PTD] Pesantren Tahfizh & Digital | admin.ptdarrahman / password123');

        // — Dept 2: PT Assalam Mitra Wisata —
        $idDeptAMW = (string) Str::uuid();
        DB::table('departemen')->insert([
            'id_departemen'        => $idDeptAMW,
            'id_entitas'           => $idEntitas,
            'kode_departemen'      => 'AMW',
            'nama_departemen'      => 'PT Assalam Mitra Wisata',
            'status_aktif'         => 1,
            'setup_lokasi_selesai' => 1,
            'dibuat_pada'          => now(),
        ]);

        $idAdminAMW = (string) Str::uuid();
        DB::table('pengguna')->insert([
            'id_pengguna'         => $idAdminAMW,
            'nama_lengkap'        => 'Admin PT Assalam Mitra Wisata',
            'username'            => 'admin.assalam',
            'email'               => null,
            'email_terverifikasi' => 0,
            'kata_sandi_hash'     => Hash::make('password123'),
            'peran'               => 'admin_departemen',
            'id_departemen'       => $idDeptAMW,
            'nomor_telepon'       => null,
            'foto_profil'         => null,
            'status_aktif'        => 1,
            'terakhir_login'      => null,
            'dibuat_pada'         => now(),
            'remember_token'      => null,
        ]);
        $this->command->line('  [AMW] PT Assalam Mitra Wisata | admin.assalam / password123');

        // ═══════════════════════════════════════════════
        // 7. RUANGAN (setelah departemen dibuat)
        // ═══════════════════════════════════════════════
        $idRuanganPTD1 = (string) Str::uuid();
        $idRuanganPTD2 = (string) Str::uuid();
        $idRuanganAMW1 = (string) Str::uuid();
        $idRuanganAMW2 = (string) Str::uuid();

        DB::table('ruangan')->insert([
            ['id_ruangan' => $idRuanganPTD1, 'id_lantai' => $idLantai1, 'id_departemen' => $idDeptPTD, 'nama_ruangan' => 'Ruang Kelas Tahfizh'],
            ['id_ruangan' => $idRuanganPTD2, 'id_lantai' => $idLantai2, 'id_departemen' => $idDeptPTD, 'nama_ruangan' => 'Lab Komputer Pesantren'],
            ['id_ruangan' => $idRuanganAMW1, 'id_lantai' => $idLantai1, 'id_departemen' => $idDeptAMW, 'nama_ruangan' => 'Kantor Operasional AMW'],
            ['id_ruangan' => $idRuanganAMW2, 'id_lantai' => $idLantai2, 'id_departemen' => $idDeptAMW, 'nama_ruangan' => 'Ruang Rapat AMW'],
        ]);

        // ═══════════════════════════════════════════════
        // 8. ASET DUMMY — PTD (25 aset)
        // ═══════════════════════════════════════════════
        $this->command->info('Membuat aset dummy Pesantren Tahfizh & Digital...');

        $asetPTD = [
            // Elektronik
            ['Laptop Lenovo ThinkPad',       'Elektronik & Komputer',  'Lenovo',   'TPD-001',  7500000, 'baik',        $idRuanganPTD2],
            ['Laptop ASUS VivoBook',          'Elektronik & Komputer',  'ASUS',     'AVB-002',  6500000, 'baik',        $idRuanganPTD2],
            ['Komputer Desktop HP',           'Elektronik & Komputer',  'HP',       'HP-003',   5000000, 'baik',        $idRuanganPTD2],
            ['Komputer Desktop Dell',         'Elektronik & Komputer',  'Dell',     'DL-004',   5200000, 'rusak_ringan',$idRuanganPTD2],
            ['Proyektor Epson EB-X41',        'Elektronik & Komputer',  'Epson',    'EP-005',   4500000, 'baik',        $idRuanganPTD1],
            ['Proyektor BenQ MX611',          'Elektronik & Komputer',  'BenQ',     'BQ-006',   5800000, 'baik',        $idRuanganPTD1],
            ['Printer Canon iP2870',          'Elektronik & Komputer',  'Canon',    'CN-007',   750000,  'baik',        $idRuanganPTD2],
            ['Scanner Epson L3210',           'Elektronik & Komputer',  'Epson',    'EP-008',   1200000, 'baik',        $idRuanganPTD2],
            ['Smart TV Samsung 55"',          'Elektronik & Komputer',  'Samsung',  'SM-009',   8000000, 'baik',        $idRuanganPTD1],
            ['UPS APC Back-UPS 650VA',        'Elektronik & Komputer',  'APC',      'APC-010',  850000,  'baik',        $idRuanganPTD2],
            // Furnitur
            ['Meja Belajar Kayu Jati',        'Furnitur & Perabot',     'Olympic',  null,       450000,  'baik',        $idRuanganPTD1],
            ['Meja Belajar Kayu Jati',        'Furnitur & Perabot',     'Olympic',  null,       450000,  'baik',        $idRuanganPTD1],
            ['Kursi Santri Plastik',          'Furnitur & Perabot',     'Chitose',  null,       120000,  'baik',        $idRuanganPTD1],
            ['Kursi Santri Plastik',          'Furnitur & Perabot',     'Chitose',  null,       120000,  'rusak_ringan',$idRuanganPTD1],
            ['Lemari Buku',                   'Furnitur & Perabot',     'Ligna',    null,       1200000, 'baik',        $idRuanganPTD2],
            ['Papan Tulis Whiteboard 180x90', 'Furnitur & Perabot',     null,       null,       350000,  'baik',        $idRuanganPTD1],
            // Peralatan Kantor
            ['AC Split Daikin 1 PK',          'Peralatan Kantor',       'Daikin',   'DK-017',   3800000, 'baik',        $idRuanganPTD1],
            ['AC Split Panasonic 1.5 PK',     'Peralatan Kantor',       'Panasonic','PN-018',   4200000, 'baik',        $idRuanganPTD2],
            ['CCTV Hikvision 4CH',            'Peralatan Kantor',       'Hikvision','HK-019',   2500000, 'baik',        $idRuanganPTD1],
            ['Router TP-Link Archer C6',      'Peralatan Kantor',       'TP-Link',  'TP-020',   450000,  'baik',        $idRuanganPTD2],
            // Pustaka
            ['Al-Quran Mushaf Utsmani (50 eks)','Buku & Pustaka',       null,       null,       2500000, 'baik',        $idRuanganPTD1],
            ['Kitab Bulughul Maram (20 eks)', 'Buku & Pustaka',         null,       null,       800000,  'baik',        $idRuanganPTD1],
            ['Rak Buku Kayu 5 Susun',         'Furnitur & Perabot',     'Olympic',  null,       950000,  'baik',        $idRuanganPTD2],
            ['Microphone Wireless Shure',     'Elektronik & Komputer',  'Shure',    'SH-024',   1800000, 'baik',        $idRuanganPTD1],
            ['Speaker Active Yamaha',         'Elektronik & Komputer',  'Yamaha',   'YM-025',   2200000, 'baik',        $idRuanganPTD1],
        ];

        $this->insertAset($asetPTD, $idDeptPTD, 'PTD', $idKategori, $idSumber, $idAdminPTD);
        $this->command->line('  25 aset PTD berhasil dibuat.');

        // ═══════════════════════════════════════════════
        // 9. ASET DUMMY — AMW (25 aset)
        // ═══════════════════════════════════════════════
        $this->command->info('Membuat aset dummy PT Assalam Mitra Wisata...');

        $asetAMW = [
            // Elektronik
            ['Laptop MacBook Pro 14"',        'Elektronik & Komputer',  'Apple',    'AP-001',   22000000,'baik',        $idRuanganAMW1],
            ['Laptop Dell XPS 15',            'Elektronik & Komputer',  'Dell',     'DL-002',   15000000,'baik',        $idRuanganAMW1],
            ['iPad Air 5th Gen',              'Elektronik & Komputer',  'Apple',    'AP-003',   9500000, 'baik',        $idRuanganAMW1],
            ['Monitor LG 27" 4K',             'Elektronik & Komputer',  'LG',       'LG-004',   5500000, 'baik',        $idRuanganAMW1],
            ['Printer Multifungsi Canon MF',  'Elektronik & Komputer',  'Canon',    'CN-005',   2800000, 'baik',        $idRuanganAMW1],
            ['Mesin EDC BNI',                 'Peralatan Kantor',       'VeriFone', 'VF-006',   1200000, 'baik',        $idRuanganAMW1],
            ['Mesin EDC BCA',                 'Peralatan Kantor',       'Ingenico', 'IG-007',   1200000, 'baik',        $idRuanganAMW1],
            ['Proyektor Sony VPL-EX455',      'Elektronik & Komputer',  'Sony',     'SN-008',   7200000, 'baik',        $idRuanganAMW2],
            ['Smart TV LG 65"',               'Elektronik & Komputer',  'LG',       'LG-009',   12000000,'baik',        $idRuanganAMW2],
            ['CCTV Reolink 8CH NVR',          'Peralatan Kantor',       'Reolink',  'RL-010',   3500000, 'baik',        $idRuanganAMW1],
            // Furnitur
            ['Meja Direktur Kayu',            'Furnitur & Perabot',     'Uno',      null,       4500000, 'baik',        $idRuanganAMW1],
            ['Kursi Direktur Leather',        'Furnitur & Perabot',     'Ergotune', null,       3800000, 'baik',        $idRuanganAMW1],
            ['Meja Meeting Oval',             'Furnitur & Perabot',     'Uno',      null,       6500000, 'baik',        $idRuanganAMW2],
            ['Kursi Meeting (12 unit)',        'Furnitur & Perabot',     'Chitose',  null,       6000000, 'baik',        $idRuanganAMW2],
            ['Lemari Arsip Besi 4 Laci',      'Furnitur & Perabot',     'Brother',  null,       2200000, 'baik',        $idRuanganAMW1],
            ['Sofa Tamu 3-Seater',            'Furnitur & Perabot',     'Informa',  null,       4800000, 'baik',        $idRuanganAMW1],
            // Peralatan Kantor
            ['AC Split Daikin 2 PK',          'Peralatan Kantor',       'Daikin',   'DK-017',   5500000, 'baik',        $idRuanganAMW1],
            ['AC Split Sharp 1.5 PK',         'Peralatan Kantor',       'Sharp',    'SH-018',   3800000, 'baik',        $idRuanganAMW2],
            ['Mesin Absensi Fingerprint',     'Peralatan Kantor',       'ZKTeco',   'ZK-019',   1500000, 'baik',        $idRuanganAMW1],
            ['Brankas Chubb 60L',             'Peralatan Kantor',       'Chubb',    'CB-020',   4200000, 'baik',        $idRuanganAMW1],
            // Kendaraan
            ['Mobil Toyota Hiace Commuter',   'Kendaraan',              'Toyota',   'B-1234-ARR',350000000,'baik',      null],
            ['Sepeda Motor Honda Vario 150',  'Kendaraan',              'Honda',    'B-5678-ARR',22000000,'baik',       null],
            // Dapur / Pantri
            ['Kulkas Sharp 2 Pintu',          'Peralatan Dapur',        'Sharp',    'SH-023',   4500000, 'baik',        $idRuanganAMW1],
            ['Dispenser Meja Miyako',         'Peralatan Dapur',        'Miyako',   'MK-024',   350000,  'baik',        $idRuanganAMW1],
            ['Microwave Panasonic',           'Peralatan Dapur',        'Panasonic','PN-025',   750000,  'rusak_ringan',$idRuanganAMW1],
        ];

        $this->insertAset($asetAMW, $idDeptAMW, 'AMW', $idKategori, $idSumber, $idAdminAMW);
        $this->command->line('  25 aset AMW berhasil dibuat.');

        // ═══════════════════════════════════════════════
        // RINGKASAN
        // ═══════════════════════════════════════════════
        $this->command->newLine();
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  SEEDER SELESAI');
        $this->command->info('═══════════════════════════════════════');
        $this->command->table(
            ['Akun', 'Username', 'Password', 'Peran'],
            [
                ['Admin Support',          'admin.support',       'password',    'admin_support'],
                ['Admin Pesantren',        'admin.ptdarrahman',   'password123', 'admin_departemen'],
                ['Admin Assalam',          'admin.assalam',       'password123', 'admin_departemen'],
            ]
        );
        $this->command->warn('Semua akun admin departemen masih kosong emailnya.');
        $this->command->warn('Akan diminta isi Gmail saat login pertama kali.');
    }

    // ─────────────────────────────────────────────────
    // Helper: insert batch aset untuk 1 departemen
    // ─────────────────────────────────────────────────
    private function insertAset(
        array  $daftarAset,
        string $idDept,
        string $kodeDept,
        array  $idKategori,
        array  $idSumber,
        string $idPembuat
    ): void {
        $tahun  = now()->year;
        $urutan = 1;

        foreach ($daftarAset as $a) {
            [$nama, $kategoriNama, $merk, $noSeri, $harga, $kondisi, $idRuangan] = $a;

            $kodeAset = sprintf('ARR-%s-%d-%04d', $kodeDept, $tahun, $urutan);

            DB::table('aset')->insert([
                'id_aset'              => (string) Str::uuid(),
                'kode_aset'            => $kodeAset,
                'nama_aset'            => $nama,
                'id_kategori'          => $idKategori[$kategoriNama],
                'id_departemen_pemilik'=> $idDept,
                'id_ruangan'           => $idRuangan,
                'merk'                 => $merk,
                'nomor_seri'           => $noSeri,
                'tanggal_perolehan'    => now()->subMonths(rand(1, 36))->toDateString(),
                'harga_perolehan'      => $harga,
                'id_sumber_dana'       => $idSumber['Dana Yayasan'],
                'masa_manfaat_tahun'   => rand(3, 10),
                'nilai_residu'         => round($harga * 0.1),
                'kondisi'              => $kondisi,
                'status'               => 'tersedia',
                'keterangan'           => null,
                'dibuat_oleh'          => $idPembuat,
                'dibuat_pada'          => now(),
                'diperbarui_pada'      => now(),
            ]);

            $urutan++;
        }
    }
}
