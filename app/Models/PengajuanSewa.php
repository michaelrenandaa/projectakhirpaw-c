<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PengajuanSewa extends Model
{
    protected $table = 'pengajuan_sewas';

    protected $primaryKey = 'id_pengajuan_sewa';

    protected $fillable = [
        'id_user',
        'id_kamar',
        'tanggal_mulai',
        'tanggal_selesai_rencana',
        'durasi_bulan',
        'harga_per_bulan',
        'estimasi_total',
        'syarat_disetujui',
        'syarat_disetujui_pada',
        'catatan',
        'status_pengajuan',
        'alasan_penolakan',
        'diproses_oleh',
        'diproses_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai_rencana' => 'date',
            'durasi_bulan' => 'integer',
            'harga_per_bulan' => 'decimal:2',
            'estimasi_total' => 'decimal:2',
            'syarat_disetujui' => 'boolean',
            'syarat_disetujui_pada' => 'datetime',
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

    public function sewa(): HasOne
    {
        return $this->hasOne(Sewa::class, 'id_pengajuan_sewa', 'id_pengajuan_sewa');
    }
}
