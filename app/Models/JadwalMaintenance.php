<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class JadwalMaintenance extends Model
{
    use HasUuids;

    protected $table = 'jadwal_maintenance';
    protected $primaryKey = 'id_jadwal';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_jadwal'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_jadwal';
    }

    public $timestamps = false;

    protected $fillable = [
        'id_aset',
        'jenis_maintenance',
        'interval_hari',
        'tanggal_terakhir_servis',
        'tanggal_berikutnya',
        'status_aktif',
    ];

    protected $casts = [
        'tanggal_terakhir_servis' => 'date',
        'tanggal_berikutnya' => 'date',
        'status_aktif' => 'boolean',
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'id_aset', 'id_aset');
    }

    public function scopeAktif($query)
    {
        return $query->where('status_aktif', true);
    }

    /** Jadwal yang sudah lewat/jatuh tempo */
    public function scopeJatuhTempo($query)
    {
        return $query->aktif()->where('tanggal_berikutnya', '<=', now()->toDateString());
    }
}
