{{--
  Blade Component: badge-status
  Props:
    $status  — string: diajukan | disetujui | ditolak | dipinjam | dikembalikan
               | berjalan | selesai | diverifikasi | dalam_perbaikan | dihapuskan
               | tersedia | baik | rusak_ringan | rusak_berat
    $label   — string (opsional): override teks yang ditampilkan
--}}
@props(['status', 'label' => null])

@php
$map = [
    // Peminjaman
    'diajukan'        => ['bg-yellow-100 text-yellow-700',  'Menunggu'],
    'disetujui'       => ['bg-blue-100 text-blue-700',      'Disetujui'],
    'ditolak'         => ['bg-red-100 text-red-700',        'Ditolak'],
    'dipinjam'        => ['bg-orange-100 text-orange-700',  'Dipinjam'],
    'dikembalikan'    => ['bg-emerald-100 text-emerald-700','Dikembalikan'],

    // Perbaikan / verifikasi
    'diverifikasi'    => ['bg-blue-100 text-blue-700',      'Diverifikasi'],
    'dalam_perbaikan' => ['bg-amber-100 text-amber-700',    'Dalam Perbaikan'],
    'selesai'         => ['bg-emerald-100 text-emerald-700','Selesai'],

    // Opname
    'berjalan'        => ['bg-primary-100 text-primary-700','Berjalan'],

    // Aset status
    'tersedia'        => ['bg-emerald-100 text-emerald-700','Tersedia'],
    'dihapuskan'      => ['bg-slate-100 text-slate-500',    'Dihapuskan'],

    // Kondisi
    'baik'            => ['bg-emerald-100 text-emerald-700','Baik'],
    'rusak_ringan'    => ['bg-amber-100 text-amber-700',    'Rusak Ringan'],
    'rusak_berat'     => ['bg-red-100 text-red-700',        'Rusak Berat'],
];

[$class, $defaultLabel] = $map[$status] ?? ['bg-slate-100 text-slate-600', ucfirst($status)];
$teks = $label ?? $defaultLabel;
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium $class"]) }}>
    {{ $teks }}
</span>
