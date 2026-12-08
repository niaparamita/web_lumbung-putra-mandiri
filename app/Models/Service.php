<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['title', 'icon', 'summary', 'description', 'is_active', 'sort_order'];

    /** Ikon yang bisa dipilih admin (nama simbol di partials/icons.blade.php). */
    public const ICONS = [
        'exchange' => 'Tukar (panah dua arah)',
        'wallet' => 'Uang kertas',
        'coins' => 'Koin',
        'trend' => 'Grafik kurs',
        'globe' => 'Globe / mata uang dunia',
        'chat' => 'Konsultasi / chat',
        'shield' => 'Aman / perisai',
        'users' => 'Pelanggan',
        'bank' => 'Kantor / bank',
        'award' => 'Izin / penghargaan',
    ];

    public function hasSvgIcon(): bool
    {
        return array_key_exists((string) $this->icon, self::ICONS);
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
