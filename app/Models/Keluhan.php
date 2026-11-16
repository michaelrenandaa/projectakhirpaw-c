<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keluhan extends Model
{
    protected $table = 'keluhans';

    protected $primaryKey = 'id_keluhan';

    protected $fillable = [
        'id_user',
        'id_sewa',
        'judul',
        'kategori',
        'deskripsi',
        'lampiran',
        'status_keluhan',
        'tanggapan',
        'ditanggapi_oleh',
        'ditanggapi_pada',
    ];

    protected function casts(): array
    {
        return [
            'ditanggapi_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id'
        );
    }

    public function sewa(): BelongsTo
    {
        return $this->belongsTo(
            Sewa::class,
            'id_sewa',
            'id_sewa'
        );
    }

    public function penanggap(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'ditanggapi_oleh',
            'id'
        );
    }
}
