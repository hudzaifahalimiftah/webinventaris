<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Departemen;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Auth\LengkapiEmailController;
use App\Http\Controllers\Departemen\OnboardingController;

// Redirect root ke login
Route::get('/', fn() => redirect()->route('login'));

// Rute autentikasi Breeze
require __DIR__.'/auth.php';

// ─────────────────────────────────────────────
// Lengkapi Email — wajib diisi sebelum akses sistem
// Hanya untuk pengguna yang sudah login tapi belum isi email
// ─────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/lengkapi-email', [LengkapiEmailController::class, 'show'])->name('lengkapi-email.show');
    Route::post('/lengkapi-email', [LengkapiEmailController::class, 'store'])->name('lengkapi-email.store');
});

// ─────────────────────────────────────────────
// Onboarding — wizard setup lokasi departemen
// Hanya setelah email terisi, sebelum setup lokasi selesai
// ─────────────────────────────────────────────
Route::middleware(['auth', 'cek_email', 'peran:admin_departemen'])->group(function () {
    Route::get('/onboarding/gedung',                         [OnboardingController::class, 'gedung'])->name('onboarding.gedung');
    Route::post('/onboarding/gedung/simpan',                 [OnboardingController::class, 'simpanGedung'])->name('onboarding.gedung.simpan');
    Route::post('/onboarding/gedung/pilih',                  [OnboardingController::class, 'pilihGedung'])->name('onboarding.gedung.pilih');
    Route::get('/onboarding/lantai/{idGedung}',              [OnboardingController::class, 'lantai'])->name('onboarding.lantai');
    Route::post('/onboarding/lantai/{idGedung}/simpan',      [OnboardingController::class, 'simpanLantai'])->name('onboarding.lantai.simpan');
    Route::post('/onboarding/lantai/{idGedung}/lanjut',      [OnboardingController::class, 'lanjutKeRuangan'])->name('onboarding.lantai.lanjut');
    Route::get('/onboarding/ruangan/{idLantai}',             [OnboardingController::class, 'ruangan'])->name('onboarding.ruangan');
    Route::post('/onboarding/ruangan/{idLantai}/simpan',     [OnboardingController::class, 'simpanRuangan'])->name('onboarding.ruangan.simpan');
    Route::post('/onboarding/selesai',                       [OnboardingController::class, 'selesai'])->name('onboarding.selesai');
    Route::get('/onboarding/selesai',                        [OnboardingController::class, 'halamanSelesai'])->name('onboarding.halaman-selesai');
    Route::post('/onboarding/lewati',                        [OnboardingController::class, 'lewati'])->name('onboarding.lewati');
});

// ─────────────────────────────────────────────
// Profil — untuk semua user yang sudah login
// ─────────────────────────────────────────────
Route::middleware(['auth', 'cek_email'])->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/foto', [ProfileController::class, 'uploadFoto'])->name('profile.foto');
    Route::delete('/profil/foto', [ProfileController::class, 'hapusFoto'])->name('profile.foto.hapus');
});

// ─────────────────────────────────────────────
// Admin Support (Superadmin Pusat)
// ─────────────────────────────────────────────
Route::middleware(['auth', 'cek_email', 'peran:admin_support'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Manajemen Entitas
        Route::resource('entitas', Admin\EntitasController::class)->parameters([
            'entitas' => 'entitas',
        ]);
        Route::delete('entitas/{entitas}/logo', [Admin\EntitasController::class, 'hapusLogo'])->name('entitas.logo.hapus');

        // Manajemen Departemen
        Route::resource('departemen', Admin\DepartemenController::class)->parameters([
            'departemen' => 'departemen',
        ]);

        // Manajemen Pengguna
        Route::resource('pengguna', Admin\PenggunaController::class);

        // Master Data: Kategori Aset
        Route::resource('kategori-aset', Admin\KategoriAsetController::class);

        // Master Data: Sumber Aset
        Route::resource('sumber-aset', Admin\SumberAsetController::class);

        // Master Data: Gedung / Lantai / Ruangan
        Route::resource('gedung', Admin\GedungController::class);
        Route::resource('gedung.lantai', Admin\LantaiController::class)->shallow();
        Route::resource('lantai.ruangan', Admin\RuanganController::class)->shallow();

        // Verifikasi Pengajuan
        Route::prefix('verifikasi')->name('verifikasi.')->group(function () {
            Route::get('perbaikan', [Admin\VerifikasiController::class, 'perbaikan'])->name('perbaikan');
            Route::post('perbaikan/{id}/setujui', [Admin\VerifikasiController::class, 'setujuiPerbaikan'])->name('perbaikan.setujui');
            Route::post('perbaikan/{id}/tolak', [Admin\VerifikasiController::class, 'tolakPerbaikan'])->name('perbaikan.tolak');
            Route::post('perbaikan/{id}/selesai', [Admin\VerifikasiController::class, 'selesaikanPerbaikan'])->name('perbaikan.selesai');

            Route::get('mutasi', [Admin\VerifikasiController::class, 'mutasi'])->name('mutasi');
            Route::post('mutasi/{id}/setujui', [Admin\VerifikasiController::class, 'setujuiMutasi'])->name('mutasi.setujui');
            Route::post('mutasi/{id}/tolak', [Admin\VerifikasiController::class, 'tolakMutasi'])->name('mutasi.tolak');

            Route::get('penghapusan', [Admin\VerifikasiController::class, 'penghapusan'])->name('penghapusan');
            Route::post('penghapusan/{id}/setujui', [Admin\VerifikasiController::class, 'setujuiPenghapusan'])->name('penghapusan.setujui');
            Route::post('penghapusan/{id}/tolak', [Admin\VerifikasiController::class, 'tolakPenghapusan'])->name('penghapusan.tolak');
        });

        // Lihat semua aset (lintas departemen)
        Route::get('aset', [Admin\AsetController::class, 'index'])->name('aset.index');
        Route::get('aset/{aset}', [Admin\AsetController::class, 'show'])->name('aset.show');

        // Log Aktivitas
        Route::get('log-aktivitas', [Admin\LogAktivitasController::class, 'index'])->name('log');

        // Template Surat
        Route::resource('template-surat', Admin\TemplateSuratController::class);

        // Laporan
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [Admin\LaporanController::class, 'index'])->name('index');
            Route::get('export-pdf', [Admin\LaporanController::class, 'exportPdf'])->name('pdf');
            Route::get('export-excel', [Admin\LaporanController::class, 'exportExcel'])->name('excel');
        });

        // Fitur "Lihat sebagai Departemen"
        Route::post('impersonate/{departemen}', [Admin\ImpersonateController::class, 'start'])->name('impersonate.start');
        Route::post('impersonate/stop', [Admin\ImpersonateController::class, 'stop'])->name('impersonate.stop');
    });

// ─────────────────────────────────────────────
// Admin Departemen
// ─────────────────────────────────────────────
Route::middleware(['auth', 'cek_email', 'cek_setup', 'peran:admin_departemen,admin_support'])
    ->prefix('departemen')
    ->name('departemen.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [Departemen\DashboardController::class, 'index'])->name('dashboard');

        // Manajemen Aset
        Route::resource('aset', Departemen\AsetController::class);
        Route::get('aset/bulk-konfirmasi', [Departemen\AsetController::class, 'bulkKonfirmasi'])->name('aset.bulk-konfirmasi');
        Route::get('aset/{aset}/qrcode', [Departemen\AsetController::class, 'qrcode'])->name('aset.qrcode');
        Route::get('aset/{aset}/riwayat', [Departemen\AsetController::class, 'riwayat'])->name('aset.riwayat');
        Route::delete('aset/foto/{foto}', [Departemen\AsetController::class, 'hapusFoto'])->name('aset.foto.hapus');

        // Perbaikan Aset
        Route::resource('perbaikan', Departemen\PerbaikanController::class);
        Route::post('perbaikan/{perbaikan}/update-status', [Departemen\PerbaikanController::class, 'updateStatus'])
             ->name('perbaikan.update-status');

        // Maintenance Terjadwal
        Route::resource('maintenance', Departemen\MaintenanceController::class);

        // Peminjaman Aset
        Route::resource('peminjaman', Departemen\PeminjamanController::class);
        Route::post('peminjaman/{peminjaman}/setujui', [Departemen\PeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
        Route::post('peminjaman/{peminjaman}/tolak', [Departemen\PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');
        Route::post('peminjaman/{peminjaman}/kembalikan', [Departemen\PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
        Route::get('peminjaman/{peminjaman}/surat-pdf', [Departemen\PeminjamanController::class, 'cetakSurat'])->name('peminjaman.surat');

        // Mutasi Aset
        Route::resource('mutasi', Departemen\MutasiController::class);
        Route::get('mutasi/{mutasi}/berita-acara', [Departemen\MutasiController::class, 'cetakBeritaAcara'])->name('mutasi.ba');

        // Penghapusan Aset (Write-off)
        Route::resource('penghapusan', Departemen\PenghapusanController::class);
        Route::get('penghapusan/{penghapusan}/berita-acara', [Departemen\PenghapusanController::class, 'cetakBeritaAcara'])->name('penghapusan.ba');

        // Stock Opname
        Route::resource('stock-opname', Departemen\StockOpnameController::class);
        Route::post('stock-opname/{sesi}/scan', [Departemen\StockOpnameController::class, 'scan'])->name('stock-opname.scan');
        Route::post('stock-opname/{sesi}/selesai', [Departemen\StockOpnameController::class, 'selesai'])->name('stock-opname.selesai');
        Route::get('stock-opname/{sesi}/laporan', [Departemen\StockOpnameController::class, 'laporan'])->name('stock-opname.laporan');

        // Laporan & Cetak
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [Departemen\LaporanController::class, 'index'])->name('index');
            Route::get('export-pdf', [Departemen\LaporanController::class, 'exportPdf'])->name('pdf');
            Route::get('export-excel', [Departemen\LaporanController::class, 'exportExcel'])->name('excel');
        });

        // Notifikasi
        Route::get('notifikasi', [Departemen\NotifikasiController::class, 'index'])->name('notifikasi.index');
        Route::get('notifikasi/count', [Departemen\NotifikasiController::class, 'jumlahBelumDibaca'])->name('notifikasi.count');
        Route::get('notifikasi/{id}/buka', [Departemen\NotifikasiController::class, 'buka'])->name('notifikasi.buka');
        Route::post('notifikasi/{id}/baca', [Departemen\NotifikasiController::class, 'tandaiBaca'])->name('notifikasi.baca');
        Route::post('notifikasi/baca-semua', [Departemen\NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    });
