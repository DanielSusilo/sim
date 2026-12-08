<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nim',
        'nama',
        'prodi_id',
        'prodi',
        'angkatan',
        'email',
        'alamat',
    ];

    /**
     * Study program relationship (canonical).
     */
    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }

    /**
     * Study program relationship alias.
     */
    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }

    /**
     * Linked user account (if any).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Resolve display name for study program safely without colliding with legacy `prodi` column.
     */
    public function getNamaProdiAttribute(): string
    {
        if ($this->relationLoaded('programStudi') && $this->programStudi) {
            return $this->programStudi->nama;
        }

        if ($this->prodi_id) {
            return $this->programStudi()->value('nama') ?? ($this->attributes['prodi'] ?? '-');
        }

        return $this->attributes['prodi'] ?? '-';
    }
}
