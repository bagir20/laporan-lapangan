<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanFile extends Model
{
    protected $table = 'laporan_files';

    protected $fillable = [
        'laporan_id',
        'file_path',
        'file_type',
    ];

    // ── Relasi ────────────────────────────────────────
    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class);
    }

    // ── Helper ────────────────────────────────────────
    public function isFoto(): bool
    {
        return $this->file_type === 'foto';
    }

    public function isVideo(): bool
    {
        return $this->file_type === 'video';
    }
}
