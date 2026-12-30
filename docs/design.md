# Panduan UI/UX & Design System
# Sistem Informasi Inventaris Aset — Ar Rahman Islamic Center

> **Versi dokumen**: 1.0  
> **Sumber kebenaran**: `tailwind.config.js`, `resources/views/layouts/app.blade.php`, `resources/views/components/`  
> Layout utama yang aktif: `resources/views/layouts/app.blade.php` (sidebar + topbar).  
> `resources/views/layouts/navigation.blade.php` adalah file bawaan Breeze yang tidak digunakan di aplikasi ini.

---

## 1. Referensi Visual & Filosofi Desain

Tampilan mengikuti gaya **dashboard admin modern** dengan karakteristik:

- **Sidebar gelap solid** di sisi kiri (slate-900 / `#0f172a`) sebagai navigasi utama — bukan sidebar transparan atau blur.
- **Aksen hijau lime** (`#84cc16` / lime-500) sebagai warna brand utama, mencerminkan identitas Ar Rahman Islamic Center.
- **Konten area putih bersih** dengan background abu-abu sangat muda (`slate-50`) untuk area halaman.
- **Card rounded besar** (`rounded-2xl`, `rounded-3xl`) dengan shadow ringan — terasa modern tanpa terlalu flashy.
- **Topografi hierarkis** yang jelas: topbar putih sticky, konten main di bawahnya, footer tipis.
- Kesan keseluruhan: **profesional, bersih, dan mudah dibaca** — cocok untuk pengguna yayasan yang tidak selalu melek teknologi.

---

## 2. Palet Warna

Semua nilai diambil langsung dari `tailwind.config.js`:

### Warna Primary (Blue — Brand Utama)

| Token | Hex | Penggunaan |
|-------|-----|------------|
| `primary-50` | `#eff6ff` | Background sangat muda, hover ringan |
| `primary-100` | `#dbeafe` | Background badge |
| `primary-200` | `#bfdbfe` | — |
| `primary-300` | `#93c5fd` | — |
| `primary-400` | `#60a5fa` | — |
| `primary-500` | `#3b82f6` | Aksen utama — ikon, dot notifikasi |
| `primary-600` | `#2563eb` | Tombol primary, badge peran |
| `primary-700` | `#1d4ed8` | Hover state tombol primary, background halaman auth |
| `primary-800` | `#1e40af` | — |
| `primary-900` | `#1e3a8a` | — |
| `primary-950` | `#172554` | — |

### Warna Sidebar

| Token | Hex | Penggunaan |
|-------|-----|------------|
| `sidebar-bg` | `#0f172a` | Background sidebar (slate-900) |
| `sidebar-hover` | `#1e293b` | Hover item nav sidebar (slate-800) |
| `sidebar-active` | `#1e3a1e` | Item nav yang sedang aktif (hijau gelap) |
| `sidebar-text` | `#cbd5e1` | Teks item nav (slate-300) |
| `sidebar-muted` | `#64748b` | Teks sekunder di sidebar (slate-500) |

### Warna Status (Tailwind Default — tidak di-customize, sudah cukup)

| Konteks | Warna Tailwind | Penggunaan |
|---------|----------------|------------|
| Sukses / tersedia / baik | `emerald-100 / emerald-700` | Badge positif |
| Peringatan / rusak ringan / dalam perbaikan | `amber-100 / amber-700` | Badge perhatian |
| Bahaya / rusak berat / ditolak | `red-100 / red-700` | Badge negatif |
| Info / disetujui / diverifikasi | `blue-100 / blue-700` | Badge informasi |
| Menunggu / diajukan | `yellow-100 / yellow-700` | Badge pending |
| Dipinjam | `orange-100 / orange-700` | Badge in-use |
| Nonaktif / dihapuskan | `slate-100 / slate-500` | Badge netral |

### Warna UI Umum (Tailwind Default)

| Penggunaan | Kelas Tailwind |
|------------|----------------|
| Background halaman | `bg-slate-50` |
| Background topbar & card | `bg-white` |
| Border halus | `border-slate-100`, `border-slate-200` |
| Teks utama | `text-slate-700`, `text-slate-800` |
| Teks sekunder | `text-slate-500` |
| Teks placeholder | `text-slate-400` |

---

## 3. Tipografi

### Font Family
**Inter** — dimuat dari Bunny Fonts (`fonts.bunny.net`), didefinisikan sebagai `font-sans` utama di `tailwind.config.js`:

```js
fontFamily: {
    sans: ['Inter', ...defaultTheme.fontFamily.sans],
}
```

Inter dipilih karena keterbacaannya yang baik di layar, terutama untuk tabel data dan form yang padat.

### Skala Tipografi

| Elemen | Kelas Tailwind | Ukuran Approx |
|--------|---------------|---------------|
| Page title (topbar) | `text-base font-semibold` | 16px semibold |
| Section heading (dalam halaman) | `text-xl font-semibold` / `text-lg font-semibold` | 20px / 18px |
| Body teks tabel/form | `text-sm` | 14px |
| Label form | `text-sm font-medium` | 14px medium |
| Teks sekunder / metadata | `text-xs` | 12px |
| Badge status | `text-xs font-medium` | 12px medium |
| Nama user di sidebar | `text-sm font-medium` | 14px medium |
| Sub-label sidebar | `text-xs` | 12px |

### Font Weight yang Dipakai
- `font-normal` (400) — teks body
- `font-medium` (500) — label, item navigasi, teks penting
- `font-semibold` (600) — heading, judul halaman, nama entitas
- `font-bold` (700) — inisial avatar, nilai statistik besar

---

## 4. Komponen UI Reusable

### 4.1 `<x-badge-status>` — Badge Status

Komponen paling sering digunakan di seluruh aplikasi. Menampilkan status sebagai pill berwarna.

**Lokasi**: `resources/views/components/badge-status.blade.php`

**Props**:
- `$status` (required) — string nilai status dari enum (lihat `schema.md` bagian 5)
- `$label` (optional) — override teks yang ditampilkan

**Contoh penggunaan**:
```blade
{{-- Otomatis pakai label default --}}
<x-badge-status :status="$aset->kondisi" />

{{-- Override teks --}}
<x-badge-status status="diajukan" label="Menunggu Persetujuan" />

{{-- Dapat menerima attribute tambahan Tailwind --}}
<x-badge-status :status="$peminjaman->status" class="text-sm" />
```

**Mapping warna lengkap**:
| Status | Class | Label Default |
|--------|-------|---------------|
| `diajukan` | `bg-yellow-100 text-yellow-700` | Menunggu |
| `disetujui` | `bg-blue-100 text-blue-700` | Disetujui |
| `ditolak` | `bg-red-100 text-red-700` | Ditolak |
| `dipinjam` | `bg-orange-100 text-orange-700` | Dipinjam |
| `dikembalikan` | `bg-emerald-100 text-emerald-700` | Dikembalikan |
| `diverifikasi` | `bg-blue-100 text-blue-700` | Diverifikasi |
| `dalam_perbaikan` | `bg-amber-100 text-amber-700` | Dalam Perbaikan |
| `selesai` | `bg-emerald-100 text-emerald-700` | Selesai |
| `berjalan` | `bg-primary-100 text-primary-700` | Berjalan |
| `tersedia` | `bg-emerald-100 text-emerald-700` | Tersedia |
| `dihapuskan` | `bg-slate-100 text-slate-500` | Dihapuskan |
| `baik` | `bg-emerald-100 text-emerald-700` | Baik |
| `rusak_ringan` | `bg-amber-100 text-amber-700` | Rusak Ringan |
| `rusak_berat` | `bg-red-100 text-red-700` | Rusak Berat |

Status yang tidak dikenali fallback ke `bg-slate-100 text-slate-600` dengan label `ucfirst($status)`.

---

### 4.2 `<x-primary-button>` — Tombol Aksi Utama

**Lokasi**: `resources/views/components/primary-button.blade.php`

Gaya: background `primary-600` (#65a30d), teks putih, hover `primary-700`, rounded, padding `px-4 py-2`, `text-sm font-semibold`.

```blade
<x-primary-button>Simpan</x-primary-button>
<x-primary-button type="submit">Ajukan Perbaikan</x-primary-button>
```

---

### 4.3 `<x-secondary-button>` — Tombol Sekunder

Gaya: background transparan dengan border slate, teks slate-700. Dipakai untuk aksi "Batal", "Kembali".

```blade
<x-secondary-button onclick="history.back()">Batal</x-secondary-button>
```

---

### 4.4 `<x-danger-button>` — Tombol Destruktif

Gaya: background `red-600`, teks putih. Dipakai untuk aksi hapus, tolak.

```blade
<x-danger-button>Hapus</x-danger-button>
```

---

### 4.5 `<x-text-input>` — Input Teks

Input form standar dengan styling konsisten, terintegrasi dengan `@tailwindcss/forms` plugin.

```blade
<x-text-input id="nama_aset" name="nama_aset" :value="old('nama_aset')" required />
```

---

### 4.6 `<x-input-label>` + `<x-input-error>` — Label & Error Form

```blade
<div>
    <x-input-label for="nama_aset" value="Nama Aset" />
    <x-text-input id="nama_aset" name="nama_aset" class="mt-1 block w-full" />
    <x-input-error :messages="$errors->get('nama_aset')" class="mt-1" />
</div>
```

---

### 4.7 `<x-modal>` — Modal / Dialog

Modal menggunakan Alpine.js untuk kontrol open/close. Dipakai untuk konfirmasi hapus, form singkat.

```blade
<x-modal name="konfirmasi-hapus" :show="false">
    <div class="p-6">
        <h2 class="text-lg font-semibold">Konfirmasi Hapus</h2>
        <p class="mt-2 text-sm text-slate-600">Apakah Anda yakin?</p>
        <div class="mt-4 flex gap-3">
            <x-danger-button>Hapus</x-danger-button>
            <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
        </div>
    </div>
</x-modal>
```

---

### 4.8 `<x-dropdown>` — Dropdown Menu

Dipakai untuk menu konteks, filter cepat. Menggunakan Alpine.js.

```blade
<x-dropdown align="right" width="48">
    <x-slot name="trigger">
        <button>Opsi</button>
    </x-slot>
    <x-slot name="content">
        <x-dropdown-link :href="route('...')">Edit</x-dropdown-link>
    </x-slot>
</x-dropdown>
```

---

### 4.9 `<x-auth-session-status>` — Flash Message Status

Dipakai di halaman auth untuk menampilkan pesan sukses (misal: "Link reset password terkirim").

```blade
<x-auth-session-status class="mb-4" :status="session('status')" />
```

---

## 5. Layout Utama

### Struktur Layout `app.blade.php`

```
┌─────────────────────────────────────────────────────┐
│  SIDEBAR (fixed, w-64, bg-sidebar-bg)               │
│  ┌─ Logo + nama aplikasi                            │
│  ├─ Info user + badge peran                         │
│  │  (+ logo entitas jika admin_departemen)          │
│  ├─ Navigasi utama (partials/nav-admin atau          │
│  │   nav-departemen tergantung peran)               │
│  └─ Bottom: Log Aktivitas | Profil | Logout         │
├─────────────────────────────────────────────────────┤
│  MAIN CONTENT AREA (lg:pl-64)                       │
│  ┌─ TOPBAR (sticky, bg-white, h-16)                 │
│  │  Hamburger | Page Title | Bell Notif | Avatar    │
│  ├─ BANNER IMPERSONATE (amber-500, jika aktif)      │
│  ├─ FLASH MESSAGES (sukses/error, auto-dismiss)     │
│  ├─ MAIN CONTENT (@yield('content'))                │
│  └─ FOOTER (copyright, border-top)                  │
└─────────────────────────────────────────────────────┘
```

### Detail Sidebar

- **Lebar**: 256px (`w-64`) — fixed di desktop.
- **Warna**: `#0f172a` (slate-900), teks `#cbd5e1` (slate-300).
- **Item aktif**: background `#1e3a1e` (hijau gelap), teks `primary-300`.
- **Item hover**: background `#1e293b` (slate-800), teks putih.
- **Logo area**: ikon house kecil dalam kotak `primary-500` rounded-xl, diikuti nama aplikasi.
- **Info user**: nama pengguna + badge peran. Untuk `admin_departemen`, ditampilkan juga logo entitas dan nama departemen.
- **Bottom items**: Log Aktivitas (hanya admin_support), Profil, Logout. Logout memiliki hover merah (`hover:bg-red-900/40 hover:text-red-300`).

### Detail Topbar

- **Tinggi**: 64px (`h-16`), sticky (`sticky top-0 z-20`), shadow tipis.
- **Kiri**: tombol hamburger (toggle sidebar) — selalu tersedia untuk semua ukuran layar.
- **Tengah**: `@yield('page-title')` — tersembunyi di mobile (`hidden sm:block`).
- **Kanan**: Bell notifikasi + avatar.
  - Bell menampilkan badge merah (`bg-red-500`) jika ada notif belum dibaca.
  - Polling otomatis setiap 30 detik untuk `admin_departemen` via Axios ke `/departemen/notifikasi/count`.
  - Dropdown notif menampilkan 5 notif terbaru belum dibaca.
  - Avatar menampilkan foto profil (jika ada) atau inisial nama.

### Banner Impersonasi

Ketika Admin Support sedang melihat tampilan departemen tertentu, muncul banner **amber-500** di bawah topbar dengan informasi departemen yang sedang diakses dan tombol "Keluar dari mode ini".

### Flash Messages

Dua jenis flash message yang di-render otomatis dari layout:
- `session('sukses')` — `bg-green-50`, `border-green-200`, `text-green-800`
- `session('error')` — `bg-red-50`, `border-red-200`, `text-red-800`

Keduanya auto-dismiss setelah 4–5 detik via Alpine.js `x-init="setTimeout(() => $el.remove(), ...)"`.

---

## 6. Pola Shadow & Border Radius

Definisi custom di `tailwind.config.js`:

### Shadow
| Token | Nilai | Penggunaan |
|-------|-------|------------|
| `shadow-soft` | `0 2px 15px -3px rgba(0,0,0,.07), 0 10px 20px -2px rgba(0,0,0,.04)` | Dropdown, modal, panel |
| `shadow-card` | `0 1px 3px 0 rgba(0,0,0,.08), 0 1px 2px -1px rgba(0,0,0,.06)` | Card standar |
| `shadow-card-hover` | `0 4px 12px -2px rgba(0,0,0,.10), 0 2px 6px -1px rgba(0,0,0,.06)` | Card saat hover |
| `shadow-sidebar` | `4px 0 24px rgba(0,0,0,.20)` | Sidebar |

### Border Radius
| Token | Nilai | Penggunaan |
|-------|-------|------------|
| `rounded-xl` | `0.75rem` (12px) | Tombol, input, item navigasi |
| `rounded-2xl` | `1rem` (16px) | Card utama, modal, badge besar, flash message |
| `rounded-3xl` | `1.5rem` (24px) | Card hero, stat card besar |

---

## 7. Konvensi Responsif & Mobile

### Breakpoint Utama

| Breakpoint | Lebar | Perilaku |
|------------|-------|----------|
| Default (mobile) | < 640px | Sidebar tersembunyi, konten full-width |
| `sm` | ≥ 640px | Page title muncul di topbar |
| `lg` | ≥ 1024px | Sidebar otomatis terbuka (`window.innerWidth >= 1024`) |

### Sidebar Collapsible

Sidebar dikontrol oleh Alpine.js state `sidebarOpen`:
```js
x-data="{ sidebarOpen: window.innerWidth >= 1024 }"
```

- Di mobile: sidebar tersembunyi by default (`-translate-x-full`), toggle via hamburger.
- Di desktop (lg+): sidebar terbuka by default (`translate-x-0`), bisa ditutup via hamburger.
- Overlay hitam semi-transparan (`bg-black/50`) muncul di mobile saat sidebar terbuka, klik untuk menutup.
- Transisi: `transition-transform duration-300 ease-in-out`.

### Padding Konten

Konten utama menggunakan `p-4 sm:p-6` — padding lebih kecil di mobile, lebih besar di desktop.

### Halaman Khusus Mobile

**Stock Opname (scan QR code)** adalah halaman yang paling dioptimalkan untuk mobile — pengguna kemungkinan mengakses via ponsel saat berjalan di lapangan. Input field kode aset dirancang agar mudah difokus di layar sentuh. Response dari endpoint `scan` mendukung JSON untuk integrasi scanner hardware eksternal.

---

## 8. Animasi & Transisi

Semua animasi menggunakan utilitas Tailwind yang dikombinasikan dengan Alpine.js directives:

### Transisi Standar Alpine.js (Dropdown, Modal)
```html
x-transition:enter="transition ease-out duration-150"
x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
x-transition:enter-end="opacity-100 scale-100 translate-y-0"
x-transition:leave="transition ease-in duration-100"
x-transition:leave-start="opacity-100 scale-100 translate-y-0"
x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
```

### Transisi Overlay Mobile
```html
x-transition:enter="transition-opacity duration-200"
x-transition:leave="transition-opacity duration-200"
```

### Durasi Custom di Config
```js
transitionDuration: { '150': '150ms', '200': '200ms' }
```

---

## 9. Konvensi Penulisan View

### Lokasi View
```
resources/views/
├── admin/          # Semua view untuk peran admin_support
│   ├── {modul}/   # index.blade.php, create, edit, show
│   └── ...
├── departemen/     # Semua view untuk peran admin_departemen
│   ├── {modul}/
│   └── ...
├── layouts/
│   ├── app.blade.php       # Layout utama dengan sidebar
│   ├── guest.blade.php     # Layout untuk halaman auth
│   └── partials/           # nav-admin.blade.php, nav-departemen.blade.php
├── components/             # Blade components
└── pdf/                    # Template HTML untuk generate PDF
```

### Konvensi Extends Layout
```blade
@extends('layouts.app')

@section('title', 'Daftar Aset')
@section('page-title', 'Daftar Aset')

@section('content')
    {{-- konten halaman --}}
@endsection

@push('scripts')
    {{-- script tambahan --}}
@endpush
```

### Pola Card Standar
```html
<div class="bg-white rounded-2xl shadow-card p-6">
    <h2 class="text-lg font-semibold text-slate-700 mb-4">Judul Section</h2>
    {{-- konten --}}
</div>
```

---

## 10. Status Konsistensi & Known Issues

### Sudah Konsisten Menerapkan Panduan

- ✅ Sidebar gelap + aksen lime diterapkan di seluruh halaman autentikasi user.
- ✅ `<x-badge-status>` digunakan secara konsisten untuk semua tampilan status di tabel.
- ✅ Tombol `<x-primary-button>`, `<x-secondary-button>`, `<x-danger-button>` dipakai konsisten di form.
- ✅ Flash message sukses/error auto-dismiss diterapkan di semua halaman via layout.
- ✅ Banner impersonasi muncul konsisten di semua halaman Departemen saat Admin Support aktif.
- ✅ Polling notifikasi berjalan di semua halaman `admin_departemen` via layout.

### Known Issues & TODO

- ⚠️ **`navigation.blade.php` adalah file sisa Laravel Breeze** yang tidak digunakan di aplikasi ini. File tersebut masih ada di `resources/views/layouts/` dan bisa menyebabkan kebingungan. Bisa dihapus jika tidak ada referensi.
- ⚠️ **Halaman `resources/views/dashboard.blade.php`** adalah view default Breeze yang belum dihapus/diintegrasikan. Route `dashboard` mungkin masih mengarah ke view lama ini alih-alih `admin.dashboard` atau `departemen.dashboard`.
- ⚠️ **Navigasi sidebar** (`layouts/partials/nav-admin.blade.php` dan `nav-departemen.blade.php`) belum bisa diverifikasi isinya — perlu dicek apakah semua modul baru sudah ditambahkan ke navigasi.
- ⚠️ **Dark mode** belum diimplementasikan. Saat ini hanya ada mode terang.
- ⚠️ **Halaman cetak/PDF** (`resources/views/pdf/`) menggunakan styling inline terpisah dari design system utama — konsistensi visual antara PDF output dan tampilan web perlu diverifikasi manual.
- ⚠️ **Tabel data di mobile**: tabel dengan banyak kolom (misal: daftar aset) belum sepenuhnya dioptimalkan untuk layar kecil — perlu pola horizontal scroll atau card list untuk ukuran < 640px.
