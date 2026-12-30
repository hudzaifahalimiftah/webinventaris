<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Entitas extends Model
{
    use HasUuids;

    protected $table = 'entitas';
    protected $primaryKey = 'id_entitas';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_entitas'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_entitas';
    }

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'kode_entitas',
        'nama_entitas',
        'jenis_entitas',
        'induk_direktorat',
        'alamat',
        'logo',
        'status_aktif',
    ];

    /**
     * URL publik logo entitas, atau null jika belum upload.
     */
    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    /**
     * Dua huruf inisial dari nama_entitas, untuk avatar placeholder.
     */
    public function getInisialAttribute(): string
    {
        $words = explode(' ', trim($this->nama_entitas));
        $inisial = strtoupper(substr($words[0], 0, 1));
        if (count($words) > 1) {
            $inisial .= strtoupper(substr($words[1], 0, 1));
        }
        return $inisial;
    }

    protected $casts = [
        'status_aktif' => 'boolean',
        'dibuat_pada' => 'datetime',
        'diperbarui_pada' => 'datetime',
    ];

    // Relasi
    public function departemen()
    {
        return $this->hasMany(Departemen::class, 'id_entitas', 'id_entitas');
    }

    public function gedung()
    {
        return $this->hasMany(Gedung::class, 'id_entitas', 'id_entitas');
    }

    public function kategoriAset()
    {
        return $this->hasMany(KategoriAset::class, 'id_entitas', 'id_entitas');
    }

    public function templateSurat()
    {
        return $this->hasMany(TemplateSurat::class, 'id_entitas', 'id_entitas');
    }

    public function scopeAktif($query)
    {
        return $query->where('status_aktif', true);
    }
}
