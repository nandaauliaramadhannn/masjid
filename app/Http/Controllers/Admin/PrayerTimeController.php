<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrayerTime;
use Illuminate\Http\Request;

class PrayerTimeController extends Controller
{
    public function index()
    {
        $prayerTimes = PrayerTime::orderBy('date', 'desc')->paginate(15);
        return view('admin.prayer-times.index', compact('prayerTimes'));
    }

    public function create()
    {
        return view('admin.prayer-times.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date|unique:prayer_times,date',
            'imsak' => 'nullable|date_format:H:i',
            'subuh' => 'nullable|date_format:H:i',
            'terbit' => 'nullable|date_format:H:i',
            'dzuhur' => 'nullable|date_format:H:i',
            'ashar' => 'nullable|date_format:H:i',
            'maghrib' => 'nullable|date_format:H:i',
            'isya' => 'nullable|date_format:H:i',
        ]);

        PrayerTime::create($validated);

        return redirect()->route('admin.prayer-times.index')
            ->with('success', 'Jadwal sholat berhasil ditambahkan.');
    }

    public function edit(PrayerTime $prayerTime)
    {
        return view('admin.prayer-times.form', compact('prayerTime'));
    }

    public function update(Request $request, PrayerTime $prayerTime)
    {
        $validated = $request->validate([
            'date' => 'required|date|unique:prayer_times,date,' . $prayerTime->id,
            'imsak' => 'nullable|date_format:H:i',
            'subuh' => 'nullable|date_format:H:i',
            'terbit' => 'nullable|date_format:H:i',
            'dzuhur' => 'nullable|date_format:H:i',
            'ashar' => 'nullable|date_format:H:i',
            'maghrib' => 'nullable|date_format:H:i',
            'isya' => 'nullable|date_format:H:i',
        ]);

        $prayerTime->update($validated);

        return redirect()->route('admin.prayer-times.index')
            ->with('success', 'Jadwal sholat berhasil diperbarui.');
    }

    public function destroy(PrayerTime $prayerTime)
    {
        $prayerTime->delete();

        return redirect()->route('admin.prayer-times.index')
            ->with('success', 'Jadwal sholat berhasil dihapus.');
    }
}
