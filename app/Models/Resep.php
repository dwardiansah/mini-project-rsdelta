<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resep extends Model
{
    protected $table = 'resep';

    protected $fillable = [
        'apoteker_id',
        'pemeriksaan_id',
        'status',
    ];

    public function apoteker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'apoteker_id')->where('role', 'apoteker');
    }

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'pemeriksaan_id');
    }

    public function resepObat(): HasMany
    {
        return $this->hasMany(ResepObat::class, 'resep_id');
    }
}
