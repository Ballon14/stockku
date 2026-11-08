<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    protected $fillable = [
        'date',
        'name',
    ];

    protected $casts = [
        'date' => 'date:Y-m-d',
    ];

    public static function isHoliday(Carbon|string $date): bool
    {
        try {
            $carbon = is_string($date) ? Carbon::parse($date) : $date->copy();
            $dayOfWeek = (string) $carbon->dayOfWeek; // 0 = Minggu, 1 = Senin, dst.

            // 1. Cek Hari Rutin Mingguan (default: [])
            $weeklyHolidays = Setting::get('weekly_holidays', []);
            if (is_array($weeklyHolidays) && in_array($dayOfWeek, $weeklyHolidays, true)) {
                return true;
            }

            // 2. Cek Tanggal Kalender Libur Khusus
            return static::whereDate('date', $carbon->toDateString())->exists();
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function getHolidayReason(Carbon|string $date): ?string
    {
        try {
            $carbon = is_string($date) ? Carbon::parse($date) : $date->copy();
            $dayOfWeek = (string) $carbon->dayOfWeek;

            // Cek tanggal khusus terlebih dahulu
            $holiday = static::whereDate('date', $carbon->toDateString())->first();
            if ($holiday) {
                return $holiday->name;
            }

            $weeklyHolidays = Setting::get('weekly_holidays', []);
            if (is_array($weeklyHolidays) && in_array($dayOfWeek, $weeklyHolidays, true)) {
                $dayNames = [
                    '0' => 'Minggu',
                    '1' => 'Senin',
                    '2' => 'Selasa',
                    '3' => 'Rabu',
                    '4' => 'Kamis',
                    '5' => 'Jumat',
                    '6' => 'Sabtu',
                ];

                return 'Libur Rutin (' . ($dayNames[$dayOfWeek] ?? 'Mingguan') . ')';
            }

            return null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
