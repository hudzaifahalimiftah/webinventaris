<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PengajuanPerbaikan extends Model
{
    use HasUuids;

    protected $table = 'pengajuan_perbaikan';
    protected $primaryKey = 'id_pengajuan';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_pengajuan'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_pengajuan';
    }

    public $timestamps = false;

    protected $fillable = [
        'id_aset',
        'id_departemen_pengaju',
        'deskripsi_kerusakan',
        'estimasi_biaya',
        'status',
        'tanggal_pengajuan',
        'id_pengaju',
        'id_verifikator',
        'tanggal_verifikasi',
        'catatan_verifikasi',
        'vendor_teknisi',
        'biaya_aktual',
        'tanggal_selesai',
    ];

    protected $casts = [
        'estimasi_biaya' => 'decimal:2',
        'biaya_aktual' => 'decimal:2',
        'tanggal_pengajuan' => 'datetime',
        'tanggal_verifikasi' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'id_aset', 'id_aset');
    }

    public function departemenPengaju()
    {
        return $this->belongsTo(Departemen::class, 'id_departemen_pengaju', 'id_departemen');
    }

    public function pengaju()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengaju', 'id_pengguna');
    }

    public function verifikator()
    {
        return $this->belongsTo(Pengguna::class, 'id_verifikator', 'id_pengguna');
    }
}
