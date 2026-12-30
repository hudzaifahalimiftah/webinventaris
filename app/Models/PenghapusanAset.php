<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PenghapusanAset extends Model
{
    use HasUuids;

    protected $table = 'penghapusan_aset';
    protected $primaryKey = 'id_penghapusan';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_penghapusan'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_penghapusan';
    }

    public $timestamps = false;

    protected $fillable = [
        'id_aset',
        'alasan_penghapusan',
        'nomor_berita_acara',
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

    public function pengaju()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengaju', 'id_pengguna');
    }

    public function penyetuju()
    {
        return $this->belongsTo(Pengguna::class, 'id_penyetuju', 'id_pengguna');
    }
}
