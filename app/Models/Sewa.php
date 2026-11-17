<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sewa extends Model
{
    protected $table = 'sewas';

    protected $primaryKey = 'id_sewa';

    protected $fillable = [
        'id_pengajuan_sewa',
        'tanggal_mulai',
        'tanggal_selesai',
        'durasi_bulan',
        'harga_per_bulan',
        'status_sewa',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'durasi_bulan' => 'integer',
            'harga_per_bulan' => 'decimal:2',
        ];
    }

    public function pengajuanSewa(): BelongsTo
    {
        return $this->belongsTo(
            PengajuanSewa::class,
            'id_pengajuan_sewa',
            'id_pengajuan_sewa'
        );
    }
    public function tagihans(): HasMany
    {
        return $this->hasMany(
            Tagihan::class,
            'id_sewa',
            'id_sewa'
        );
    }

    public function keluhans(): HasMany
    {
        return $this->hasMany(
            Keluhan::class,
            'id_sewa',
            'id_sewa'
        );
    }
}