<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 11pt; color: #1a1a1a; padding: 30px 40px; }
    .kop { border-bottom: 3px solid #1e1b4b; padding-bottom: 12px; margin-bottom: 20px; }
    .kop h1 { font-size: 14pt; font-weight: bold; color: #1e1b4b; }
    .kop p { font-size: 9pt; color: #4a5568; margin-top: 2px; }
    .judul { text-align: center; margin: 20px 0 8px; }
    .judul h2 { font-size: 13pt; font-weight: bold; text-transform: uppercase; text-decoration: underline; }
    .nomor { text-align: center; font-size: 10pt; color: #4a5568; margin-bottom: 20px; }
    table.info { width: 100%; border-collapse: collapse; margin: 12px 0; }
    table.info td { padding: 5px 8px; font-size: 10.5pt; vertical-align: top; }
    table.info td:first-child { width: 190px; font-weight: bold; }
    table.info td:nth-child(2) { width: 10px; }
    .ttd { margin-top: 40px; display: flex; justify-content: space-between; }
    .ttd-block { text-align: center; width: 200px; }
    .ttd-block .ttd-title { font-size: 10pt; font-weight: bold; margin-bottom: 60px; }
    .ttd-block .ttd-nama { font-weight: bold; border-top: 1px solid #333; padding-top: 4px; font-size: 10pt; }
    .ttd-block .ttd-jabatan { font-size: 9pt; color: #4a5568; }
</style>
</head>
<body>

@if($template && $template->konten_template)
    {!! $template->konten_template !!}
@else
<div class="kop">
    <h1>{{ $penghapusan->aset->departemenPemilik->entitas->nama_entitas ?? 'Ar Rahman Islamic Center' }}</h1>
    <p>{{ $penghapusan->aset->departemenPemilik->entitas->alamat ?? 'Yayasan Generasi Cerdas Akhlak Mulia' }}</p>
</div>
@endif

<div class="judul"><h2>Berita Acara Penghapusan Aset (Write-off)</h2></div>
<div class="nomor">Nomor: {{ $penghapusan->nomor_berita_acara }}</div>

<div style="margin-bottom:16px;line-height:1.8;">
    Pada hari ini, {{ now()->translatedFormat('l, d F Y') }}, telah dilaksanakan penghapusan (write-off) aset inventaris sebagai berikut:
</div>

<table class="info">
    <tr><td>Nama Aset</td><td>:</td><td><strong>{{ $penghapusan->aset->nama_aset ?? '-' }}</strong></td></tr>
    <tr><td>Kode Aset</td><td>:</td><td>{{ $penghapusan->aset->kode_aset ?? '-' }}</td></tr>
    <tr><td>Departemen</td><td>:</td><td>{{ $penghapusan->aset->departemenPemilik->nama_departemen ?? '-' }}</td></tr>
    <tr><td>Harga Perolehan</td><td>:</td><td>{{ $penghapusan->aset->harga_perolehan ? 'Rp '.number_format($penghapusan->aset->harga_perolehan,0,',','.') : '-' }}</td></tr>
    <tr><td>Alasan Penghapusan</td><td>:</td><td>{{ $penghapusan->alasan_penghapusan }}</td></tr>
    <tr><td>Diajukan Oleh</td><td>:</td><td>{{ $penghapusan->pengaju->nama_lengkap ?? '-' }}</td></tr>
    <tr><td>Tanggal Pengajuan</td><td>:</td><td>{{ $penghapusan->tanggal_pengajuan->format('d F Y') }}</td></tr>
    <tr><td>Disetujui Oleh</td><td>:</td><td>{{ $penghapusan->penyetuju->nama_lengkap ?? '-' }} (Admin Support)</td></tr>
    <tr><td>Tanggal Persetujuan</td><td>:</td><td>{{ $penghapusan->tanggal_persetujuan->format('d F Y') }}</td></tr>
</table>

<div style="margin:16px 0;line-height:1.8;">
    Dengan ditandatanganinya berita acara ini, aset tersebut secara resmi dihapuskan dari catatan inventaris aktif organisasi. Data aset tetap tersimpan dalam sistem untuk keperluan audit dan arsip.
</div>

<div class="ttd">
    <div class="ttd-block">
        <div class="ttd-title">Pengaju</div>
        <div class="ttd-nama">{{ $penghapusan->pengaju->nama_lengkap ?? '___________________' }}</div>
        <div class="ttd-jabatan">{{ $penghapusan->aset->departemenPemilik->nama_departemen ?? '' }}</div>
    </div>
    <div class="ttd-block">
        <div class="ttd-title">Menyetujui</div>
        <div class="ttd-nama">{{ $penghapusan->penyetuju->nama_lengkap ?? '___________________' }}</div>
        <div class="ttd-jabatan">Admin Support Pusat</div>
    </div>
</div>

<p style="font-size:8pt;color:#94a3b8;margin-top:30px;text-align:center;">
    Dicetak: {{ now()->format('d/m/Y H:i') }} · Sistem Inventaris Ar Rahman Islamic Center
</p>
</body>
</html>
