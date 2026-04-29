<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class Finance extends Model
{
    use HasUuid;

    protected $fillable = [
        'period_label',
        'period_start',
        'period_end',
        'saldo_awal',
        'pemasukan',
        'pengeluaran',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'saldo_awal' => 'decimal:2',
            'pemasukan' => 'decimal:2',
            'pengeluaran' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get remaining balance.
     */
    public function getSisaSaldoAttribute(): float
    {
        return $this->saldo_awal + $this->pemasukan - $this->pengeluaran;
    }

    /**
     * Get the active finance record.
     */
    public static function getActive(): ?self
    {
        return self::where('is_active', true)->latest()->first();
    }
}
