# Arsitektur Sistem
# Sistem Informasi Inventaris Aset — Ar Rahman Islamic Center

> **Versi dokumen**: 1.0  
> **Sumber kebenaran**: `composer.json`, `package.json`, `tailwind.config.js`, kode aktual di `app/`

---

## 1. Stack Teknologi

### Backend
| Komponen | Versi | Keterangan |
|----------|-------|------------|
| PHP | ^8.2 | Minimum version |
| Laravel | ^12.0 | Framework utama |
| Laravel Breeze | ^2.4 | Scaffolding autentikasi (dev dependency) |
| MySQL | — | Database utama (via XAMPP lokal) |
| Laravel Tinker | ^2.10.1 | REPL untuk debugging |

### Package Tambahan (Production)
| Package | Versi | Fungsi |
|---------|-------|--------|
| `barryvdh/laravel-dompdf` | ^3.1 | Generate dokumen PDF (surat peminjaman, berita acara) |
| `maatwebsite/excel` | ^3.1 | Export laporan ke format `.xlsx` |
| `simplesoftwareio/simple-qrcode` | ^4.2 | Generate QR code SVG untuk label aset |

### Frontend
| Komponen | Versi | Keterangan |
|----------|-------|------------|
| Tailwind CSS | ^3.1.0 | Utility-first CSS framework |
| Alpine.js | ^3.4.2 | Reaktivitas ringan di sisi klien (dropdown, modal, polling) |
| Vite | ^7.0.7 | Build tool & dev server |
| `@tailwindcss/forms` | ^0.5.2 | Reset style untuk form element |
| Axios | ^1.11.0 | HTTP client untuk AJAX (polling notifikasi) |
| Blade | — | Template engine Laravel (server-side rendering) |

### Dev Tools
| Tool | Keterangan |
|------|------------|
| Laravel Pint | Code formatter (PSR-12) |
| Laravel Pail | Log viewer real-time di terminal |
| Laravel Sail | Docker environment (tersedia, tidak wajib) |
| PHPUnit | Testing framework (^11.5.50) |
| Faker PHP | Data factory untuk seeder/testing |

---

## 2. Pola Arsitektur

Sistem mengikuti pola **MVC yang diperluas** dengan lapisan tambahan untuk memisahkan tanggung jawab:

```
Request → Middleware → FormRequest (validasi) → Controller (tipis)
                                                      ↓
                                              Service Class (logika bisnis)
                                                      ↓
                                              Model / Eloquent (data)
                                                      ↓
                                              View (Blade + Alpine.js)
```

### 2.1 Controller — Tipis (Thin Controller)

Controller hanya bertanggung jawab untuk:
1. Menerima request dan mengekstrak data yang relevan.
2. Memanggil Service class atau method Model untuk logika bisnis.
3. Mengembalikan response (redirect + flash message, atau view).

Controller **tidak boleh** mengandung logika bisnis yang kompleks. Jika ada >3 langkah validasi domain, kalkulasi, atau operasi lintas model, pindahkan ke Service class.

**Lokasi**: `app/Http/Controllers/Admin/` dan `app/Http/Controllers/Departemen/`

**Konvensi penamaan**: `{Modul}Controller.php`, mengikuti konvensi Laravel resource controller (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`). Method tambahan menggunakan nama deskriptif dalam bahasa Indonesia (`setujui`, `kembalikan`, `cetakSurat`, `bulkKonfirmasi`).

### 2.2 Service Class — Logika Bisnis

Service class menampung operasi yang melibatkan lebih dari satu model, side effect (notifikasi, audit log), atau yang perlu digunakan ulang dari beberapa controller.

**Lokasi**: `app/Services/`

| Service | Tanggung Jawab |
|---------|----------------|
| `PeminjamanService` | Seluruh lifecycle peminjaman: `ajukan()`, `setujui()`, `tolak()`, `kembalikan()`, `generateNomor()`. Dipakai oleh `Departemen\PeminjamanController`. |
| `KodeAsetService` | Generate kode aset unik dengan format `{KODE_ENTITAS}-{KODE_DEPT}-{TAHUN}-{0001}`. |
| `NomorSuratService` | Generate nomor dokumen berurutan per bulan: `PINJAM/YYYY/MM/NNNN`, `BA-MUTASI/YYYY/MM/NNNN`, `BA-HAPUS/YYYY/MM/NNNN`. |
| `AuditService` | Static helper. `catat($aksi, $modul, $idReferensi, $detail)` → tulis ke tabel `log_aktivitas` dengan user + IP aktif. Dipakai oleh semua Admin controller. |
| `CacheService` | Cache data master (kategori aset, sumber aset) dengan TTL 3600 detik. Method `hapusKategori()` dan `hapusSumberAset()` untuk cache busting setelah CRUD. |

### 2.3 Form Request — Validasi

Validasi input dipisahkan dari controller ke class FormRequest tersendiri.

**Lokasi**: `app/Http/Requests/`

| Request Class | Dipakai Oleh |
|---------------|--------------|
| `StoreAsetRequest` | `Departemen\AsetController::store()` |
| `UpdateAsetRequest` | `Departemen\AsetController::update()` |
| `StorePeminjamanRequest` | `Departemen\PeminjamanController::store()` |
| `StorePerbaikanRequest` | `Departemen\PerbaikanController::store()` |
| `ProfileUpdateRequest` | `ProfileController::update()` |
| `Auth\LoginRequest` | `Auth\AuthenticatedSessionController::store()` |

Validasi khusus domain yang tidak ada di list di atas (seperti validasi pada controller Admin) dilakukan inline dengan `$request->validate([...])` di controller.

### 2.4 Blade Components — UI Reusable

Komponen UI yang dipakai berulang dipisahkan sebagai Blade component.

**Lokasi**: `resources/views/components/`

| Komponen | Deskripsi |
|----------|-----------|
| `badge-status` | Badge pill berwarna untuk menampilkan status aset, kondisi, atau status pengajuan. Props: `$status`, `$label` (opsional override teks). |
| `primary-button` | Tombol aksi utama dengan gaya lime-600. |
| `secondary-button` | Tombol aksi sekunder (abu-abu). |
| `danger-button` | Tombol aksi destruktif (merah). |
| `text-input` | Input teks standar dengan styling konsisten. |
| `input-label` | Label form. |
| `input-error` | Pesan error validasi per field. |
| `modal` | Container modal/dialog dengan Alpine.js. |
| `dropdown` | Dropdown menu dengan Alpine.js. |
| `nav-link` | Link navigasi sidebar. |
| `nav-icon` | Icon untuk item navigasi. |
| `application-logo` | Logo aplikasi. |
| `auth-session-status` | Tampilkan flash message status sesi (sukses/error). |

### 2.5 Aturan Ukuran File

Batas maksimal **350 baris per file PHP**. Ketika sebuah controller atau class mendekati batas ini:
- Logika bisnis yang bisa dipisahkan dipindahkan ke **Service class** baru.
- Logika yang dipakai bersama beberapa controller dipindahkan ke **Trait**.
- Bagian UI yang berulang dipindahkan ke **Blade Component** atau partial `@include`.

---

## 3. Struktur Folder Project

```
inventaris-arrahman/
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       ├── KirimReminderMaintenance.php   # Scheduler: reminder jadwal maintenance
│   │       └── KirimReminderPeminjaman.php    # Scheduler: reminder jatuh tempo pinjam
│   ├── Exports/
│   │   └── AsetExport.php                     # Maatwebsite Excel export class
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                         # 16 controller untuk peran admin_support
│   │   │   │   ├── AsetController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── DepartemenController.php
│   │   │   │   ├── EntitasController.php
│   │   │   │   ├── GedungController.php
│   │   │   │   ├── ImpersonateController.php
│   │   │   │   ├── KategoriAsetController.php
│   │   │   │   ├── LantaiController.php
│   │   │   │   ├── LaporanController.php
│   │   │   │   ├── LogAktivitasController.php
│   │   │   │   ├── PenggunaController.php
│   │   │   │   ├── RuanganController.php
│   │   │   │   ├── SumberAsetController.php
│   │   │   │   ├── SumberDanaController.php   # ⚠ Controller legacy, tabel sudah di-rename
│   │   │   │   ├── TemplateSuratController.php
│   │   │   │   └── VerifikasiController.php
│   │   │   ├── Auth/                          # Laravel Breeze auth controllers
│   │   │   ├── Departemen/                    # 10 controller untuk peran admin_departemen
│   │   │   │   ├── AsetController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── LaporanController.php
│   │   │   │   ├── MaintenanceController.php
│   │   │   │   ├── MutasiController.php
│   │   │   │   ├── NotifikasiController.php
│   │   │   │   ├── PeminjamanController.php
│   │   │   │   ├── PenghapusanController.php
│   │   │   │   ├── PerbaikanController.php
│   │   │   │   └── StockOpnameController.php
│   │   │   ├── Controller.php
│   │   │   └── ProfileController.php
│   │   ├── Middleware/
│   │   │   └── CekPeran.php                   # Role-based access control
│   │   ├── Requests/                          # Form Request classes (validasi)
│   │   └── Traits/
│   │       └── DepartemenHelper.php           # Data scoping + impersonation support
│   ├── Models/                                # 23 Eloquent model
│   │   ├── Aset.php
│   │   ├── Departemen.php
│   │   ├── DetailStockOpname.php
│   │   ├── Entitas.php
│   │   ├── FotoAset.php
│   │   ├── JadwalMaintenance.php
│   │   ├── KategoriAset.php
│   │   ├── LogAktivitas.php
│   │   ├── MutasiAset.php
│   │   ├── Notifikasi.php
│   │   ├── PeminjamanAset.php
│   │   ├── PengajuanPerbaikan.php
│   │   ├── PenghapusanAset.php
│   │   ├── Pengguna.php                       # Model Auth utama (extends Authenticatable)
│   │   ├── RiwayatAset.php
│   │   ├── Ruangan.php
│   │   ├── SesiStockOpname.php
│   │   ├── SumberAset.php                     # Model aktif (setelah rename dari SumberDana)
│   │   ├── SumberDana.php                     # ⚠ Model legacy, hindari penggunaan baru
│   │   ├── TemplateSurat.php
│   │   └── User.php                           # ⚠ Model default Laravel, tidak digunakan
│   └── Services/
│       ├── AuditService.php
│       ├── CacheService.php
│       ├── KodeAsetService.php
│       ├── NomorSuratService.php
│       └── PeminjamanService.php
├── database/
│   ├── migrations/                            # 21 migration file
│   └── seeders/                               # 5 seeder (Entitas, Departemen, Pengguna, MasterData)
├── resources/
│   ├── css/
│   │   └── app.css                            # Entry point Tailwind
│   ├── js/
│   │   └── app.js                             # Entry point Alpine.js + Axios
│   └── views/
│       ├── admin/                             # Views untuk admin_support
│       ├── auth/                              # Views halaman autentikasi
│       ├── components/                        # Blade components reusable
│       ├── departemen/                        # Views untuk admin_departemen
│       ├── layouts/                           # Layout utama (app.blade.php, guest.blade.php)
│       ├── pdf/                               # Template PDF (surat peminjaman, berita acara)
│       └── profile/                          # Halaman profil pengguna
├── routes/
│   ├── auth.php                               # Breeze auth routes
│   └── web.php                                # Semua aplikasi routes
├── bootstrap/
│   └── app.php                                # Registrasi middleware (termasuk 'peran')
├── composer.json
├── package.json
├── tailwind.config.js
└── vite.config.js
```

---

## 4. Autentikasi

### 4.1 Alur Login
1. User membuka `GET /login` → ditampilkan `resources/views/auth/login.blade.php`.
2. Submit form → `POST /login` → `Auth\AuthenticatedSessionController::store()`.
3. `LoginRequest::authenticate()` dipanggil:
   - Rate limit: **5 percobaan** per kombinasi email+IP. Setelah batas, user dikunci dengan pesan waktu tunggu.
   - `Auth::attempt(['email' => ..., 'password' => ...])` → Laravel mencocokkan password ke `getAuthPassword()` yang mengembalikan kolom `kata_sandi_hash`.
   - Jika gagal → `RateLimiter::hit()` + throw `ValidationException`.
   - Jika berhasil → `RateLimiter::clear()` + update `terakhir_login`.
4. Session di-regenerate untuk mencegah session fixation.
5. Redirect berdasarkan `peran`:
   - `admin_support` → `/admin/dashboard`
   - `admin_departemen` → `/departemen/dashboard`

### 4.2 Validasi Email Admin Departemen (Khusus)
Saat Admin Support membuat departemen baru, email akun admin departemen yang diinput **wajib berformat Gmail** (`@gmail.com`). Validasi ini diterapkan via regex di `DepartemenController::store()`:

```php
'email_admin' => [
    'required', 'email', 'unique:pengguna,email',
    'regex:/^[a-zA-Z0-9._%+\-]+@gmail\.com$/i',
],
```

Alasannya adalah standarisasi akun departemen agar mudah diidentifikasi dan dikelola.

### 4.3 Custom Auth Model
Model `Pengguna` meng-override beberapa method Laravel Auth karena kolom tidak mengikuti konvensi default:

| Override | Nilai |
|----------|-------|
| `getAuthPassword()` | Mengembalikan `kata_sandi_hash` (bukan kolom `password`) |
| `getAuthIdentifierName()` | `id_pengguna` (bukan `id`) |
| Primary key | `id_pengguna` (UUID, non-incrementing) |

---

## 5. Sistem Notifikasi

Sistem menggunakan notifikasi **in-app only** — tidak ada email notification atau push notification.

### Alur
1. Saat event terjadi (pengajuan perbaikan, peminjaman disetujui, dll.), controller atau service membuat record baru di tabel `notifikasi` secara langsung via `Notifikasi::create([...])`.
2. Di sisi frontend, badge jumlah notifikasi di-update melalui **AJAX polling** ke endpoint `GET /departemen/notifikasi/count` yang mengembalikan `{"jumlah": N}`.
3. User mengklik notifikasi → `GET /departemen/notifikasi/{id}/buka` → record ditandai `sudah_dibaca = true` → redirect ke `tautan_terkait`.

### Channel yang Tersedia
| Jenis | Keterangan |
|-------|------------|
| In-app (database) | ✅ Diimplementasikan |
| Email | ❌ Belum diimplementasikan |
| Push notification | ❌ Belum diimplementasikan |

### Reminder via Scheduler
Dua Artisan command terdaftar di scheduler untuk mengirim notifikasi proaktif:

```php
// app/Console/Commands/KirimReminderMaintenance.php
// Signature: notifikasi:reminder-maintenance {--hari=7}
// Cek maintenance jatuh tempo dalam N hari ke depan

// app/Console/Commands/KirimReminderPeminjaman.php
// Signature: notifikasi:reminder-peminjaman {--hari=3}
// Cek peminjaman yang akan/sudah jatuh tempo
```

Keduanya mencegah duplikasi notifikasi dengan mengecek apakah notifikasi serupa sudah dibuat hari ini sebelum membuat record baru.

> **TODO**: Jadwal eksekusi command di `routes/console.php` atau `app/Console/Kernel.php` perlu dikonfirmasi — belum diverifikasi sudah terdaftar di scheduler Laravel atau belum.

---

## 6. Data Scoping & Hak Akses

### 6.1 Middleware `CekPeran`
Registered di `bootstrap/app.php` dengan alias `peran`. Dipakai pada route group:

```php
// Hanya admin_support
Route::middleware(['auth', 'peran:admin_support'])->prefix('admin')->...

// admin_departemen DAN admin_support (untuk impersonation)
Route::middleware(['auth', 'peran:admin_departemen,admin_support'])->prefix('departemen')->...
```

Middleware memeriksa `$request->user()->peran` terhadap array peran yang diizinkan. Jika tidak cocok, `abort(403)`.

### 6.2 `DepartemenHelper` Trait
Digunakan oleh semua Departemen controller untuk mendapatkan ID departemen yang sedang aktif dalam konteks request:

```php
protected function getDepartemenId(): string
{
    return session('impersonate_dept_id', Auth::user()->id_departemen);
}
```

Setiap query data di Departemen controller menggunakan ID ini sebagai filter, contoh:
```php
$aset = Aset::milikDepartemen($this->getDepartemenId())->get();
```

### 6.3 Impersonasi Departemen (Admin Support)
Admin Support dapat "masuk" ke konteks departemen tertentu:
- `POST /admin/impersonate/{departemen}` → menyimpan `session('impersonate_dept_id', $idDepartemen)`.
- Semua Departemen controller kemudian membaca session ini via `DepartemenHelper::getDepartemenId()`.
- `POST /admin/impersonate/stop` → `session()->forget('impersonate_dept_id')`.

### 6.4 Scope Eloquent
Model `Aset` menyediakan named scope yang digunakan untuk isolasi data:

```php
// Filter aset milik departemen tertentu
public function scopeMilikDepartemen($query, $idDepartemen)
{
    return $query->where('id_departemen_pemilik', $idDepartemen);
}

// Saring aset yang sudah dihapuskan
public function scopeAktif($query)
{
    return $query->where('status', '!=', 'dihapuskan');
}
```

> **Catatan**: Tidak digunakan Global Scope Eloquent otomatis. Scoping dilakukan secara eksplisit di setiap query controller menggunakan named scope di atas. Ini adalah desain yang disengaja — lebih mudah di-debug dan tidak ada "magic" yang bisa menyebabkan data bocor jika lupa diterapkan.

---

## 7. Generate Kode Aset

### Format
```
{KODE_ENTITAS}-{KODE_DEPARTEMEN}-{TAHUN}-{URUTAN_4_DIGIT}

Contoh: SAQ-TU-2026-0001
        PTDA-SARPRAS-2025-0047
```

### Logika (`KodeAsetService` + `Departemen\AsetController`)
1. Ambil `kode_entitas` dari departemen pemilik (via relasi `departemen → entitas`).
2. Ambil `kode_departemen`.
3. Tahun = tahun saat ini.
4. Urutan = COUNT aset departemen di tahun ini + 1, diformat 4 digit dengan `str_pad`.
5. Pada input **bulk** (banyak unit sekaligus), urutan di-increment untuk setiap unit: `...0001`, `...0002`, dst.

> **Catatan**: Logika ini ada di dua tempat — `KodeAsetService::generate()` dan sebagian di `AsetController::generateKodeAset()`. Ada potensi race condition pada concurrent insert karena tidak menggunakan database lock atau atomic increment.

---

## 8. Generate Dokumen PDF

### Library
`barryvdh/laravel-dompdf` ^3.1 — render HTML ke PDF di server.

### Template View
Lokasi template HTML untuk PDF: `resources/views/pdf/`

```
resources/views/pdf/
├── surat-peminjaman.blade.php      # Surat peminjaman aset
├── berita-acara-mutasi.blade.php   # BA perpindahan kepemilikan aset
└── berita-acara-penghapusan.blade.php  # BA write-off aset
```

### Alur
1. Controller memanggil `Pdf::loadView('pdf.nama-template', $data)`.
2. Data yang dipass ke view mencakup record transaksi + data `TemplateSurat` entitas terkait (kop surat, nomor, dll.).
3. Jika tidak ada `TemplateSurat` untuk entitas tersebut, variabel `$template` dikirim sebagai `null` dan view menampilkan tanpa kop kustom.
4. Response dikembalikan sebagai `stream()` (tampil di browser) atau `download()`.

### Orientasi
- Surat peminjaman: portrait.
- Laporan aset (via `LaporanController`): landscape untuk mengakomodasi banyak kolom.

---

## 9. Export Excel

### Library
`maatwebsite/excel` ^3.1 — integrasi PhpSpreadsheet dengan Laravel.

### Export Class
`app/Exports/AsetExport.php` — menerima koleksi aset dan data departemen, mengimplementasikan interface `FromCollection` dan `WithHeadings`.

### Penggunaan
```php
// Di LaporanController (Admin dan Departemen)
return Excel::download(new AsetExport($aset, $departemen), 'laporan-aset.xlsx');
```

---

## 10. QR Code Aset

### Library
`simplesoftwareio/simple-qrcode` ^4.2 — generate QR code dalam format SVG.

### Konten QR Code
QR code berisi URL langsung ke halaman detail aset:
```
https://{domain}/departemen/aset/{id_aset}
```

### Penggunaan
```php
// Di Departemen\AsetController::qrcode() dan Admin\AsetController::show()
$qr = QrCode::format('svg')->size(200)->generate(route('departemen.aset.show', $aset));
```

QR code dapat dicetak sebagai label fisik dan ditempel pada aset. Saat di-scan, langsung membuka halaman detail aset di aplikasi.
