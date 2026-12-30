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
    .pembuka { margin-bottom: 16px; line-height: 1.8; }
    table.info { width: 100%; border-collapse: collapse; margin: 12px 0; }
    table.info td { padding: 5px 8px; font-size: 10.5pt; vertical-align: top; }
    table.info td:first-child { width: 190px; font-weight: bold; }
    table.info td:nth-child(2) { width: 10px; }
    .flow { display: flex; justify-content: space-around; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin: 16px 0; background: #f8fafc; }
    .flow-item { text-align: center; }
    .flow-item p:first-child { font-size: 8pt; color: #64748b; text-transform: uppercase; }
    .flow-item p:last-child { font-size: 11pt; font-weight: bold; color: #1e1b4b; margin-top: 4px; }
    .arrow { font-size: 20pt; color: #7c3aed; align-self: center; }
    .ttd { margin-top: 30px; display: flex; justify-content: space-between; }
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
    <h1>{{ $mutasi->departemenAsal->entitas->nama_entitas ?? 'Ar Rahman Islamic Center' }}</h1>
    <p>{{ $mutasi->departemenAsal->entitas->alamat ?? 'Yayasan Generasi Cerdas Akhlak Mulia' }}</p>
</div>
@endif

<div class="judul"><h2>Berita Acara Serah Terima Mutasi Aset</h2></div>
<div class="nomor">Nomor: {{ $mutasi->nomor_berita_acara }}</div>

<div class="pembuka">
    Pada hari ini, {{ now()->translatedFormat('l, d F Y') }}, telah dilaksanakan serah terima aset inventaris sebagai berikut:
</div>

<table class="info">
    <tr><td>Nama Aset</td><td>:</td><td><strong>{{ $mutasi->aset->nama_aset ?? '-' }}</strong></td></tr>
    <tr><td>Kode Aset</td><td>:</td><td>{{ $mutasi->aset->kode_aset ?? '-' }}</td></tr>
    <tr><td>Alasan Mutasi</td><td>:</td><td>{{ $mutasi->alasan_mutasi }}</td></tr>
    <tr><td>Tanggal Pengajuan</td><td>:</td><td>{{ $mutasi->tanggal_pengajuan->format('d F Y') }}</td></tr>
    <tr><td>Tanggal Persetujuan</td><td>:</td><td>{{ $mutasi->tanggal_persetujuan->format('d F Y') }}</td></tr>
    <tr><td>Disetujui Oleh</td><td>:</td><td>{{ $mutasi->penyetuju->nama_lengkap ?? '-' }} (Admin Support)</td></tr>
</table>

<div class="flow">
    <div class="flow-item">
        <p>Departemen Asal</p>
        <p>{{ $mutasi->departemenAsal->nama_departemen ?? '-' }}</p>
    </div>
    <div class="arrow">→</div>
    <div class="flow-item">
        <p>Departemen Tujuan</p>
        <p>{{ $mutasi->departemenTujuan->nama_departemen ?? '-' }}</p>
    </div>
</div>

<div style="margin:16px 0;line-height:1.8;">
    Dengan ditandatanganinya berita acara ini, kepemilikan aset tersebut secara resmi telah berpindah dari departemen asal ke departemen tujuan.
</div>

<div class="ttd">
    <div class="ttd-block">
        <div class="ttd-title">Departemen Asal</div>
        <div class="ttd-nama">{{ $mutasi->pengaju->nama_lengkap ?? '___________________' }}</div>
        <div class="ttd-jabatan">{{ $mutasi->departemenAsal->nama_departemen ?? '' }}</div>
    </div>
    <div class="ttd-block">
        <div class="ttd-title">Mengetahui (Admin Support)</div>
        <div class="ttd-nama">{{ $mutasi->penyetuju->nama_lengkap ?? '___________________' }}</div>
        <div class="ttd-jabatan">Admin Support Pusat</div>
    </div>
    <div class="ttd-block">
        <div class="ttd-title">Departemen Tujuan</div>
        <div class="ttd-nama">___________________</div>
        <div class="ttd-jabatan">{{ $mutasi->departemenTujuan->nama_departemen ?? '' }}</div>
    </div>
</div>

<p style="font-size:8pt;color:#94a3b8;margin-top:30px;text-align:center;">
    Dicetak: {{ now()->format('d/m/Y H:i') }} · Sistem Inventaris Ar Rahman Islamic Center
</p>
</body>
</html>
