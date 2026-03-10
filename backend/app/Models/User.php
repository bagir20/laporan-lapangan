<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';

    protected $fillable = [
        'nama',
        'nik',
        'username',
        'email',
        'password',
        'role',
        'jabatan',
        'no_hp',
        'alamat',
        'photo',
    ];

    // Sembunyikan field ini kalau di-convert ke JSON
    protected $hidden = [
        'password',
    ];

    // Hash password otomatis setiap kali di-set
    protected $casts = [
        'password' => 'hashed',
    ];

    // ── Scopes (pengganti getByRole) ──────────────────
    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopePetugas($query)
    {
        return $query->where('role', 'petugas');
    }

    // ── Helper role ───────────────────────────────────
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }
}