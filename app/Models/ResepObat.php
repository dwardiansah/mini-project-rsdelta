<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResepObat extends Model
{
    protected $table = 'resep_obat';

    protected $fillable = [
        'resep_id',
        'medicine_id',
        'nama_obat',
        'harga_satuan',
        'jumlah',
    ];

    public function resep(): BelongsTo
    {
        return $this->belongsTo(Resep::class, 'resep_id');
    }
}
