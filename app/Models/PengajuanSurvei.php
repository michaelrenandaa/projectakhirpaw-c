<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanSurvei extends Model
{
    protected $table = 'pengajuan_surveis';

    protected $primaryKey = 'id_survei';

    protected $fillable = [
        'id_user',
        'id_kamar',
        'tanggal_survei',
        'waktu_survei',
        'catatan',
        'status_survei',
        'alasan_penolakan',
        'diproses_oleh',
        'diproses_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_survei' => 'date',
            'diproses_pada' => 'datetime',
        ];
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh', 'id');
    }
}
