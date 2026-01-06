<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BidangPraktik extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'icon',
        'deskripsi',
        'layanan',
        'warna_gradient',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'layanan' => 'array',
        'aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    public function scopeAktif($query)
    {
        return $query->where('aktif', true)->orderBy('urutan');
    }
}
