<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class MosqueSetting extends Model
{
    use HasUuid;

    protected $fillable = [
        'name',
        'address',
        'logo',
        'latitude',
        'longitude',
        'city',
        'province',
        'slide_duration',
        'fetch_interval',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'slide_duration' => 'integer',
            'fetch_interval' => 'integer',
        ];
    }

    /**
     * Get the single mosque setting record.
     */
    public static function getSettings(): self
    {
        return self::first() ?? self::create([
            'name' => 'Masjid Jami Baiturrahman',
            'address' => 'Perum Pesona Cilegon & Grand Pesona, Kec. Bojonegara, Kab. Serang, Provinsi Banten',
        ]);
    }
}
