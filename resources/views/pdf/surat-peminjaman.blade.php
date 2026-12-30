<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 11pt; color: #1a1a1a; padding: 30px 40px; }
    .kop { border-bottom: 3px solid #1e1b4b; padding-bottom: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 16px; }
    .kop-text h1 { font-size: 14pt; font-weight: bold; color: #1e1b4b; }
    .kop-text p { font-size: 9pt; color: #4a5568; margin-top: 2px; }
    .judul { text-align: center; margin: 20px 0; }
    .judul h2 { font-size: 13pt; font-weight: bold; text-transform: uppercase; text-decoration: underline; }
    .nomor { text-align: center; font-size: 10pt; color: #4a5568; margin-bottom: 20px; }
    .pembuka { margin-bottom: 16px; line-height: 1.8; }
    table.info { width: 100%; border-collapse: collapse; margin: 16px 0; }
    table.info td { padding: 5px 8px; font-size: 10.5pt; vertical-align: top; }
    table.info td:first-child { width: 180px; font-weight: bold; }
    table.info td:nth-child(2) { width: 10px; }
    .penutup { margin: 20px 0; line-height: 1.8; }
    .ttd { margin-top: 30px; display: flex; justify-content: space-between; }
    .ttd-block { text-align: center; width: 200px; }
    .ttd-block .ttd-title { font-size: 10pt; font-weight: bold; margin-bottom: 60px; }
    .ttd-block .ttd-nama { font-weight: bold; border-top: 1px solid #333; padding-top: 4px; font-size: 10pt; }
    .ttd-block .ttd-jabatan { font-size: 9pt; color: #4a5568; }
    .box { border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; margin: 12px 0; background: #f8fafc; }
</style>
</head>
<body>

{{-- Kop Surat --}}
@if($template && $template->konten_template)
    {!! $template->konten_template !!}
@else
<div class="kop">
    <div class="kop-text">
        <h1>{{ $peminjaman->departemenPemilik->entitas->nama_entitas ?? 'Ar Rahman Islamic Center' }}</h1>
        <p>{{ $peminjaman->departemenPemilik->entitas->alamat ?? 'Yayasan Generasi Cerdas Akhlak Mulia' }}</p>
    </div>
</div>
@endif

<div class="judul"><h2>Surat Peminjaman Aset</h2></div>
<div class="nomor">Nomor: {{ $peminjaman->nomor_surat_peminjaman }}</div>

<div class="pembuka">
    Yang bertanda tangan di bawah ini, menerangkan bahwa telah terjadi peminjaman aset inventaris dengan rincian sebagai berikut:
</div>

<table class="info">
    <tr><td>Nama Aset</td><td>:</td><td><strong>{{ $peminjaman->aset->nama_aset ?? '-' }}</strong></td></tr>
    <tr><td>Kode Aset</td><td>:</td><td>{{ $peminjaman->aset->kode_aset ?? '-' }}</td></tr>
    <tr><td>Departemen Pemilik</td><td>:</td><td>{{ $peminjaman->departemenPemilik->nama_departemen ?? '-' }}</td></tr>
    <tr><td>Departemen Peminjam</td><td>:</td><td>{{ $peminjaman->departemenPeminjam->nama_departemen ?? '-' }}</td></tr>
    <tr><td>Tanggal Pinjam</td><td>:</td><td>{{ $peminjaman->tanggal_pinjam->format('d F Y') }}</td></tr>
    <tr><td>Rencana Kembali</td><td>:</td><td>{{ $peminjaman->tanggal_rencana_kembali->format('d F Y') }}</td></tr>
    <tr><td>Kondisi Saat Pinjam</td><td>:</td><td>{{ $peminjaman->kondisi_saat_pinjam ?? '-' }}</td></tr>
    @if($peminjaman->catatan)
    <tr><td>Catatan</td><td>:</td><td>{{ $peminjaman->catatan }}</td></tr>
    @endif
</table>

<div class="penutup">
    Demikian surat peminjaman ini dibuat untuk dipergunakan sebagaimana mestinya. Peminjam bertanggung jawab penuh atas keamanan dan kondisi aset selama masa peminjaman.
</div>

<div class="ttd">
    <div class="ttd-block">
        <div class="ttd-title">Departemen Pemilik</div>
        <div class="ttd-nama">{{ $peminjaman->penyetuju->nama_lengkap ?? '___________________' }}</div>
        <div class="ttd-jabatan">{{ $peminjaman->departemenPemilik->nama_departemen ?? '' }}</div>
    </div>
    <div class="ttd-block">
        <div class="ttd-title">Departemen Peminjam</div>
        <div class="ttd-nama">{{ $peminjaman->pengaju->nama_lengkap ?? '___________________' }}</div>
        <div class="ttd-jabatan">{{ $peminjaman->departemenPeminjam->nama_departemen ?? '' }}</div>
    </div>
</div>

<p style="font-size:8pt;color:#94a3b8;margin-top:30px;text-align:center;">
    Dicetak: {{ now()->format('d/m/Y H:i') }} · Sistem Inventaris Ar Rahman Islamic Center
</p>

</body>
</html>
