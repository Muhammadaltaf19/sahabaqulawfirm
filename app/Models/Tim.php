<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tim extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'gelar',
        'posisi',
        'bio',
        'foto',
        'keahlian',
        'pengalaman',
        'total_klien',
        'harga_mulai',
        'warna_gradient',
        'topik_hukum',
        'premium',
        'online',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'keahlian' => 'array',
        'topik_hukum' => 'array',
        'premium' => 'boolean',
        'online' => 'boolean',
        'aktif' => 'boolean',
        'urutan' => 'integer',
        'total_klien' => 'integer',
        'harga_mulai' => 'decimal:2',
    ];

    public function scopeAktif($query)
    {
        return $query->where('aktif', true)->orderBy('urutan');
    }
}
