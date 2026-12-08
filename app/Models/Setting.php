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

    /** Definisi field konten: key => [label, tipe, grup, bantuan] */
    public const FIELDS = [
        'company_name'        => ['Nama perusahaan', 'text', 'Identitas', null],
        'tagline'             => ['Tagline', 'text', 'Identitas', null],
        'license_number'      => ['Nomor izin Bank Indonesia (KUPVA BB)', 'text', 'Identitas', 'Kosongkan jika belum ingin ditampilkan. Badge izin hanya muncul bila nomor terisi.'],
        'license_date'        => ['Tanggal izin', 'text', 'Identitas', 'Contoh: 21 Mei 2026'],
        'license_valid_until' => ['Izin berlaku sampai', 'text', 'Identitas', 'Contoh: 31 Desember 2027'],
        'hero_title'          => ['Judul utama beranda', 'text', 'Beranda', null],
        'hero_subtitle'       => ['Subjudul beranda', 'textarea', 'Beranda', null],
        'about_short'         => ['Ringkasan profil (beranda)', 'textarea', 'Tentang Kami', null],
        'about_long'          => ['Profil lengkap', 'textarea', 'Tentang Kami', 'Pisahkan paragraf dengan baris kosong.'],
        'history'             => ['Sejarah perusahaan', 'textarea', 'Tentang Kami', 'Kosongkan jika belum ada. Bagian ini disembunyikan bila kosong.'],
        'vision'              => ['Visi', 'textarea', 'Tentang Kami', 'Kosongkan jika belum ada. Bagian ini disembunyikan bila kosong.'],
        'mission'             => ['Misi (satu per baris)', 'textarea', 'Tentang Kami', null],
        'address'             => ['Alamat', 'textarea', 'Kontak & Lokasi', null],
        'whatsapp'            => ['WhatsApp utama (format 628xxx)', 'text', 'Kontak & Lokasi', 'Dipakai untuk tombol WhatsApp di semua halaman.'],
        'whatsapp_2'          => ['WhatsApp kedua (format 628xxx)', 'text', 'Kontak & Lokasi', 'Opsional.'],
        'phone'               => ['Telepon kantor (selain WhatsApp)', 'text', 'Kontak & Lokasi', 'Opsional, mis. (0361) 123456.'],
        'email'               => ['Email', 'text', 'Kontak & Lokasi', 'Opsional. Disembunyikan bila kosong.'],
        'hours_weekday'       => ['Jam buka Senin–Jumat', 'text', 'Kontak & Lokasi', 'Format 08:30-16:30. Kosongkan bila tutup.'],
        'hours_saturday'      => ['Jam buka Sabtu', 'text', 'Kontak & Lokasi', 'Format 08:30-14:00. Kosongkan bila tutup.'],
        'hours_sunday'        => ['Jam buka Minggu', 'text', 'Kontak & Lokasi', 'Format 08:30-14:30. Kosongkan bila tutup.'],
        'hours_note'          => ['Catatan jam buka', 'text', 'Kontak & Lokasi', null],
        'maps_url'            => ['Link Google Maps (petunjuk arah)', 'text', 'Kontak & Lokasi', 'Link dari tombol Bagikan di Google Maps.'],
        'maps_embed_url'      => ['URL embed Google Maps', 'text', 'Kontak & Lokasi', 'Google Maps → Bagikan → Sematkan peta → salin isi atribut src.'],
        'rate_note'           => ['Catatan di halaman kurs', 'textarea', 'Kurs', null],
    ];

    public static function allValues(): array
    {
        return Cache::rememberForever('settings.all', fn () => static::pluck('value', 'key')->all());
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $value = static::allValues()[$key] ?? null;

        return filled($value) ? $value : $default;
    }

    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('settings.all');
    }

    /** 6281239311012 -> 0812-3931-1012 */
    public static function formatPhone(?string $number): string
    {
        $digits = preg_replace('/\D/', '', (string) $number);
        if (str_starts_with($digits, '62')) {
            $digits = '0'.substr($digits, 2);
        }

        return trim(implode('-', str_split($digits, 4)), '-');
    }

    /** Daftar nomor WhatsApp yang terisi. */
    public static function whatsappNumbers(): array
    {
        return array_values(array_filter([static::get('whatsapp'), static::get('whatsapp_2')]));
    }
}
