<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Aset extends Model
{
    use HasUuids;

    protected $table = 'aset';
    protected $primaryKey = 'id_aset';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_aset'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_aset';
    }

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'kode_aset',
        'nama_aset',
        'id_kategori',
        'id_departemen_pemilik',
        'id_ruangan',
        'merk',
        'nomor_seri',
        'tanggal_perolehan',
        'harga_perolehan',
        'id_sumber_aset',
        'masa_manfaat_tahun',
        'nilai_residu',
        'kondisi',
        'status',
        'keterangan',
        'dibuat_oleh',
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
        'harga_perolehan' => 'decimal:2',
        'nilai_residu' => 'decimal:2',
        'dibuat_pada' => 'datetime',
        'diperbarui_pada' => 'datetime',
    ];

    // Relasi
    public function kategori()
    {
        return $this->belongsTo(KategoriAset::class, 'id_kategori', 'id_kategori');
    }

    public function departemenPemilik()
    {
        return $this->belongsTo(Departemen::class, 'id_departemen_pemilik', 'id_departemen');
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'id_ruangan', 'id_ruangan');
    }

    public function sumberAset()
    {
        return $this->belongsTo(SumberAset::class, 'id_sumber_aset', 'id_sumber_aset');
    }

    public function dibuatOleh()
    {
        return $this->belongsTo(Pengguna::class, 'dibuat_oleh', 'id_pengguna');
    }

    public function foto()
    {
        return $this->hasMany(FotoAset::class, 'id_aset', 'id_aset');
    }

    public function fotoAwal()
    {
        return $this->hasMany(FotoAset::class, 'id_aset', 'id_aset')->where('jenis_foto', 'awal');
    }

    public function riwayat()
    {
        return $this->hasMany(RiwayatAset::class, 'id_aset', 'id_aset')->orderByDesc('dibuat_pada');
    }

    public function pengajuanPerbaikan()
    {
        return $this->hasMany(PengajuanPerbaikan::class, 'id_aset', 'id_aset');
    }

    public function jadwalMaintenance()
    {
        return $this->hasMany(JadwalMaintenance::class, 'id_aset', 'id_aset');
    }

    public function peminjaman()
    {
        return $this->hasMany(PeminjamanAset::class, 'id_aset', 'id_aset');
    }

    public function mutasi()
    {
        return $this->hasMany(MutasiAset::class, 'id_aset', 'id_aset');
    }

    public function penghapusan()
    {
        return $this->hasMany(PenghapusanAset::class, 'id_aset', 'id_aset');
    }

    /**
     * Hitung nilai buku (nilai penyusutan metode garis lurus)
     */
    public function getNilaiBukuAttribute(): ?float
    {
        if (!$this->harga_perolehan || !$this->masa_manfaat_tahun || !$this->tanggal_perolehan) {
            return null;
        }

        $umurTahun = $this->tanggal_perolehan->diffInYears(now());
        $nilaiResidu = $this->nilai_residu ?? 0;
        $penyusutanPerTahun = ($this->harga_perolehan - $nilaiResidu) / $this->masa_manfaat_tahun;
        $totalPenyusutan = $penyusutanPerTahun * min($umurTahun, $this->masa_manfaat_tahun);

        return max($nilaiResidu, $this->harga_perolehan - $totalPenyusutan);
    }

    // Scope: filter berdasarkan departemen
    public function scopeMilikDepartemen($query, $idDepartemen)
    {
        return $query->where('id_departemen_pemilik', $idDepartemen);
    }

    public function scopeAktif($query)
    {
        return $query->where('status', '!=', 'dihapuskan');
    }
}
