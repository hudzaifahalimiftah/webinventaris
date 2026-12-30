<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class MutasiAset extends Model
{
    use HasUuids;

    protected $table = 'mutasi_aset';
    protected $primaryKey = 'id_mutasi';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_mutasi'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_mutasi';
    }

    public $timestamps = false;

    protected $fillable = [
        'id_aset',
        'id_departemen_asal',
        'id_departemen_tujuan',
        'nomor_berita_acara',
        'alasan_mutasi',
        'status',
        'id_pengaju',
        'id_penyetuju',
        'tanggal_pengajuan',
        'tanggal_persetujuan',
    ];

    protected $casts = [
        'tanggal_pengajuan'   => 'datetime',
        'tanggal_persetujuan' => 'datetime',
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'id_aset', 'id_aset');
    }

    public function departemenAsal()
    {
        return $this->belongsTo(Departemen::class, 'id_departemen_asal', 'id_departemen');
    }

    public function departemenTujuan()
    {
        return $this->belongsTo(Departemen::class, 'id_departemen_tujuan', 'id_departemen');
    }

    public function pengaju()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengaju', 'id_pengguna');
    }

    public function penyetuju()
    {
        return $this->belongsTo(Pengguna::class, 'id_penyetuju', 'id_pengguna');
    }
}
