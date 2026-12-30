<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class SesiStockOpname extends Model
{
    use HasUuids;

    protected $table = 'sesi_stock_opname';
    protected $primaryKey = 'id_sesi';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_sesi'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_sesi';
    }

    public $timestamps = false;

    protected $fillable = [
        'id_departemen',
        'nama_sesi',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'id_pembuat',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function departemen()
    {
        return $this->belongsTo(Departemen::class, 'id_departemen', 'id_departemen');
    }

    public function pembuat()
    {
        return $this->belongsTo(Pengguna::class, 'id_pembuat', 'id_pengguna');
    }

    public function detail()
    {
        return $this->hasMany(DetailStockOpname::class, 'id_sesi', 'id_sesi');
    }
}
