<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Barang extends Model
{
    // Kolom yang tidak boleh diisi secara mass-assignment
    protected $guarded = ['id'];

    // Casting otomatis untuk tanggal
    protected $casts = [
        'tanggal_pengadaan' => 'date',
    ];

    // Relasi ke tabel kategori
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Relasi ke tabel lokasi
    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }
}
