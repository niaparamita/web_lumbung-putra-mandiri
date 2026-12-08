<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $fillable = [
        'code', 'name', 'country', 'flag', 'unit',
        'buy_rate', 'sell_rate', 'description', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'buy_rate' => 'decimal:2',
            'sell_rate' => 'decimal:2',
            'unit' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort_order')->orderBy('code');
    }

    public static function rupiah($value): string
    {
        return 'Rp '.number_format((float) $value, 2, ',', '.');
    }
}
