<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kamar extends Model
{
    protected $table = 'kamars';

    protected $primaryKey = 'id_kamar';

    protected $fillable = [
        'nomor_kamar',
        'harga_per_bulan',
        'luas_kamar',
        'deskripsi',
        'foto_kamar',
        'status_kamar',
    ];

    public function fasilitas(): BelongsToMany
    {
        return $this->belongsToMany(
            Fasilitas::class,
            'fasilitas_kamar',
            'id_kamar',
            'id_fasilitas'
        )->withTimestamps();
    }


    public function pengajuanSurveis(): HasMany
    {
        return $this->hasMany(
            PengajuanSurvei::class,
            'id_kamar',
            'id_kamar'
        );
    }

    public function pengajuanSewas(): HasMany
    {
        return $this->hasMany(
            PengajuanSewa::class,
            'id_kamar',
            'id_kamar'
        );
    }

    public function getRouteKeyName(): string
    {
        return 'id_kamar';
    }

}