<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class PrayerTime extends Model
{
    use HasUuid;

    protected $fillable = [
        'date',
        'imsak',
        'subuh',
        'terbit',
        'dzuhur',
        'ashar',
        'maghrib',
        'isya',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    /**
     * Get today's prayer times.
     * Falls back to the most recent record if today has no entry.
     */
    public static function getToday(): ?self
    {
        return self::where('date', now()->toDateString())->first()
            ?? self::orderBy('date', 'desc')->first();
    }
}
