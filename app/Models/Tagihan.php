<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tagihan extends Model
{
    protected $table = 'tagihans';

    protected $primaryKey = 'id_tagihan';

    protected $fillable = [
        'id_sewa',
        'kode_tagihan',
        'jenis_tagihan',
        'periode_mulai',
        'periode_selesai',
        'tanggal_terbit',
        'tanggal_jatuh_tempo',
        'jumlah_tagihan',
        'keterangan',
        'status_tagihan',
    ];

    protected function casts(): array
    {
        return [
            'periode_mulai' => 'date',
            'periode_selesai' => 'date',
            'tanggal_terbit' => 'date',
            'tanggal_jatuh_tempo' => 'date',
            'jumlah_tagihan' => 'decimal:2',
        ];
    }

    public function sewa(): BelongsTo
    {
        return $this->belongsTo(
            Sewa::class,
            'id_sewa',
            'id_sewa'
        );
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'id_tagihan',
            'id_tagihan'
        );
    }
}
