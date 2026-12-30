<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Lantai extends Model
{
    use HasUuids;

    protected $table = 'lantai';
    protected $primaryKey = 'id_lantai';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_lantai'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_lantai';
    }

    public $timestamps = false;

    protected $fillable = ['id_gedung', 'nama_lantai', 'urutan'];

    public function gedung()
    {
        return $this->belongsTo(Gedung::class, 'id_gedung', 'id_gedung');
    }

    public function ruangan()
    {
        return $this->hasMany(Ruangan::class, 'id_lantai', 'id_lantai');
    }
}
