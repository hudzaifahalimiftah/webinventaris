<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class LogAktivitas extends Model
{
    use HasUuids;

    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id_log';
    public $incrementing = false;
    protected $keyType = 'string';

    public function uniqueIds(): array
    {
        return ['id_log'];
    }

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = null;

    protected $fillable = [
        'id_pengguna',
        'aksi',
        'modul',
        'id_referensi',
        'detail_perubahan',
        'alamat_ip',
    ];

    protected $casts = [
        'detail_perubahan' => 'array',
        'dibuat_pada'      => 'datetime',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
