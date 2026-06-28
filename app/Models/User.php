<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ─── Role helpers ───────────────────────────────────────────────

    public function hasRole(string|array $roles): bool
    {
        $roles = (array) $roles;
        return in_array($this->role, $roles);
    }

    public function isWarga(): bool      { return $this->role === 'warga'; }
    public function isPetugas(): bool    { return $this->role === 'petugas'; }
    public function isAdmin(): bool      { return $this->role === 'admin'; }
    public function isSuperAdmin(): bool { return $this->role === 'super_admin'; }

    // Super admin dan admin bisa akses fitur admin
    public function isAdminOrAbove(): bool
    {
        return in_array($this->role, ['admin', 'super_admin']);
    }

    // Super admin, admin, dan petugas
    public function isPetugasOrAbove(): bool
    {
        return in_array($this->role, ['petugas', 'admin', 'super_admin']);
    }

    // ─── Relasi ─────────────────────────────────────────────────────

    /** Laporan yang dibuat user (warga) */
    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'user_id');
    }

    /** Laporan yang di-assign ke petugas ini */
    public function laporanDitugaskan()
    {
        return $this->hasMany(Laporan::class, 'petugas_id');
    }
}
