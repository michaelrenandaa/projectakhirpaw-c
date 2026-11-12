<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
}
