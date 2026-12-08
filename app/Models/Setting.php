<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Konten website yang bisa diubah admin (key-value).
 */
class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    /** Definisi field konten: key => [label, tipe, grup] */
    public const FIELDS = [
        'company_name'     => ['Nama perusahaan', 'text', 'Identitas'],
        'tagline'          => ['Tagline', 'text', 'Identitas'],
        'hero_title'       => ['Judul utama beranda', 'text', 'Beranda'],
        'hero_subtitle'    => ['Subjudul beranda', 'textarea', 'Beranda'],
        'about_short'      => ['Ringkasan profil (beranda)', 'textarea', 'Tentang Kami'],
        'about_long'       => ['Profil lengkap', 'textarea', 'Tentang Kami'],
        'vision'           => ['Visi', 'textarea', 'Tentang Kami'],
        'mission'          => ['Misi (satu per baris)', 'textarea', 'Tentang Kami'],
        'address'          => ['Alamat', 'textarea', 'Kontak'],
        'phone'            => ['Telepon', 'text', 'Kontak'],
        'whatsapp'         => ['WhatsApp (format 628xxx)', 'text', 'Kontak'],
        'email'            => ['Email', 'text', 'Kontak'],
        'hours'            => ['Jam operasional (satu per baris)', 'textarea', 'Kontak'],
        'maps_embed_url'   => ['URL embed Google Maps', 'text', 'Kontak'],
        'rate_note'        => ['Catatan di halaman kurs', 'textarea', 'Kurs'],
    ];

    public static function allValues(): array
    {
        return Cache::rememberForever('settings.all', fn () => static::pluck('value', 'key')->all());
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return static::allValues()[$key] ?? $default;
    }

    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('settings.all');
    }
}
