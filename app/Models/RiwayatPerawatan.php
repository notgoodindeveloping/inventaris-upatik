<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPerawatan extends Model
{
    use HasFactory;

    protected $table = 'riwayat_perawatan';

    protected $fillable = [
        'barang_id',
        'user_id',
        'tanggal_perawatan',
        'jenis_perawatan',
        'biaya',
        'status_pengerjaan',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_perawatan' => 'date',
            'biaya' => 'decimal:2',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}