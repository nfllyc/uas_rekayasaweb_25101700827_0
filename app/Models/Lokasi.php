<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lokasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lokasi',
        'gedung',
        'ruangan',
        'keterangan',
    ];

    public function asets(): HasMany
    {
        return $this->hasMany(Aset::class, 'lokasi_id');
    }
}

