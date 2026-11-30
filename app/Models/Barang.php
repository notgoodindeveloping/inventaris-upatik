<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'kode_inventaris',
        'qr_code',
        'nama_barang',
        'kategori_id',
        'supplier_id',
        'user_id',
        'merek',
        'tipe_model',
        'nomor_seri',
        'tanggal_pembelian',
        'harga_pembelian',
        'kondisi',
        'status',
        'foto',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pembelian' => 'date',
            'harga_pembelian' => 'decimal:2',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function riwayatPerawatan(): HasMany
    {
        return $this->hasMany(RiwayatPerawatan::class, 'barang_id');
    }
}