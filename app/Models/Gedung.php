<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Gedung extends Model
{
    use HasUuids;

    protected $table = 'gedung';
    protected $primaryKey = 'id_gedung';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_gedung'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_gedung';
    }

    public $timestamps = false;

    protected $fillable = ['id_entitas', 'nama_gedung'];

    public function entitas()
    {
        return $this->belongsTo(Entitas::class, 'id_entitas', 'id_entitas');
    }

    public function lantai()
    {
        return $this->hasMany(Lantai::class, 'id_gedung', 'id_gedung')->orderBy('urutan');
    }
}
