<?php

namespace App\Support;

use App\Models\Setting;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Jam operasional kantor dari pengaturan admin (format "08:30-16:30").
 */
class BusinessHours
{
    public const PATTERN = '/^\s*([01]?\d|2[0-3])[:.]([0-5]\d)\s*[-–]\s*([01]?\d|2[0-3])[:.]([0-5]\d)\s*$/u';

    /** @return array<int, array{label: string, hours: ?string}> */
    public static function rows(): array
    {
        return [
            ['label' => 'Senin – Jumat', 'hours' => static::pretty(Setting::get('hours_weekday'))],
            ['label' => 'Sabtu', 'hours' => static::pretty(Setting::get('hours_saturday'))],
            ['label' => 'Minggu', 'hours' => static::pretty(Setting::get('hours_sunday'))],
        ];
    }

    /** Status buka/tutup saat ini, atau null bila jam belum diisi sama sekali. */
    public static function status(?CarbonInterface $now = null): ?array
    {
        $now = $now ?? Carbon::now(config('app.timezone'));

        $key = match ($now->dayOfWeekIso) {
            6 => 'hours_saturday',
            7 => 'hours_sunday',
            default => 'hours_weekday',
        };

        if (! array_filter(array_column(static::rows(), 'hours'))) {
            return null;
        }

        $range = static::parse(Setting::get($key));
        if (! $range) {
            return ['open' => false, 'text' => 'Hari ini tutup'];
        }

        $minutes = $now->hour * 60 + $now->minute;
        [$start, $end] = $range;

        if ($minutes >= $start && $minutes < $end) {
            return ['open' => true, 'text' => 'Sedang buka · tutup pukul '.static::hhmm($end).' '.static::zone()];
        }

        return ['open' => false, 'text' => $minutes < $start
            ? 'Sedang tutup · buka pukul '.static::hhmm($start).' '.static::zone()
            : 'Sudah tutup hari ini'];
    }

    public static function zone(): string
    {
        return match (config('app.timezone')) {
            'Asia/Jakarta', 'Asia/Pontianak' => 'WIB',
            'Asia/Jayapura' => 'WIT',
            default => 'WITA',
        };
    }

    /** @return array{0:int,1:int}|null menit sejak tengah malam */
    public static function parse(?string $value): ?array
    {
        if (! $value || ! preg_match(static::PATTERN, $value, $m)) {
            return null;
        }

        return [(int) $m[1] * 60 + (int) $m[2], (int) $m[3] * 60 + (int) $m[4]];
    }

    private static function pretty(?string $value): ?string
    {
        $range = static::parse($value);

        return $range ? static::hhmm($range[0]).' – '.static::hhmm($range[1]).' '.static::zone() : null;
    }

    private static function hhmm(int $minutes): string
    {
        return sprintf('%02d.%02d', intdiv($minutes, 60), $minutes % 60);
    }
}
