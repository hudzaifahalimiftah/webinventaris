<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Ruangan extends Model
{
    use HasUuids;

    protected $table = 'ruangan';
    protected $primaryKey = 'id_ruangan';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_ruangan'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_ruangan';
    }

    public $timestamps = false;

    protected $fillable = ['id_lantai', 'id_departemen', 'nama_ruangan'];

    public function lantai()
    {
        return $this->belongsTo(Lantai::class, 'id_lantai', 'id_lantai');
    }

    public function departemen()
    {
        return $this->belongsTo(Departemen::class, 'id_departemen', 'id_departemen');
    }

    public function aset()
    {
        return $this->hasMany(Aset::class, 'id_ruangan', 'id_ruangan');
    }
}
