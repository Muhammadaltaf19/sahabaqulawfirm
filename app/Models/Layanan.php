<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'tim_id',
        'bidang_praktik_id',
        'judul',
        'deskripsi',
        'gambar',
        'kategori',
        'harga_mulai',
        'total_klien',
        'rating',
        'total_review',
        'premium',
        'aktif',
        'urutan',
    ];

    protected $casts = [
        'premium' => 'boolean',
        'aktif' => 'boolean',
        'urutan' => 'integer',
        'total_klien' => 'integer',
        'total_review' => 'integer',
        'harga_mulai' => 'decimal:2',
        'rating' => 'decimal:1',
    ];

    public function tim()
    {
        return $this->belongsTo(Tim::class);
    }

    public function bidangPraktik()
    {
        return $this->belongsTo(BidangPraktik::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', true)->orderBy('urutan');
    }
}
