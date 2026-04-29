<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class FridaySermon extends Model
{
    use HasUuid;

    protected $fillable = [
        'date',
        'hijri_date',
        'imam',
        'khotib',
        'muazin',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the upcoming or latest Friday sermon.
     */
    public static function getUpcoming(): ?self
    {
        return self::where('is_active', true)
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->first()
            ?? self::where('is_active', true)->latest('date')->first();
    }
}
