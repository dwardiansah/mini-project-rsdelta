<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pemeriksaan extends Model
{
    protected $table = 'pemeriksaan';

    protected $fillable = [
        'dokter_id',
        'nama',
        'alamat',
        'umur',
        'waktu_pemeriksaan',
        'tinggi_badan',
        'berat_badan',
        'systole',
        'diastole',
        'heart_rate',
        'respiration_rate',
        'suhu_tubuh',
        'hasil_pemeriksaan',
        'berkas_pemeriksaan',
    ];

    protected $casts = [
        'waktu_pemeriksaan' => 'datetime',
    ];

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dokter_id')->where('role', 'dokter');
    }

    public function resep(): HasOne
    {
        return $this->hasOne(Resep::class, 'pemeriksaan_id');
    }
}
