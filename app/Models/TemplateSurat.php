<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TemplateSurat extends Model
{
    use HasUuids;

    protected $table = 'template_surat';
    protected $primaryKey = 'id_template';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_template'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_template';
    }

    public $timestamps = false;

    protected $fillable = [
        'id_entitas',
        'jenis_surat',
        'nama_template',
        'konten_template',
    ];

    public function entitas()
    {
        return $this->belongsTo(Entitas::class, 'id_entitas', 'id_entitas');
    }
}
