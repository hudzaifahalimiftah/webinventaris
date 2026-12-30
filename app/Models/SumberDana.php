<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class SumberDana extends Model
{
    use HasUuids;

    protected $table = 'sumber_dana';
    protected $primaryKey = 'id_sumber_dana';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_sumber_dana'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_sumber_dana';
    }

    public $timestamps = false;

    protected $fillable = ['nama_sumber_dana'];

    public function aset()
    {
        return $this->hasMany(Aset::class, 'id_sumber_dana', 'id_sumber_dana');
    }
}
