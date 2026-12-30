<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class DetailStockOpname extends Model
{
    use HasUuids;

    protected $table = 'detail_stock_opname';
    protected $primaryKey = 'id_detail';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_detail'];
    }

    public $timestamps = false;

    protected $fillable = [
        'id_sesi',
        'id_aset',
        'status_temuan',
        'kondisi_ditemukan',
        'catatan',
        'dipindai_pada',
    ];

    protected $casts = [
        'dipindai_pada' => 'datetime',
    ];

    public function sesi()
    {
        return $this->belongsTo(SesiStockOpname::class, 'id_sesi', 'id_sesi');
    }

    public function aset()
    {
        return $this->belongsTo(Aset::class, 'id_aset', 'id_aset');
    }
}
