<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 9pt; color: #1a1a1a; padding: 20px 30px; }
    .kop { border-bottom: 2px solid #1e1b4b; padding-bottom: 10px; margin-bottom: 14px; }
    .kop h1 { font-size: 13pt; font-weight: bold; color: #1e1b4b; }
    .kop p { font-size: 8pt; color: #4a5568; }
    .judul { font-size: 11pt; font-weight: bold; margin: 10px 0 4px; }
    .sub { font-size: 8pt; color: #64748b; margin-bottom: 12px; }
    table { width: 100%; border-collapse: collapse; font-size: 8.5pt; }
    thead th { background: #1e1b4b; color: white; padding: 6px 8px; text-align: left; font-size: 8pt; }
    tbody tr:nth-child(even) { background: #f8fafc; }
    tbody td { padding: 5px 8px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
    tfoot td { padding: 6px 8px; font-weight: bold; background: #e0e7ff; border-top: 2px solid #1e1b4b; }
    .badge { padding: 2px 6px; border-radius: 10px; font-size: 7.5pt; font-weight: bold; }
    .badge-baik { background: #d1fae5; color: #065f46; }
    .badge-rusak_ringan { background: #fef3c7; color: #92400e; }
    .badge-rusak_berat { background: #fee2e2; color: #991b1b; }
    .footer { margin-top: 20px; font-size: 7.5pt; color: #94a3b8; text-align: center; }
</style>
</head>
<body>
<div class="kop">
    <h1>{{ $departemen->entitas->nama_entitas ?? 'Ar Rahman Islamic Center' }}</h1>
    <p>Laporan Inventaris Aset – {{ $departemen->nama_departemen }}</p>
</div>

<div class="judul">{{ $judul }}</div>
<div class="sub">
    Dicetak: {{ now()->format('d/m/Y H:i') }}
    @if(!empty(array_filter($filter)))
        · Filter:
        @if(!empty($filter['kondisi'])) Kondisi: {{ ucfirst($filter['kondisi']) }} @endif
        @if(!empty($filter['status'])) Status: {{ ucfirst(str_replace('_',' ',$filter['status'])) }} @endif
    @endif
    · Total: {{ $aset->count() }} aset
</div>

<table>
    <thead>
        <tr>
            <th style="width:25px">No</th>
            <th>Kode Aset</th>
            <th>Nama Aset</th>
            <th>Kategori</th>
            <th>Ruangan</th>
            <th>Kondisi</th>
            <th>Status</th>
            <th style="text-align:right">Harga Perolehan</th>
            <th style="text-align:right">Nilai Buku</th>
        </tr>
    </thead>
    <tbody>
        @foreach($aset as $i => $item)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td style="font-family:monospace;font-size:7.5pt">{{ $item->kode_aset }}</td>
            <td>{{ $item->nama_aset }}</td>
            <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
            <td>{{ $item->ruangan->nama_ruangan ?? '-' }}</td>
            <td><span class="badge badge-{{ $item->kondisi }}">{{ ['baik'=>'Baik','rusak_ringan'=>'Rusak Ringan','rusak_berat'=>'Rusak Berat'][$item->kondisi] ?? $item->kondisi }}</span></td>
            <td>{{ ['tersedia'=>'Tersedia','dipinjam'=>'Dipinjam','dalam_perbaikan'=>'Dlm Perbaikan','dihapuskan'=>'Dihapuskan'][$item->status] ?? $item->status }}</td>
            <td style="text-align:right">{{ $item->harga_perolehan ? number_format($item->harga_perolehan,0,',','.') : '-' }}</td>
            <td style="text-align:right">{{ $item->nilai_buku !== null ? number_format($item->nilai_buku,0,',','.') : '-' }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="7" style="text-align:right">Total:</td>
            <td style="text-align:right">{{ number_format($aset->sum('harga_perolehan'),0,',','.') }}</td>
            <td style="text-align:right">{{ number_format($aset->sum(fn($a) => $a->nilai_buku ?? 0),0,',','.') }}</td>
        </tr>
    </tfoot>
</table>

<div class="footer">Sistem Inventaris Ar Rahman Islamic Center · Dicetak otomatis oleh sistem</div>
</body>
</html>
