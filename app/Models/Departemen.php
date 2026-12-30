<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Departemen extends Model
{
    use HasUuids;

    protected $table = 'departemen';
    protected $primaryKey = 'id_departemen';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_departemen'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_departemen';
    }

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = null; // tidak ada updated_at di skema

    protected $fillable = [
        'id_entitas',
        'kode_departemen',
        'nama_departemen',
        'status_aktif',
        'setup_lokasi_selesai',
    ];

    protected $casts = [
        'status_aktif'         => 'boolean',
        'setup_lokasi_selesai' => 'boolean',
        'dibuat_pada'          => 'datetime',
    ];

    /**
     * Apakah departemen ini masih perlu menjalani wizard setup lokasi?
     */
    public function perluSetupLokasi(): bool
    {
        return ! $this->setup_lokasi_selesai;
    }

    // Relasi
    public function entitas()
    {
        return $this->belongsTo(Entitas::class, 'id_entitas', 'id_entitas');
    }

    public function pengguna()
    {
        return $this->hasMany(Pengguna::class, 'id_departemen', 'id_departemen');
    }

    public function ruangan()
    {
        return $this->hasMany(Ruangan::class, 'id_departemen', 'id_departemen');
    }

    public function aset()
    {
        return $this->hasMany(Aset::class, 'id_departemen_pemilik', 'id_departemen');
    }

    public function scopeAktif($query)
    {
        return $query->where('status_aktif', true);
    }
}
