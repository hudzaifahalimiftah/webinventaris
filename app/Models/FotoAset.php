<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class FotoAset extends Model
{
    use HasUuids;

    protected $table = 'foto_aset';
    protected $primaryKey = 'id_foto';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_foto'];
    }

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = null;

    protected $fillable = ['id_aset', 'url_foto', 'jenis_foto'];

    protected $casts = ['dibuat_pada' => 'datetime'];

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'id_aset', 'id_aset');
    }
}
