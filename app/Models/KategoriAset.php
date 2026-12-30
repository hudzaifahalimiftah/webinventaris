<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class KategoriAset extends Model
{
    use HasUuids;

    protected $table = 'kategori_aset';
    protected $primaryKey = 'id_kategori';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_kategori'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_kategori';
    }

    public $timestamps = false;

    protected $fillable = ['nama_kategori', 'id_entitas'];

    public function entitas()
    {
        return $this->belongsTo(Entitas::class, 'id_entitas', 'id_entitas');
    }

    public function aset()
    {
        return $this->hasMany(Aset::class, 'id_kategori', 'id_kategori');
    }

    /** Scope: kategori umum (berlaku semua entitas) */
    public function scopeUmum($query)
    {
        return $query->whereNull('id_entitas');
    }

    /** Scope: kategori untuk entitas tertentu atau umum */
    public function scopeUntukEntitas($query, $idEntitas)
    {
        return $query->where(function ($q) use ($idEntitas) {
            $q->where('id_entitas', $idEntitas)->orWhereNull('id_entitas');
        });
    }
}
