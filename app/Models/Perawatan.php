<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Perawatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'aset_id',
        'user_id',
        'tanggal_perawatan',
        'jenis_perawatan',
        'deskripsi',
        'kondisi_sebelum',
        'kondisi_sesudah',
        'biaya',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_perawatan' => 'date',
            'biaya' => 'decimal:2',
        ];
    }

    public function aset(): BelongsTo
    {
        return $this->belongsTo(Aset::class, 'aset_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
