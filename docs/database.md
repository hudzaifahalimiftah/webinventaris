# Struktur Database
# Sistem Informasi Inventaris Aset — Ar Rahman Islamic Center

> **Versi dokumen**: 1.0  
> **Sumber kebenaran**: `database/migrations/` (21 file migration)  
> **Database**: MySQL  
> **Konvensi**: semua primary key bertipe UUID (non-incrementing), nama kolom menggunakan snake_case Bahasa Indonesia.  
> Untuk penjelasan konseptual relasi antar tabel, lihat [`schema.md`](./schema.md).

---

## Daftar Tabel

| # | Tabel | Keterangan Singkat |
|---|-------|--------------------|
| 1 | `entitas` | Unit/lembaga di bawah yayasan |
| 2 | `departemen` | Divisi/bagian di dalam sebuah entitas |
| 3 | `pengguna` | Akun pengguna sistem |
| 4 | `password_reset_tokens` | Token reset password (Laravel default) |
| 5 | `gedung` | Gedung fisik milik entitas |
| 6 | `lantai` | Lantai di dalam gedung |
| 7 | `ruangan` | Ruangan di dalam lantai |
| 8 | `kategori_aset` | Klasifikasi jenis aset |
| 9 | `sumber_aset` | Asal-usul perolehan aset |
| 10 | `aset` | Data inti setiap unit aset |
| 11 | `foto_aset` | Foto terlampir pada aset |
| 12 | `riwayat_aset` | Timeline event pada setiap aset |
| 13 | `pengajuan_perbaikan` | Transaksi pengajuan perbaikan aset |
| 14 | `jadwal_maintenance` | Jadwal pemeliharaan terjadwal |
| 15 | `peminjaman_aset` | Transaksi peminjaman aset antar departemen |
| 16 | `mutasi_aset` | Transaksi perpindahan kepemilikan aset |
| 17 | `penghapusan_aset` | Transaksi write-off aset |
| 18 | `sesi_stock_opname` | Sesi penghitungan fisik aset |
| 19 | `detail_stock_opname` | Hasil scan per aset dalam sebuah sesi opname |
| 20 | `notifikasi` | Notifikasi in-app per pengguna |
| 21 | `log_aktivitas` | Audit log seluruh aksi pengguna |
| 22 | `template_surat` | Template HTML kop surat per entitas |
| 23 | `cache` | Cache Laravel (tabel-based driver) |
| 24 | `cache_locks` | Locks untuk cache atomik |
| 25 | `jobs` | Queue jobs Laravel |
| 26 | `job_batches` | Batch queue jobs |
| 27 | `failed_jobs` | Queue jobs yang gagal |

---

## Detail Struktur Per Tabel

### `entitas`
*Dibuat*: `2024_01_01_000001_create_entitas_table.php`  
*Diubah*: `2026_09_02_094351_tambah_kolom_logo_ke_entitas.php` (tambah kolom `logo`)

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_entitas` | uuid | NO | — | Primary key |
| `kode_entitas` | varchar(20) | NO | — | Kode unik, hanya huruf & angka (UNIQUE) |
| `nama_entitas` | varchar(150) | NO | — | Nama lengkap entitas |
| `jenis_entitas` | enum | NO | — | `pendidikan`, `pt`, `toko`, `yayasan` |
| `induk_direktorat` | varchar(150) | YES | NULL | Nama direktorat atasan |
| `alamat` | text | YES | NULL | Alamat fisik |
| `logo` | varchar(255) | YES | NULL | Path relatif ke `storage/app/public` |
| `status_aktif` | tinyint(1) | NO | 1 | Boolean: aktif/nonaktif |
| `dibuat_pada` | timestamp | NO | CURRENT | Created at |
| `diperbarui_pada` | timestamp | YES | NULL | Updated at |

**Index**: `UNIQUE(kode_entitas)`

---

### `departemen`
*Dibuat*: `2024_01_01_000002_create_departemen_table.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_departemen` | uuid | NO | — | Primary key |
| `id_entitas` | uuid | NO | — | FK → `entitas.id_entitas` (onDelete: RESTRICT) |
| `kode_departemen` | varchar(20) | NO | — | Kode unik, huruf+angka+tanda hubung (UNIQUE) |
| `nama_departemen` | varchar(150) | NO | — | Nama lengkap departemen |
| `status_aktif` | tinyint(1) | NO | 1 | Boolean: aktif/nonaktif |
| `dibuat_pada` | timestamp | NO | CURRENT | Created at (tidak ada updated_at) |

**Index**: `UNIQUE(kode_departemen)`, `INDEX(id_entitas)`

---

### `pengguna`
*Dibuat*: `2024_01_01_000003_create_pengguna_table.php`  
*Diubah*: `2026_09_04_031553_tambah_foto_profil_ke_pengguna.php` (tambah kolom `foto_profil`)

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_pengguna` | uuid | NO | — | Primary key |
| `nama_lengkap` | varchar(150) | NO | — | |
| `email` | varchar(150) | NO | — | UNIQUE |
| `kata_sandi_hash` | varchar(255) | NO | — | Password hash bcrypt |
| `peran` | enum | NO | — | `admin_support`, `admin_departemen` |
| `id_departemen` | uuid | YES | NULL | FK → `departemen.id_departemen` (onDelete: SET NULL) |
| `nomor_telepon` | varchar(20) | YES | NULL | |
| `foto_profil` | varchar(255) | YES | NULL | Path relatif ke storage |
| `status_aktif` | tinyint(1) | NO | 1 | Boolean: aktif/nonaktif |
| `terakhir_login` | timestamp | YES | NULL | Diupdate setiap login berhasil |
| `dibuat_pada` | timestamp | NO | CURRENT | Created at (tidak ada updated_at) |
| `remember_token` | varchar(100) | YES | NULL | Laravel remember me token |

**Index**: `UNIQUE(email)`, `INDEX(id_departemen)`

---

### `password_reset_tokens`
*Dibuat*: bersama tabel pengguna (Laravel Breeze default)

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `email` | varchar(255) | NO | — | Primary key |
| `token` | varchar(255) | NO | — | |
| `created_at` | timestamp | YES | NULL | |

---

### `gedung`
*Dibuat*: `2024_01_01_000004_create_gedung_lantai_ruangan_table.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_gedung` | uuid | NO | — | Primary key |
| `id_entitas` | uuid | NO | — | FK → `entitas.id_entitas` (onDelete: CASCADE) |
| `nama_gedung` | varchar(100) | NO | — | |

**Index**: `INDEX(id_entitas)`

---

### `lantai`
*Dibuat*: `2024_01_01_000004_create_gedung_lantai_ruangan_table.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_lantai` | uuid | NO | — | Primary key |
| `id_gedung` | uuid | NO | — | FK → `gedung.id_gedung` (onDelete: CASCADE) |
| `nama_lantai` | varchar(50) | NO | — | Misal: "Lantai 1", "Basement" |
| `urutan` | int | NO | 1 | Angka urut untuk sorting tampilan |

**Index**: `INDEX(id_gedung)`

---

### `ruangan`
*Dibuat*: `2024_01_01_000004_create_gedung_lantai_ruangan_table.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_ruangan` | uuid | NO | — | Primary key |
| `id_lantai` | uuid | NO | — | FK → `lantai.id_lantai` (onDelete: CASCADE) |
| `id_departemen` | uuid | NO | — | FK → `departemen.id_departemen` (onDelete: RESTRICT) |
| `nama_ruangan` | varchar(100) | NO | — | |

**Index**: `INDEX(id_lantai)`, `INDEX(id_departemen)`

---

### `kategori_aset`
*Dibuat*: `2024_01_01_000005_create_kategori_sumber_dana_table.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_kategori` | uuid | NO | — | Primary key |
| `nama_kategori` | varchar(100) | NO | — | |
| `id_entitas` | uuid | YES | NULL | FK → `entitas.id_entitas` (onDelete: CASCADE). NULL = kategori global semua entitas |

**Index**: `INDEX(id_entitas)`

---

### `sumber_aset`
*Catatan*: Tabel ini awalnya bernama `sumber_dana` dengan kolom `id_sumber_dana` dan `nama_sumber_dana`. Di-rename via migration `2024_01_02_000001_rename_sumber_dana_to_sumber_aset.php`.

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_sumber_aset` | uuid | NO | — | Primary key (di-rename dari `id_sumber_dana`) |
| `nama_sumber_aset` | varchar(100) | NO | — | (di-rename dari `nama_sumber_dana`) |

---

### `aset`
*Dibuat*: `2024_01_01_000006_create_aset_table.php`  
*Index performa ditambah*: `2026_09_02_100134_tambah_index_performa.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_aset` | uuid | NO | — | Primary key |
| `kode_aset` | varchar(50) | NO | — | Auto-generate: `{ENT}-{DEPT}-{YYYY}-{NNNN}` (UNIQUE) |
| `nama_aset` | varchar(150) | NO | — | |
| `id_kategori` | uuid | NO | — | FK → `kategori_aset.id_kategori` (onDelete: RESTRICT) |
| `id_departemen_pemilik` | uuid | NO | — | FK → `departemen.id_departemen` (onDelete: RESTRICT) |
| `id_ruangan` | uuid | YES | NULL | FK → `ruangan.id_ruangan` (onDelete: SET NULL) |
| `merk` | varchar(100) | YES | NULL | |
| `nomor_seri` | varchar(100) | YES | NULL | |
| `tanggal_perolehan` | date | YES | NULL | |
| `harga_perolehan` | decimal(15,2) | YES | NULL | |
| `id_sumber_aset` | uuid | YES | NULL | FK → `sumber_aset.id_sumber_aset` (onDelete: SET NULL) |
| `masa_manfaat_tahun` | int | YES | NULL | Untuk kalkulasi penyusutan garis lurus |
| `nilai_residu` | decimal(15,2) | YES | NULL | Nilai sisa akhir masa manfaat |
| `kondisi` | enum | NO | `baik` | `baik`, `rusak_ringan`, `rusak_berat` |
| `status` | enum | NO | `tersedia` | `tersedia`, `dipinjam`, `dalam_perbaikan`, `dihapuskan` |
| `keterangan` | text | YES | NULL | Catatan bebas |
| `dibuat_oleh` | uuid | NO | — | FK → `pengguna.id_pengguna` (onDelete: RESTRICT) |
| `dibuat_pada` | timestamp | NO | CURRENT | Created at |
| `diperbarui_pada` | timestamp | YES | NULL | Updated at |

**Index**:
| Nama Index | Kolom | Tipe |
|------------|-------|------|
| `UNIQUE(kode_aset)` | `kode_aset` | UNIQUE |
| `idx_aset_kondisi` | `kondisi` | INDEX |
| `idx_aset_status` | `status` | INDEX |
| `idx_aset_dept_pemilik` | `id_departemen_pemilik` | INDEX |
| `idx_aset_dept_status` | `(id_departemen_pemilik, status)` | INDEX KOMPOSIT |
| `idx_aset_dept_kondisi` | `(id_departemen_pemilik, kondisi)` | INDEX KOMPOSIT |
| `idx_aset_nama` | `nama_aset` | INDEX |

---

### `foto_aset`
*Dibuat*: `2024_01_01_000006_create_aset_table.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_foto` | uuid | NO | — | Primary key |
| `id_aset` | uuid | NO | — | FK → `aset.id_aset` (onDelete: CASCADE) |
| `url_foto` | varchar(255) | NO | — | Path relatif ke storage/app/public |
| `jenis_foto` | enum | NO | — | `awal`, `kerusakan`, `perbaikan_selesai`, `opname` |
| `dibuat_pada` | timestamp | NO | CURRENT | Created at (tidak ada updated_at) |

**Index**: `INDEX(id_aset)`

---

### `riwayat_aset`
*Dibuat*: `2024_01_01_000006_create_aset_table.php`  
*Index performa ditambah*: `2026_09_02_100134_tambah_index_performa.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_riwayat` | uuid | NO | — | Primary key |
| `id_aset` | uuid | NO | — | FK → `aset.id_aset` (onDelete: CASCADE) |
| `jenis_aktivitas` | enum | NO | — | `input`, `edit`, `perbaikan`, `peminjaman`, `mutasi`, `penghapusan`, `opname` |
| `keterangan` | text | YES | NULL | Deskripsi event |
| `id_referensi` | uuid | YES | NULL | UUID ke record transaksi terkait (polimorfis, tanpa FK constraint) |
| `id_pengguna` | uuid | NO | — | FK → `pengguna.id_pengguna` (onDelete: RESTRICT) |
| `dibuat_pada` | timestamp | NO | CURRENT | Created at (tidak ada updated_at) |

**Index**:
| Nama Index | Kolom |
|------------|-------|
| `INDEX(id_aset)` | `id_aset` |
| `idx_riwayat_aset_tgl` | `(id_aset, dibuat_pada)` KOMPOSIT |

---

### `pengajuan_perbaikan`
*Dibuat*: `2024_01_01_000007_create_pengajuan_perbaikan_table.php`  
*Index performa ditambah*: `2026_09_02_100134_tambah_index_performa.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_pengajuan` | uuid | NO | — | Primary key |
| `id_aset` | uuid | NO | — | FK → `aset.id_aset` (onDelete: RESTRICT) |
| `id_departemen_pengaju` | uuid | NO | — | FK → `departemen.id_departemen` (onDelete: RESTRICT) |
| `deskripsi_kerusakan` | text | NO | — | |
| `estimasi_biaya` | decimal(15,2) | YES | NULL | Estimasi biaya perbaikan |
| `status` | enum | NO | `diajukan` | `diajukan`, `diverifikasi`, `ditolak`, `dalam_perbaikan`, `selesai` |
| `tanggal_pengajuan` | timestamp | NO | CURRENT | |
| `id_pengaju` | uuid | NO | — | FK → `pengguna.id_pengguna` (onDelete: RESTRICT) |
| `id_verifikator` | uuid | YES | NULL | FK → `pengguna.id_pengguna` (onDelete: SET NULL); diisi Admin Support |
| `tanggal_verifikasi` | timestamp | YES | NULL | |
| `catatan_verifikasi` | text | YES | NULL | Wajib diisi jika ditolak |
| `vendor_teknisi` | varchar(150) | YES | NULL | Nama vendor/teknisi perbaikan |
| `biaya_aktual` | decimal(15,2) | YES | NULL | Biaya realisasi |
| `tanggal_selesai` | timestamp | YES | NULL | |

**Index**:
| Nama Index | Kolom |
|------------|-------|
| `idx_perbaikan_status` | `status` |
| `idx_perbaikan_dept` | `id_departemen_pengaju` |
| `idx_perbaikan_dept_status` | `(id_departemen_pengaju, status)` KOMPOSIT |

---

### `jadwal_maintenance`
*Dibuat*: `2024_01_01_000008_create_jadwal_maintenance_table.php`  
*Index performa ditambah*: `2026_09_02_100134_tambah_index_performa.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_jadwal` | uuid | NO | — | Primary key |
| `id_aset` | uuid | NO | — | FK → `aset.id_aset` (onDelete: CASCADE) |
| `jenis_maintenance` | varchar(100) | NO | — | Misal: "Servis AC", "Kalibrasi" |
| `interval_hari` | int | NO | — | Frekuensi: misal 90 = setiap 3 bulan |
| `tanggal_terakhir_servis` | date | YES | NULL | Diisi saat tandai selesai |
| `tanggal_berikutnya` | date | NO | — | Dihitung: `tanggal_terakhir_servis + interval_hari` |
| `status_aktif` | tinyint(1) | NO | 1 | Soft-disable: false = tidak aktif |

**Index**:
| Nama Index | Kolom |
|------------|-------|
| `idx_maintenance_tgl` | `tanggal_berikutnya` |
| `idx_maintenance_aktif` | `status_aktif` |
| `idx_maintenance_aktif_tgl` | `(status_aktif, tanggal_berikutnya)` KOMPOSIT |

---

### `peminjaman_aset`
*Dibuat*: `2024_01_01_000009_create_peminjaman_aset_table.php`  
*Index performa ditambah*: `2026_09_02_100134_tambah_index_performa.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_peminjaman` | uuid | NO | — | Primary key |
| `id_aset` | uuid | NO | — | FK → `aset.id_aset` (onDelete: RESTRICT) |
| `id_departemen_peminjam` | uuid | NO | — | FK → `departemen.id_departemen` (onDelete: RESTRICT) |
| `id_departemen_pemilik` | uuid | NO | — | FK → `departemen.id_departemen` (onDelete: RESTRICT) |
| `nomor_surat_peminjaman` | varchar(50) | NO | — | Auto-generate: `PINJAM/YYYY/MM/NNNN` (UNIQUE) |
| `tanggal_pinjam` | date | NO | — | |
| `tanggal_rencana_kembali` | date | NO | — | Tanggal yang disepakati |
| `tanggal_kembali_aktual` | date | YES | NULL | Diisi saat dikembalikan |
| `kondisi_saat_pinjam` | varchar(50) | YES | NULL | |
| `kondisi_saat_kembali` | varchar(50) | YES | NULL | |
| `status` | enum | NO | `diajukan` | `diajukan`, `disetujui`, `ditolak`, `dipinjam`, `dikembalikan` |
| `id_pengaju` | uuid | NO | — | FK → `pengguna.id_pengguna` (onDelete: RESTRICT) |
| `id_penyetuju` | uuid | YES | NULL | FK → `pengguna.id_pengguna` (onDelete: SET NULL) |
| `catatan` | text | YES | NULL | |

**Index**:
| Nama Index | Kolom |
|------------|-------|
| `UNIQUE(nomor_surat_peminjaman)` | `nomor_surat_peminjaman` |
| `idx_pinjam_status` | `status` |
| `idx_pinjam_peminjam` | `id_departemen_peminjam` |
| `idx_pinjam_pemilik` | `id_departemen_pemilik` |
| `idx_pinjam_peminjam_status` | `(id_departemen_peminjam, status)` KOMPOSIT |
| `idx_pinjam_pemilik_status` | `(id_departemen_pemilik, status)` KOMPOSIT |
| `idx_pinjam_tgl_kembali` | `tanggal_rencana_kembali` |

---

### `mutasi_aset`
*Dibuat*: `2024_01_01_000010_create_mutasi_aset_table.php`  
*Index performa ditambah*: `2026_09_02_100134_tambah_index_performa.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_mutasi` | uuid | NO | — | Primary key |
| `id_aset` | uuid | NO | — | FK → `aset.id_aset` (onDelete: RESTRICT) |
| `id_departemen_asal` | uuid | NO | — | FK → `departemen.id_departemen` (onDelete: RESTRICT) |
| `id_departemen_tujuan` | uuid | NO | — | FK → `departemen.id_departemen` (onDelete: RESTRICT) |
| `nomor_berita_acara` | varchar(50) | NO | — | Auto-generate: `BA-MUTASI/YYYY/MM/NNNN` (UNIQUE) |
| `alasan_mutasi` | text | NO | — | |
| `status` | enum | NO | `diajukan` | `diajukan`, `disetujui`, `ditolak` |
| `id_pengaju` | uuid | NO | — | FK → `pengguna.id_pengguna` (onDelete: RESTRICT) |
| `id_penyetuju` | uuid | YES | NULL | FK → `pengguna.id_pengguna` (onDelete: SET NULL); Admin Support |
| `tanggal_pengajuan` | timestamp | NO | CURRENT | |
| `tanggal_persetujuan` | timestamp | YES | NULL | |

**Index**:
| Nama Index | Kolom |
|------------|-------|
| `UNIQUE(nomor_berita_acara)` | `nomor_berita_acara` |
| `idx_mutasi_status` | `status` |
| `idx_mutasi_asal` | `id_departemen_asal` |
| `idx_mutasi_tujuan` | `id_departemen_tujuan` |

---

### `penghapusan_aset`
*Dibuat*: `2024_01_01_000011_create_penghapusan_aset_table.php`  
*Index performa ditambah*: `2026_09_02_100134_tambah_index_performa.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_penghapusan` | uuid | NO | — | Primary key |
| `id_aset` | uuid | NO | — | FK → `aset.id_aset` (onDelete: RESTRICT) |
| `alasan_penghapusan` | text | NO | — | |
| `nomor_berita_acara` | varchar(50) | NO | — | Auto-generate: `BA-HAPUS/YYYY/MM/NNNN` (UNIQUE) |
| `status` | enum | NO | `diajukan` | `diajukan`, `disetujui`, `ditolak` |
| `id_pengaju` | uuid | NO | — | FK → `pengguna.id_pengguna` (onDelete: RESTRICT) |
| `id_penyetuju` | uuid | YES | NULL | FK → `pengguna.id_pengguna` (onDelete: SET NULL); Admin Support |
| `tanggal_pengajuan` | timestamp | NO | CURRENT | |
| `tanggal_persetujuan` | timestamp | YES | NULL | |

**Index**:
| Nama Index | Kolom |
|------------|-------|
| `UNIQUE(nomor_berita_acara)` | `nomor_berita_acara` |
| `idx_hapus_status` | `status` |

---

### `sesi_stock_opname`
*Dibuat*: `2024_01_01_000012_create_stock_opname_table.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_sesi` | uuid | NO | — | Primary key |
| `id_departemen` | uuid | NO | — | FK → `departemen.id_departemen` (onDelete: RESTRICT) |
| `nama_sesi` | varchar(100) | NO | — | Misal: "Opname Semester 1 2026" |
| `tanggal_mulai` | date | NO | — | |
| `tanggal_selesai` | date | YES | NULL | Diisi saat sesi ditutup |
| `status` | enum | NO | `berjalan` | `berjalan`, `selesai` |
| `id_pembuat` | uuid | NO | — | FK → `pengguna.id_pengguna` (onDelete: RESTRICT) |

**Index**: `INDEX(id_departemen)`

---

### `detail_stock_opname`
*Dibuat*: `2024_01_01_000012_create_stock_opname_table.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_detail` | uuid | NO | — | Primary key |
| `id_sesi` | uuid | NO | — | FK → `sesi_stock_opname.id_sesi` (onDelete: CASCADE) |
| `id_aset` | uuid | YES | NULL | FK → `aset.id_aset` (onDelete: SET NULL). NULL jika `tidak_terdaftar` |
| `status_temuan` | enum | NO | — | `ditemukan`, `tidak_ditemukan`, `tidak_terdaftar` |
| `kondisi_ditemukan` | varchar(50) | YES | NULL | Kondisi fisik saat di-scan |
| `catatan` | text | YES | NULL | |
| `dipindai_pada` | timestamp | NO | CURRENT | Waktu scan |

**Index**: `INDEX(id_sesi)`, `INDEX(id_aset)`

---

### `notifikasi`
*Dibuat*: `2024_01_01_000013_create_notifikasi_table.php`  
*Index performa ditambah*: `2026_09_02_100134_tambah_index_performa.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_notifikasi` | uuid | NO | — | Primary key |
| `id_pengguna` | uuid | NO | — | FK → `pengguna.id_pengguna` (onDelete: CASCADE) |
| `judul` | varchar(150) | NO | — | Judul singkat notifikasi |
| `pesan` | text | NO | — | Isi pesan lengkap |
| `jenis` | varchar(50) | NO | — | `perbaikan`, `peminjaman`, `mutasi`, `maintenance`, `opname`, `penghapusan` |
| `sudah_dibaca` | tinyint(1) | NO | 0 | Boolean: sudah/belum dibaca |
| `tautan_terkait` | varchar(255) | YES | NULL | URL route terkait (untuk redirect saat dibuka) |
| `dibuat_pada` | timestamp | NO | CURRENT | Created at |

**Index**:
| Nama Index | Kolom |
|------------|-------|
| `idx_notif_dibaca` | `sudah_dibaca` |
| `idx_notif_pengguna_dibaca` | `(id_pengguna, sudah_dibaca)` KOMPOSIT |
| `idx_notif_dibuat` | `dibuat_pada` |

---

### `log_aktivitas`
*Dibuat*: `2024_01_01_000014_create_log_aktivitas_table.php`  
*Index performa ditambah*: `2026_09_02_100134_tambah_index_performa.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_log` | uuid | NO | — | Primary key |
| `id_pengguna` | uuid | YES | NULL | FK → `pengguna.id_pengguna` (onDelete: SET NULL) |
| `aksi` | varchar(50) | NO | — | `tambah`, `ubah`, `hapus`, `setujui`, `tolak` |
| `modul` | varchar(50) | NO | — | Nama tabel/modul: `aset`, `departemen`, `perbaikan`, dll. |
| `id_referensi` | uuid | YES | NULL | UUID record yang diaksi (polimorfis, tanpa FK constraint) |
| `detail_perubahan` | json | YES | NULL | Data `before`/`after` dalam format JSON |
| `alamat_ip` | varchar(50) | YES | NULL | IP address pengguna |
| `dibuat_pada` | timestamp | NO | CURRENT | Created at |

**Index**:
| Nama Index | Kolom |
|------------|-------|
| `idx_log_pengguna` | `id_pengguna` |
| `idx_log_tgl` | `dibuat_pada` |

---

### `template_surat`
*Dibuat*: `2024_01_01_000015_create_template_surat_table.php`

| Kolom | Tipe | Nullable | Default | Keterangan |
|-------|------|----------|---------|------------|
| `id_template` | uuid | NO | — | Primary key |
| `id_entitas` | uuid | NO | — | FK → `entitas.id_entitas` (onDelete: CASCADE) |
| `jenis_surat` | enum | NO | — | `peminjaman`, `berita_acara_mutasi`, `berita_acara_penghapusan` |
| `nama_template` | varchar(100) | NO | — | Label deskriptif |
| `konten_template` | text | NO | — | HTML dengan placeholder variabel |

**Index**: `INDEX(id_entitas)`, `UNIQUE(id_entitas, jenis_surat)` — satu template per jenis per entitas

---

### Tabel Sistem Laravel

#### `cache` & `cache_locks`
Digunakan oleh `CacheService` untuk menyimpan data master (kategori, sumber aset) dengan TTL 3600 detik.

#### `jobs`, `job_batches`, `failed_jobs`
Queue system Laravel. Saat ini queue dijalankan dengan `php artisan queue:listen` (bukan persistent worker). Digunakan jika ada background job yang dijadwalkan.

---

## Data Awal (Seeder)

Urutan eksekusi: `EntitasSeeder` → `DepartemenSeeder` → `PenggunaSeeder` → `MasterDataSeeder`

### Entitas (6 record)
| `kode_entitas` | `nama_entitas` | `jenis_entitas` |
|----------------|----------------|-----------------|
| SAQ | Sekolah Alam Qurani Ar Rahman | `pendidikan` |
| PTDA | Pesantren Tahfidz dan Digital Ar Rahman | `pendidikan` |
| LPQA | Lembaga Pendidikan Al Quran Ar Rahman | `pendidikan` |
| AMW | PT Assalam Mitra Wisata (Travel Umroh) | `pt` |
| PSF | PT PSF Medika | `pt` |
| TPM | Toko Plastik 7 Menara | `toko` |

### Departemen
| Entitas | Departemen yang Dibuat | Kode Contoh |
|---------|------------------------|-------------|
| SAQ, PTDA, LPQA | TU, SARPRAS, KEU, OPS (4 dept) | `SAQ-TU`, `SAQ-SARPRAS`, ... |
| AMW, PSF | OPS, KEU, SARPRAS (3 dept) | `AMW-OPS`, ... |
| TPM | OPS, KEU (2 dept) | `TPM-OPS`, ... |

Total: 4×3 + 3×2 + 2×1 = **20 departemen**

### Pengguna Awal
| Email | Peran | Departemen |
|-------|-------|------------|
| `admin@arrahman.id` | `admin_support` | — |
| `saq.tu@arrahman.id` | `admin_departemen` | SAQ-TU |
| `saq.sarpras@arrahman.id` | `admin_departemen` | SAQ-SARPRAS |
| `{kode.dept.lowercase}@arrahman.id` | `admin_departemen` | (masing-masing) |
| ... (20 total admin departemen) | | |

Password default semua seeder: `password`

### Sumber Aset (5 record)
`Pembelian`, `Hibah/Donasi`, `Wakaf`, `Bantuan Pemerintah`, `Lainnya`

### Kategori Aset
**Global (id_entitas = NULL) — 8 kategori:**
Elektronik, Furnitur, Kendaraan, Peralatan Kantor, Peralatan Kebersihan, Peralatan Keamanan, Peralatan Dapur, Lainnya

**Khusus entitas pendidikan (SAQ, PTDA, LPQA) — 5 kategori per entitas:**
Kitab/Mushaf, Alat Peraga, Alat Tahfidz, Peralatan Lab, Buku Perpustakaan

**Khusus AMW — 3 kategori:**
Perlengkapan Jamaah, Peralatan Tour, Dokumen Perjalanan

---

## Catatan Migrasi

| Migration | Perubahan |
|-----------|-----------|
| `2024_01_02_000001_rename_sumber_dana_to_sumber_aset` | Drop FK → rename tabel `sumber_dana` → `sumber_aset` → rename kolom → tambah FK baru. **Model `SumberDana` masih ada sebagai legacy** — gunakan `SumberAset` untuk kode baru. |
| `2026_09_02_094351_tambah_kolom_logo_ke_entitas` | Tambah kolom `logo varchar(255) nullable` ke tabel `entitas`. |
| `2026_09_02_100134_tambah_index_performa` | Tambah 15+ index performa pada tabel: `aset`, `pengajuan_perbaikan`, `peminjaman_aset`, `mutasi_aset`, `penghapusan_aset`, `jadwal_maintenance`, `notifikasi`, `log_aktivitas`, `riwayat_aset`. |
| `2026_09_04_031553_tambah_foto_profil_ke_pengguna` | Tambah kolom `foto_profil varchar(255) nullable` ke tabel `pengguna`. |
