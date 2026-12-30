# Data Model — Schema Konseptual
# Sistem Informasi Inventaris Aset — Ar Rahman Islamic Center

> **Versi dokumen**: 1.0  
> **Sumber kebenaran**: `app/Models/`, `database/migrations/`  
> Dokumen ini menjelaskan *mengapa* data dimodelkan seperti ini. Untuk detail teknis kolom per tabel, lihat [`database.md`](./database.md).

---

## 1. Gambaran Besar — Narasi Relasi

Sistem dibangun di atas hierarki organisasi yang mencerminkan struktur nyata yayasan:

**Satu Entitas** (misal: Sekolah Alam Qurani) menaungi **banyak Departemen** (TU, SARPRAS, KEU, OPS). Setiap departemen memiliki satu **Pengguna** bertipe `admin_departemen` yang bertanggung jawab mengelolanya.

**Setiap Aset** dimiliki oleh tepat satu Departemen (`id_departemen_pemilik`). Aset juga diklasifikasikan ke dalam **Kategori Aset** — kategori bisa bersifat global (berlaku semua entitas) atau spesifik per entitas. Aset memiliki sumber pendanaan yang dicatat melalui **Sumber Aset** (Pembelian, Hibah, Wakaf, dll.).

Secara fisik, aset ditempatkan di **Ruangan**, yang merupakan bagian dari **Lantai**, yang merupakan bagian dari **Gedung**. Gedung terikat ke Entitas, sedangkan Ruangan terikat ke Departemen — mencerminkan kenyataan bahwa sebuah gedung bisa dipakai banyak departemen dari entitas yang sama.

**Seluruh pergerakan dan perubahan penting pada aset** — perbaikan, peminjaman, mutasi, penghapusan, opname — direkam sebagai entitas transaksi tersendiri (bukan overwrite data aset). Ini memastikan jejak audit tidak pernah hilang.

---

## 2. Diagram Relasi (Mermaid ERD)

```mermaid
erDiagram
    ENTITAS ||--o{ DEPARTEMEN : "menaungi"
    ENTITAS ||--o{ GEDUNG : "memiliki"
    ENTITAS ||--o{ KATEGORI_ASET : "memiliki (opsional)"
    ENTITAS ||--o{ TEMPLATE_SURAT : "memiliki"

    DEPARTEMEN ||--o{ PENGGUNA : "memiliki"
    DEPARTEMEN ||--o{ ASET : "memiliki (pemilik)"
    DEPARTEMEN ||--o{ RUANGAN : "mengelola"

    GEDUNG ||--o{ LANTAI : "punya"
    LANTAI ||--o{ RUANGAN : "punya"

    ASET }o--|| KATEGORI_ASET : "dikategorikan"
    ASET }o--o| SUMBER_ASET : "bersumber dari"
    ASET }o--o| RUANGAN : "ditempatkan di"
    ASET ||--o{ FOTO_ASET : "punya foto"
    ASET ||--o{ RIWAYAT_ASET : "punya riwayat"
    ASET ||--o{ PENGAJUAN_PERBAIKAN : "mengajukan"
    ASET ||--o{ JADWAL_MAINTENANCE : "terjadwal"
    ASET ||--o{ PEMINJAMAN_ASET : "dipinjam"
    ASET ||--o{ MUTASI_ASET : "dimutasi"
    ASET ||--o{ PENGHAPUSAN_ASET : "dihapus"

    PENGGUNA ||--o{ NOTIFIKASI : "menerima"
    PENGGUNA ||--o{ LOG_AKTIVITAS : "mencatat"

    SESI_STOCK_OPNAME ||--o{ DETAIL_STOCK_OPNAME : "berisi"
    DEPARTEMEN ||--o{ SESI_STOCK_OPNAME : "menjalankan"
    ASET ||--o{ DETAIL_STOCK_OPNAME : "dicek dalam"
```

---

## 3. Pengelompokan Entitas

### Grup 1 — Organisasi (Master Data Statis)
Entitas, Departemen, Pengguna — mendefinisikan *siapa* dan *milik siapa*.

### Grup 2 — Lokasi (Master Data Statis)
Gedung, Lantai, Ruangan — mendefinisikan *di mana*.

### Grup 3 — Klasifikasi (Master Data)
Kategori Aset, Sumber Aset — mendefinisikan *jenis apa* dan *dari mana*.

### Grup 4 — Aset (Inti Sistem)
Tabel `aset`, `foto_aset` — data inti yang menjadi subjek seluruh operasi sistem.

### Grup 5 — Transaksi Aset (Pergerakan)
Pengajuan Perbaikan, Jadwal Maintenance, Peminjaman Aset, Mutasi Aset, Penghapusan Aset — setiap "peristiwa" pada aset menjadi record tersendiri.

### Grup 6 — Audit & Sistem
Riwayat Aset, Log Aktivitas, Notifikasi, Sesi Stock Opname, Detail Stock Opname, Template Surat — infrastruktur pendukung.

---

## 4. Konsep Penting

### 4.1 Sistem Per-Unit, Bukan Per-Kuantitas

Setiap unit fisik aset adalah **satu record terpisah** di tabel `aset` dengan `kode_aset` yang unik. Jika ada 10 kursi identik, ada 10 baris di database.

**Mengapa**: Model ini memungkinkan tracking kondisi, lokasi, dan riwayat **per unit** secara independen. Kursi nomor 3 bisa rusak sementara kursi nomor 7 dipinjam — tidak bisa direpresentasikan jika hanya ada satu baris "kursi × 10". Ini juga konsisten dengan kebutuhan label QR code fisik per unit.

Konsekuensinya, fitur "input bulk" di `Departemen\AsetController::store()` sebenarnya membuat N record aset sekaligus (dengan kode auto-increment per unit), bukan satu record dengan kuantitas N.

### 4.2 Dua Dimensi Kondisi Aset: `kondisi` vs `status`

Aset memiliki dua field yang sering tampak mirip tapi memiliki makna berbeda:

| Field | Nilai | Makna |
|-------|-------|-------|
| `kondisi` | `baik`, `rusak_ringan`, `rusak_berat` | **Keadaan fisik** aset — apakah aset dalam kondisi layak pakai secara fisik |
| `status` | `tersedia`, `dipinjam`, `dalam_perbaikan`, `dihapuskan` | **Ketersediaan operasional** — apakah aset bisa dipakai/dipinjam saat ini |

Contoh kombinasi yang valid:
- `kondisi: rusak_ringan` + `status: tersedia` — aset rusak ringan tapi masih bisa digunakan
- `kondisi: baik` + `status: dipinjam` — aset dalam kondisi baik tapi sedang dipinjam departemen lain
- `kondisi: baik` + `status: dalam_perbaikan` — masuk perbaikan preventif meski kondisi masih baik

Kedua field diupdate secara terprogram oleh alur bisnis (bukan hanya input manual), contoh: saat perbaikan selesai diverifikasi, `kondisi` direset ke `baik` dan `status` kembali ke `tersedia`.

### 4.3 Histori Tidak Pernah Dihapus (Immutable Audit Trail)

Seluruh tabel transaksi (pengajuan perbaikan, peminjaman, mutasi, penghapusan, riwayat aset) bersifat **append-only** — record tidak pernah dihapus secara hard delete.

- **Aset yang di-write-off** tidak dihapus dari tabel `aset`, hanya `status` berubah menjadi `dihapuskan`. Scope `aktif()` menyaringnya dari tampilan normal.
- **Riwayat Aset** (`riwayat_aset`) adalah timeline append-only dari semua event pada sebuah aset. Setiap aksi penting (input, edit, perbaikan, peminjaman, mutasi, penghapusan, opname) menulis satu baris baru.
- **Log Aktivitas** (`log_aktivitas`) mencatat semua aksi pengguna termasuk data sebelum/sesudah perubahan dalam format JSON (`detail_perubahan`).

**Mengapa**: Sistem ini dipakai yayasan yang memiliki kewajiban laporan ke donatur, mitra, dan potensi audit internal. Jejak audit yang tidak bisa dihapus adalah fondasi kepercayaan.

### 4.4 Kategori Aset — Global vs Per-Entitas

Tabel `kategori_aset` memiliki kolom `id_entitas` yang **nullable**:
- `id_entitas = NULL` → kategori global, muncul untuk semua entitas (Elektronik, Furnitur, Kendaraan, dll.)
- `id_entitas = <uuid>` → kategori spesifik entitas tersebut (misal: "Kitab/Mushaf" hanya relevan untuk lembaga pendidikan)

Query kategori di controller menggunakan scope `scopeUntukEntitas($idEntitas)` yang mengambil kategori milik entitas tersebut **DAN** kategori global (id_entitas IS NULL).

### 4.5 Template Surat Per-Entitas

Tabel `template_surat` terikat ke Entitas, bukan ke Departemen. Satu entitas punya satu template per jenis surat (peminjaman, berita acara mutasi, berita acara penghapusan). Template berisi HTML dengan placeholder yang akan diisi data transaksi saat generate PDF.

Jika sebuah entitas belum mengkonfigurasi template, PDF masih bisa digenerate — hanya tanpa kop surat kustom.

---

## 5. Enum Penting & Artinya

### 5.1 `aset.kondisi`
| Nilai | Arti |
|-------|------|
| `baik` | Kondisi fisik normal, layak pakai penuh |
| `rusak_ringan` | Ada kerusakan kecil, masih bisa dipakai terbatas |
| `rusak_berat` | Kerusakan signifikan, tidak layak pakai |

### 5.2 `aset.status`
| Nilai | Arti |
|-------|------|
| `tersedia` | Aset bebas, bisa dipinjam atau digunakan |
| `dipinjam` | Sedang dipinjam departemen lain |
| `dalam_perbaikan` | Sedang dalam proses perbaikan (pengajuan disetujui pusat) |
| `dihapuskan` | Write-off disetujui; aset tidak aktif secara operasional |

### 5.3 `pengajuan_perbaikan.status`
| Nilai | Arti |
|-------|------|
| `diajukan` | Baru dibuat oleh departemen, menunggu tinjauan Admin Support |
| `diverifikasi` | Disetujui Admin Support, aset masuk perbaikan |
| `ditolak` | Ditolak Admin Support (wajib ada catatan penolakan) |
| `dalam_perbaikan` | Proses perbaikan sedang berjalan |
| `selesai` | Perbaikan selesai, aset dikembalikan ke `tersedia` kondisi `baik` |

### 5.4 `peminjaman_aset.status`
| Nilai | Arti |
|-------|------|
| `diajukan` | Permintaan peminjaman baru dari departemen peminjam |
| `disetujui` | Disetujui departemen pemilik — catatan: aset belum berpindah tangan |
| `ditolak` | Ditolak departemen pemilik |
| `dipinjam` | Aset secara fisik sudah dipinjam (status aset ikut berubah) |
| `dikembalikan` | Aset sudah dikembalikan, transaksi selesai |

> **Catatan**: Status `disetujui` dan `dipinjam` terpisah untuk mengakomodasi kemungkinan ada jeda antara persetujuan dokumen dan serah terima fisik aset.

### 5.5 `mutasi_aset.status` & `penghapusan_aset.status`
| Nilai | Arti |
|-------|------|
| `diajukan` | Pengajuan baru dari departemen, menunggu Admin Support |
| `disetujui` | Disetujui; untuk mutasi berarti kepemilikan aset sudah dipindahkan |
| `ditolak` | Ditolak Admin Support (wajib ada catatan) |

### 5.6 `sesi_stock_opname.status`
| Nilai | Arti |
|-------|------|
| `berjalan` | Sesi aktif, scan aset sedang berlangsung |
| `selesai` | Sesi ditutup; aset belum di-scan otomatis dicatat `tidak_ditemukan` |

### 5.7 `detail_stock_opname.status_temuan`
| Nilai | Arti |
|-------|------|
| `ditemukan` | Aset berhasil di-scan dan tercatat di departemen ini |
| `tidak_ditemukan` | Aset terdaftar di departemen ini tapi tidak ditemukan saat opname |
| `tidak_terdaftar` | Kode yang di-scan tidak ada di database atau bukan milik departemen ini |

### 5.8 `pengguna.peran`
| Nilai | Arti |
|-------|------|
| `admin_support` | Superadmin pusat yayasan, akses penuh ke semua modul |
| `admin_departemen` | Admin per departemen, akses dibatasi data departemen sendiri |

### 5.9 `entitas.jenis_entitas`
| Nilai | Arti |
|-------|------|
| `pendidikan` | Lembaga pendidikan (SAQ, PTDA, LPQA) |
| `pt` | Perusahaan terbatas (AMW, PSF) |
| `toko` | Unit usaha toko (TPM) |
| `yayasan` | Kantor yayasan induk (jika diperlukan di masa depan) |

### 5.10 `foto_aset.jenis_foto`
| Nilai | Arti |
|-------|------|
| `awal` | Foto kondisi aset saat pertama dicatat |
| `kerusakan` | Foto saat pengajuan perbaikan |
| `perbaikan_selesai` | Foto kondisi aset setelah perbaikan selesai |
| `opname` | Foto yang diambil saat stock opname |

### 5.11 `riwayat_aset.jenis_aktivitas`
| Nilai | Arti |
|-------|------|
| `input` | Aset pertama kali dicatat ke sistem |
| `edit` | Data aset diubah |
| `perbaikan` | Terkait pengajuan/penyelesaian perbaikan |
| `peminjaman` | Aset dipinjam atau dikembalikan |
| `mutasi` | Kepemilikan aset dipindahkan ke departemen lain |
| `penghapusan` | Aset di-write-off |
| `opname` | Aset ditemukan/tidak ditemukan saat stock opname |

---

## 6. Pola Referensi Polimorfis

Beberapa kolom menggunakan pola referensi polimorfis *tanpa* menggunakan mekanisme `morphTo` Laravel, karena konteks cukup jelas dari jenis aktivitas:

- `riwayat_aset.id_referensi` — UUID yang menunjuk ke record terkait (id pengajuan perbaikan, id peminjaman, id mutasi, dll.) tergantung `jenis_aktivitas`.
- `log_aktivitas.id_referensi` — UUID yang menunjuk ke record yang diaksi, tergantung kolom `modul`.

Tidak ada FK constraint ke tabel spesifik pada kolom-kolom ini — integritas referensial diserahkan ke aplikasi, bukan ke database, untuk menjaga fleksibilitas.
