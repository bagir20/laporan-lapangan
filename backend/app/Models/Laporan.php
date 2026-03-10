<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $fillable = [
        'user_id',
        'tanggal',
        'waktu',
        'lokasi',
        'latitude',
        'longitude',
        'jenis_kegiatan',
        'deskripsi',
        'status',
        'catatan_admin',
    ];

    protected $casts = [
        'tanggal'   => 'date',
        'latitude'  => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    // ── Relasi ────────────────────────────────────────
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(LaporanFile::class);
    }

    // ── Scope status ──────────────────────────────────
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

    public function scopeDitolak($query)
    {
        return $query->where('status', 'ditolak');
    }
}