<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use App\Models\Setting;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    public function index()
    {
        $weeklyHolidays = Setting::get('weekly_holidays', []);
        if (! is_array($weeklyHolidays)) {
            $weeklyHolidays = [];
        }

        $holidays = Holiday::orderBy('date', 'asc')->paginate(15);

        $dayOptions = [
            '1' => 'Senin',
            '2' => 'Selasa',
            '3' => 'Rabu',
            '4' => 'Kamis',
            '5' => 'Jumat',
            '6' => 'Sabtu',
            '0' => 'Minggu',
        ];

        return view('holidays.index', compact('weeklyHolidays', 'holidays', 'dayOptions'));
    }

    public function updateWeekly(Request $request)
    {
        $validated = $request->validate([
            'weekly_holidays' => 'nullable|array',
            'weekly_holidays.*' => 'in:0,1,2,3,4,5,6',
        ]);

        $selected = $validated['weekly_holidays'] ?? [];
        Setting::set('weekly_holidays', $selected);

        app(ActivityLogger::class)->log('holiday.update_weekly', 'Memperbarui pengaturan hari libur rutin mingguan.');

        return redirect()->route('holidays.index')->with('success', 'Pengaturan hari libur rutin mingguan berhasil disimpan.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date|unique:holidays,date',
            'name' => 'required|string|max:255',
        ], [
            'date.required' => 'Tanggal libur wajib diisi.',
            'date.unique' => 'Tanggal ini sudah terdaftar sebagai hari libur.',
            'name.required' => 'Keterangan/nama hari libur wajib diisi.',
        ]);

        Holiday::create($validated);

        app(ActivityLogger::class)->log('holiday.create', 'Menambahkan hari libur: '.$validated['date'].' ('.$validated['name'].').');

        return redirect()->route('holidays.index')->with('success', 'Hari libur berhasil ditambahkan.');
    }

    public function destroy(Holiday $holiday)
    {
        $date = $holiday->date ? $holiday->date->format('d/m/Y') : '-';
        $name = $holiday->name;

        $holiday->delete();

        app(ActivityLogger::class)->log('holiday.delete', 'Menghapus hari libur: '.$date.' ('.$name.').');

        return redirect()->route('holidays.index')->with('success', 'Hari libur '.$name.' berhasil dihapus.');
    }
}
