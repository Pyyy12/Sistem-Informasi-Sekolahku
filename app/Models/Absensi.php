<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'user_id',
        'tanggal',
        'jam_masuk',
        'foto_absen',
        'status',
    ];

    /**
     * Relasi: Satu catatan absensi dimiliki oleh satu User (Siswa).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}