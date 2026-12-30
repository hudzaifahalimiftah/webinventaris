# Product Requirements Document (PRD)
# Sistem Informasi Inventaris Aset — Ar Rahman Islamic Center

> **Versi dokumen**: 1.0  
> **Status**: Live (production-ready)  
> **Sumber kebenaran**: kode aktual di `app/`, `routes/`, `database/`

---

## 1. Latar Belakang & Tujuan

Ar Rahman Islamic Center adalah sebuah yayasan yang menaungi tujuh unit usaha dan lembaga pendidikan:

| Kode | Nama | Jenis |
|------|------|-------|
| SAQ | Sekolah Alam Qurani Ar Rahman | Pendidikan |
| PTDA | Pesantren Tahfidz dan Digital Ar Rahman | Pendidikan |
| LPQA | Lembaga Pendidikan Al Quran Ar Rahman | Pendidikan |
| AMW | PT Assalam Mitra Wisata (Travel Umroh) | PT |
| PSF | PT PSF Medika | PT |
| TPM | Toko Plastik 7 Menara | Toko |

Sebelum sistem ini ada, pencatatan aset dilakukan secara manual (spreadsheet) per unit, sehingga tidak ada visibilitas lintas entitas, mudah terjadi data ganda, dan tidak ada jejak audit perubahan aset.

**Tujuan sistem ini:**
1. Menyediakan satu sumber kebenaran untuk seluruh aset fisik milik yayasan dan unit-unitnya.
2. Memberikan Admin Support (kantor pusat) visibilitas penuh atas aset semua departemen, dengan kemampuan verifikasi pengajuan.
3. Memberdayakan setiap departemen untuk mengelola aset mereka sendiri secara mandiri, dengan batasan hak akses yang jelas.
4. Menyediakan jejak audit lengkap atas seluruh pergerakan dan perubahan kondisi aset.
5. Memudahkan pelaporan berkala dan ekspor data untuk keperluan manajemen.

---

## 2. Aktor & Tanggung Jawab

### 2.1 Admin Support (Superadmin Pusat)

Admin Support adalah satu akun pusat yang mewakili kantor manajemen yayasan. Bertanggung jawab atas:

- **Konfigurasi sistem**: mengelola master data entitas, departemen, pengguna, kategori aset, sumber aset, gedung/lantai/ruangan, dan template surat.
- **Verifikasi pengajuan**: menyetujui atau menolak pengajuan perbaikan, mutasi, dan penghapusan aset dari departemen.
- **Visibilitas lintas departemen**: dapat melihat (read-only) seluruh aset dari semua departemen tanpa filter.
- **Impersonasi departemen**: dapat masuk ke tampilan departemen manapun untuk melihat konteks yang sama seperti admin departemen tersebut, tanpa mengganti akun.
- **Laporan global**: mengekspor laporan aset lintas departemen dalam format PDF dan Excel.
- **Log aktivitas**: memonitor semua aksi yang dilakukan seluruh pengguna di sistem.

### 2.2 Admin Departemen

Satu akun per departemen yang dibuat otomatis saat Admin Support membuat departemen baru. Bertanggung jawab atas:

- **Manajemen aset departemen**: menginput, mengedit, dan melihat aset milik departemennya sendiri.
- **Pengajuan ke pusat**: mengajukan perbaikan, mutasi ke departemen lain, dan penghapusan aset (semua membutuhkan persetujuan Admin Support).
- **Manajemen mandiri**: mengelola jadwal maintenance, menerima/menolak permintaan peminjaman dari departemen lain, melakukan stock opname.
- **Laporan departemen**: mengekspor laporan aset milik departemennya sendiri.

---

## 3. Fitur Utama Per Role

### Admin Support

| Modul | Aksi yang Tersedia |
|-------|--------------------|
| **Entitas** | Buat, lihat, edit, hapus entitas; upload/hapus logo entitas |
| **Departemen** | Buat (sekaligus membuat akun admin departemen otomatis), lihat, edit, hapus departemen |
| **Pengguna** | Buat, lihat, edit, nonaktifkan (soft-disable) pengguna |
| **Kategori Aset** | CRUD kategori aset (global atau per-entitas) |
| **Sumber Aset** | CRUD master sumber aset (Pembelian, Hibah, Wakaf, dll.) |
| **Gedung / Lantai / Ruangan** | CRUD hierarki lokasi fisik dengan urutan tampilan |
| **Template Surat** | CRUD template HTML per entitas untuk 3 jenis surat |
| **Verifikasi Perbaikan** | Setujui / tolak / tandai selesai pengajuan perbaikan |
| **Verifikasi Mutasi** | Setujui / tolak pengajuan mutasi aset antar departemen |
| **Verifikasi Penghapusan** | Setujui / tolak pengajuan penghapusan (write-off) aset |
| **Lihat Semua Aset** | Lihat dan filter aset seluruh departemen (read-only) |
| **Log Aktivitas** | Lihat riwayat semua aksi pengguna dengan filter |
| **Laporan Global** | Export PDF dan Excel aset lintas departemen |
| **Impersonasi** | Masuk ke tampilan departemen manapun tanpa ganti akun |

### Admin Departemen

| Modul | Aksi yang Tersedia |
|-------|--------------------|
| **Aset** | Input tunggal & bulk (multi-unit), lihat, edit, lihat riwayat, cetak QR code |
| **Perbaikan** | Ajukan perbaikan, upload foto kerusakan, batalkan jika belum diverifikasi |
| **Maintenance** | CRUD jadwal maintenance terjadwal, tandai selesai (otomatis jadwal ulang) |
| **Peminjaman** | Cari aset tersedia dari dept lain, ajukan peminjaman, setujui/tolak permintaan masuk, catat pengembalian, cetak surat peminjaman PDF |
| **Mutasi** | Ajukan mutasi ke departemen lain, cetak berita acara (setelah disetujui) |
| **Penghapusan** | Ajukan write-off aset, cetak berita acara (setelah disetujui) |
| **Stock Opname** | Buat sesi opname, scan QR/barcode aset, tutup sesi, lihat laporan temuan |
| **Laporan** | Export PDF dan Excel aset departemen sendiri |
| **Notifikasi** | Lihat notifikasi masuk, tandai dibaca, buka tautan terkait |

---

## 4. Alur Bisnis Kunci

### 4.1 Siklus Hidup Aset

```
Input Aset
    ↓
[Status: tersedia, Kondisi: baik]
    ↓
┌───────────────┬─────────────────┬──────────────┬─────────────────────┐
│  Peminjaman   │   Perbaikan     │   Mutasi     │    Penghapusan      │
│               │                 │              │                     │
│ tersedia      │ rusak_ringan /  │ pindah ke    │ write-off,          │
│ → dipinjam    │ rusak_berat     │ dept lain    │ status dihapuskan   │
│ → tersedia    │ → dalam_        │              │ (tidak dapat        │
│               │ perbaikan       │              │  dipulihkan)        │
│               │ → tersedia      │              │                     │
└───────────────┴─────────────────┴──────────────┴─────────────────────┘
    ↓
Stock Opname (verifikasi fisik berkala)
```

### 4.2 Alur Perbaikan
1. Admin Departemen mengajukan perbaikan → kondisi aset otomatis berubah ke `rusak_ringan` → notifikasi dikirim ke Admin Support.
2. Admin Support **menyetujui** → status pengajuan `diverifikasi`, aset.status → `dalam_perbaikan`.
3. Admin Support **menyelesaikan** → status `selesai`, aset kembali ke `tersedia`, kondisi direset ke `baik`, riwayat aset dibuat.
4. Jika **ditolak** → Admin Support wajib mengisi catatan penolakan, notifikasi dikirim ke pengaju.

### 4.3 Alur Peminjaman
1. Admin Departemen mencari aset tersedia milik departemen lain, lalu mengajukan peminjaman.
2. `PeminjamanService::ajukan()` memvalidasi aset berstatus `tersedia` dan bukan milik departemen sendiri, lalu generate nomor surat `PINJAM/YYYY/MM/NNNN` dan mengirim notifikasi ke dept pemilik.
3. Dept pemilik **menyetujui** → aset.status → `dipinjam`.
4. Dept pemilik atau peminjam mencatat **pengembalian** → aset.status kembali ke `tersedia`.
5. Surat peminjaman dapat dicetak dalam format PDF menggunakan template entitas terkait.

### 4.4 Alur Mutasi
1. Admin Departemen mengajukan mutasi ke departemen tujuan → generate nomor BA `BA-MUTASI/YYYY/MM/NNNN` → notifikasi ke Admin Support.
2. Admin Support **menyetujui** → `aset.id_departemen_pemilik` diperbarui ke departemen tujuan, riwayat dibuat.
3. Berita acara dapat dicetak hanya setelah status `disetujui`.

### 4.5 Alur Penghapusan (Write-off)
1. Admin Departemen mengajukan penghapusan → generate nomor BA `BA-HAPUS/YYYY/MM/NNNN` → notifikasi ke Admin Support.
2. Admin Support **menyetujui** → `aset.status` → `dihapuskan` (tidak bisa dipulihkan).
3. Aset masih ada di database untuk keperluan audit, tidak pernah dihapus secara fisik (hard delete).

### 4.6 Alur Stock Opname
1. Admin Departemen membuat sesi baru (tidak bisa ada 2 sesi berjalan bersamaan).
2. Scan QR code aset satu per satu → sistem mencatat `ditemukan`, `tidak_ditemukan`, atau `tidak_terdaftar`.
3. Admin menutup sesi → aset yang belum di-scan otomatis dicatat sebagai `tidak_ditemukan`.
4. Laporan breakdown tersedia untuk ditinjau.

### 4.7 Reminder Otomatis (Scheduler)
- **Reminder Maintenance**: notifikasi dikirim ke admin departemen N hari sebelum jadwal maintenance jatuh tempo (default: 7 hari).
- **Reminder Peminjaman**: notifikasi dikirim ke pengaju N hari sebelum tanggal rencana kembali (default: 3 hari), atau "terlambat" jika sudah lewat.

---

## 5. Batasan & Asumsi

| # | Batasan / Asumsi |
|---|------------------|
| 1 | **Isolasi data departemen**: Admin Departemen hanya bisa melihat dan mengelola aset dengan `id_departemen_pemilik` yang cocok dengan akun mereka. Tidak ada akses lintas departemen kecuali untuk fitur peminjaman (bisa melihat aset tersedia dept lain). |
| 2 | **Format email Admin Departemen wajib Gmail**: validasi regex `@gmail.com` diterapkan pada saat pembuatan departemen. Admin Support tidak dibatasi format email. |
| 3 | **Satu akun per departemen**: sistem tidak mendukung beberapa pengguna `admin_departemen` dalam satu departemen. |
| 4 | **Aset berbasis per-unit**: setiap unit fisik adalah satu record aset dengan `kode_aset` uniknya sendiri. Tidak ada sistem kuantitas/stok jumlah — jika ada 10 kursi, ada 10 record aset. |
| 5 | **Aset tidak dapat dihapus secara fisik**: penghapusan selalu melalui alur write-off yang membutuhkan persetujuan. Data tetap ada di DB untuk audit. |
| 6 | **Perbaikan tidak reversibel dari departemen**: setelah pengajuan perbaikan dikirim dan disetujui pusat, hanya Admin Support yang dapat mengubah statusnya. |
| 7 | **Template surat per entitas**: setiap entitas memiliki template surat kop sendiri. Jika template tidak dikonfigurasi, surat tetap dapat dicetak tanpa kop kustom. |
| 8 | **Notifikasi in-app only**: sistem tidak mengirim email atau push notification. Semua notifikasi hanya tersimpan di database dan ditampilkan di dalam aplikasi. |
| 9 | **Satu sesi stock opname per waktu**: sebuah departemen tidak dapat menjalankan dua sesi stock opname secara bersamaan. |
| 10 | **Hierarki lokasi**: lokasi fisik aset mengikuti hierarki Gedung → Lantai → Ruangan. Gedung dan ruangan terikat ke entitas/departemen tertentu. |

---

## 6. Kriteria Sukses

Sistem dianggap berhasil dipakai jika:

1. **Semua aset tercatat**: setiap departemen dari 6 entitas telah menginput seluruh aset fisik mereka ke sistem.
2. **Alur pengajuan berjalan**: perbaikan, mutasi, dan penghapusan diproses melalui sistem, bukan via WhatsApp/spreadsheet.
3. **Tidak ada data ganda**: kode aset unik mencegah pencatatan aset yang sama dua kali.
4. **Admin Support memiliki visibilitas penuh**: dapat melihat kondisi, status, dan nilai aset seluruh entitas kapan saja tanpa harus menghubungi admin masing-masing.
5. **Laporan siap pakai**: Admin Support dan Admin Departemen dapat menghasilkan laporan PDF/Excel tanpa bantuan teknis.
6. **Audit trail lengkap**: setiap perubahan penting pada aset tercatat di `riwayat_aset` dan `log_aktivitas`.
7. **Reminder berjalan**: jadwal maintenance dan jatuh tempo peminjaman diingatkan secara otomatis melalui notifikasi in-app.
