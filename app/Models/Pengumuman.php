<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengumuman extends Model
{
    protected $table = 'pengumumans';

    protected $primaryKey = 'id_pengumuman';

    protected $fillable = [
        'dibuat_oleh',
        'judul',
        'isi',
        'kategori',
        'gambar',
        'status_pengumuman',
        'is_pinned',
        'tanggal_publish',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'tanggal_publish' => 'datetime',
        ];
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'dibuat_oleh',
            'id'
        );
    }
}
