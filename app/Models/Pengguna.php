<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use HasUuids, Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = null;

    /**
     * Override uniqueIds agar HasUuids generate UUID untuk id_pengguna
     */
    public function uniqueIds(): array
    {
        return ['id_pengguna'];
    }

    public function getRouteKeyName(): string
    {
        return 'id_pengguna';
    }

    protected $fillable = [
        'nama_lengkap',
        'username',
        'email',
        'email_terverifikasi',
        'kata_sandi_hash',
        'peran',
        'id_departemen',
        'nomor_telepon',
        'foto_profil',
        'status_aktif',
        'terakhir_login',
    ];

    /**
     * URL foto profil, atau null jika belum upload.
     */
    public function getFotoProfilUrlAttribute(): ?string
    {
        return $this->foto_profil ? asset('storage/' . $this->foto_profil) : null;
    }

    /**
     * Inisial nama untuk avatar placeholder (2 huruf).
     */
    public function getInisialNamaAttribute(): string
    {
        $words = explode(' ', trim($this->nama_lengkap));
        $init  = strtoupper(substr($words[0], 0, 1));
        if (count($words) > 1) {
            $init .= strtoupper(substr($words[1], 0, 1));
        }
        return $init;
    }

    protected $hidden = [
        'kata_sandi_hash',
        'remember_token',
    ];

    protected $casts = [
        'status_aktif'       => 'boolean',
        'email_terverifikasi' => 'boolean',
        'terakhir_login'     => 'datetime',
        'dibuat_pada'        => 'datetime',
    ];

    /**
     * Cek apakah akun ini perlu melengkapi email (belum punya email atau belum terverifikasi).
     */
    public function perluLengkapiEmail(): bool
    {
        return empty($this->email) || !$this->email_terverifikasi;
    }

    /**
     * Mapping nama kolom password agar Laravel Auth bisa pakai kata_sandi_hash
     */
    public function getAuthPassword()
    {
        return $this->kata_sandi_hash;
    }

    /**
     * Override getAuthIdentifierName karena primary key bukan 'id'
     */
    public function getAuthIdentifierName(): string
    {
        return 'id_pengguna';
    }

    /**
     * Pastikan Auth::id() mengembalikan id_pengguna
     */
    public function getAuthIdentifier(): mixed
    {
        return $this->id_pengguna;
    }

    /**
     * Override agar Auth::attempt(['username' => ...]) bisa lookup model via username.
     * Laravel Eloquent provider memanggil firstWhere($field, $value) dengan key pertama
     * dari credentials (selain 'password'), sehingga cukup key 'username' di attempt().
     */
    public function getAuthPasswordName(): string
    {
        return 'kata_sandi_hash';
    }

    // Relasi
    public function departemen()
    {
        return $this->belongsTo(Departemen::class, 'id_departemen', 'id_departemen');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'id_pengguna', 'id_pengguna');
    }

    public function notifikasiBelumDibaca()
    {
        return $this->hasMany(Notifikasi::class, 'id_pengguna', 'id_pengguna')
                    ->where('sudah_dibaca', false);
    }

    // Helper cek role
    public function isAdminSupport(): bool
    {
        return $this->peran === 'admin_support';
    }

    public function isAdminDepartemen(): bool
    {
        return $this->peran === 'admin_departemen';
    }

    public function scopeAktif($query)
    {
        return $query->where('status_aktif', true);
    }
}
