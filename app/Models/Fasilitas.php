<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';

    protected $primaryKey = 'id_fasilitas';

    protected $fillable = [
        'nama_fasilitas',
        'kategori',
        'deskripsi',
        'ikon',
        'foto_fasilitas',
        'status_fasilitas',
    ];

    public function kamars(): BelongsToMany
    {
        return $this->belongsToMany(
            Kamar::class,
            'fasilitas_kamar',
            'id_fasilitas',
            'id_kamar'
        )->withTimestamps();
    }

    public function getRouteKeyName(): string
    {
        return 'id_fasilitas';
        }

}