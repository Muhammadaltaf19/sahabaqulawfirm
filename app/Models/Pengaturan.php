<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'tipe',
        'kategori',
    ];

    public static function getValue($key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        if (!$setting) {
            return $default;
        }

        switch ($setting->tipe) {
            case 'boolean':
                return (bool) $setting->value;
            case 'number':
                return is_numeric($setting->value) ? (float) $setting->value : $default;
            case 'json':
                return json_decode($setting->value, true);
            default:
                return $setting->value ?? $default;
        }
    }

    public static function setValue($key, $value, $tipe = 'text', $kategori = null)
    {
        $setting = static::firstOrNew(['key' => $key]);
        
        if ($tipe === 'json' && is_array($value)) {
            $value = json_encode($value);
        }
        
        $setting->value = $value;
        $setting->tipe = $tipe;
        if ($kategori) {
            $setting->kategori = $kategori;
        }
        $setting->save();
        
        return $setting;
    }
}
