<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PeminjamanAset extends Model
{
    use HasUuids;

    protected $table = 'peminjaman_aset';
    protected $primaryKey = 'id_peminjaman';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_peminjaman'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_peminjaman';
    }

    public $timestamps = false;

    protected $fillable = [
        'id_aset',
        'id_departemen_peminjam',
        'id_departemen_pemilik',
        'nomor_surat_peminjaman',
        'tanggal_pinjam',
        'tanggal_rencana_kembali',
        'tanggal_kembali_aktual',
        'kondisi_saat_pinjam',
        'kondisi_saat_kembali',
        'status',
        'id_pengaju',
        'id_penyetuju',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_rencana_kembali' => 'date',
        'tanggal_kembali_aktual' => 'date',
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'id_aset', 'id_aset');
    }

    public function departemenPeminjam()
    {
        return $this->belongsTo(Departemen::class, 'id_departemen_peminjam', 'id_departemen');
    }

    public function departemenPemilik()
    {
        return $this->belongsTo(Departemen::class, 'id_departemen_pemilik', 'id_departemen');
    }

    public function pengaju()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengaju', 'id_pengguna');
    }

    public function penyetuju()
    {
        return $this->belongsTo(Pengguna::class, 'id_penyetuju', 'id_pengguna');
    }

    public function scopeTerlambat($query)
    {
        return $query->whereIn('status', ['disetujui', 'dipinjam'])
                     ->where('tanggal_rencana_kembali', '<', now()->toDateString());
    }
}
