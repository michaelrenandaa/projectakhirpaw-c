<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'id_role',
        'no_telepon',
        'alamat',
        'foto_profil',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }


    public function pengajuanSurveis(): HasMany
    {
        return $this->hasMany(
            PengajuanSurvei::class,
            'id_user',
            'id'
        );
    }

    public function pengajuanSewas(): HasMany
    {
        return $this->hasMany(
            PengajuanSewa::class,
            'id_user',
            'id'
        );
    }

    public function memprosesSurveis(): HasMany
    {
        return $this->hasMany(
            PengajuanSurvei::class,
            'diproses_oleh',
            'id'
        );
    }

    public function memprosesPengajuanSewas(): HasMany
    {
        return $this->hasMany(
            PengajuanSewa::class,
            'diproses_oleh',
            'id'
        );
    }

    public function pembayaranDiverifikasi(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'diverifikasi_oleh',
            'id'
        );
    }

    public function pengumumans(): HasMany
    {
        return $this->hasMany(
            Pengumuman::class,
            'dibuat_oleh',
            'id'
        );
    }

    public function keluhanDikirim(): HasMany
    {
        return $this->hasMany(
            Keluhan::class,
            'id_user',
            'id'
        );
    }

    public function keluhanDitanggapi(): HasMany
    {
        return $this->hasMany(
            Keluhan::class,
            'ditanggapi_oleh',
            'id'
        );
    }


}
