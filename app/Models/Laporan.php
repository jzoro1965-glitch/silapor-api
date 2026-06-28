<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $fillable = [
        'user_id',
        'petugas_id',
        'judul',
        'deskripsi',
        'kategori',
        'status',
        'foto',
        'catatan_admin',
        'catatan_petugas',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    // ─── Status helpers ─────────────────────────────────────────────

    const STATUS_PENDING      = 'pending';
    const STATUS_DIVERIFIKASI = 'diverifikasi';
    const STATUS_DITOLAK      = 'ditolak';
    const STATUS_DIPROSES     = 'diproses';
    const STATUS_SELESAI      = 'selesai';

    public static function statusLabel(): array
    {
        return [
            'pending'      => ['label' => 'Pending',      'color' => 'warning'],
            'diverifikasi' => ['label' => 'Diverifikasi', 'color' => 'info'],
            'ditolak'      => ['label' => 'Ditolak',      'color' => 'danger'],
            'diproses'     => ['label' => 'Diproses',     'color' => 'primary'],
            'selesai'      => ['label' => 'Selesai',      'color' => 'success'],
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusLabel()[$this->status]['label'] ?? ucfirst($this->status);
    }

    public function getStatusColorAttribute(): string
    {
        return self::statusLabel()[$this->status]['color'] ?? 'secondary';
    }

    // ─── Relasi ─────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
