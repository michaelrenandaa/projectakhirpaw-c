<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';

    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_tagihan',
        'kode_pembayaran',
        'jumlah_bayar',
        'metode_pembayaran',
        'bukti_pembayaran',
        'status_pembayaran',
        'alasan_penolakan',
        'catatan',
        'dibayar_pada',
        'diverifikasi_oleh',
        'diverifikasi_pada',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'decimal:2',
            'dibayar_pada' => 'datetime',
            'diverifikasi_pada' => 'datetime',
        ];
    }

    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(
            Tagihan::class,
            'id_tagihan',
            'id_tagihan'
        );
    }

    public function pemverifikasi(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'diverifikasi_oleh',
            'id'
        );
    }
}
