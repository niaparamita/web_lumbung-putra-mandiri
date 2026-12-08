<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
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

    /** Mata uang yang tampil di website: aktif dan kursnya sudah diisi. */
    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->where('buy_rate', '>', 0)
            ->orderBy('sort_order')->orderBy('code');
    }

    /** Label bulat kecil pengganti emoji bendera (emoji bendera tidak tampil di Windows). */
    public function badge(): string
    {
        return substr($this->code, 0, 2);
    }

    /** Kurs jual berbeda dari kurs beli? */
    public function hasSpread(): bool
    {
        return (float) $this->sell_rate > 0 && (float) $this->sell_rate !== (float) $this->buy_rate;
    }

    /** Tampilkan dua kolom (beli & jual) hanya jika ada mata uang yang kurs jualnya berbeda. */
    public static function showsBuySell(Collection $currencies): bool
    {
        return $currencies->contains(fn (Currency $c) => $c->hasSpread());
    }

    /** 18075 -> "18.075", 112.5 -> "112,50" */
    public static function number($value): string
    {
        $value = (float) $value;
        $decimals = floor($value) == $value ? 0 : 2;

        return number_format($value, $decimals, ',', '.');
    }

    public static function rupiah($value): string
    {
        return 'Rp '.static::number($value);
    }
}
