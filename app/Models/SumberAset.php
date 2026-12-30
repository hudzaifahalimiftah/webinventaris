<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class SumberAset extends Model
{
    use HasUuids;

    protected $table = 'sumber_aset';
    protected $primaryKey = 'id_sumber_aset';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_sumber_aset'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_sumber_aset';
    }

    public $timestamps = false;

    protected $fillable = ['nama_sumber_aset'];

    public function aset()
    {
        return $this->hasMany(Aset::class, 'id_sumber_aset', 'id_sumber_aset');
    }
}
