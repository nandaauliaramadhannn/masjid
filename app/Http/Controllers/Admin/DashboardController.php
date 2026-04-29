<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Finance;
use App\Models\FridaySermon;
use App\Models\Imam;
use App\Models\MosqueSetting;
use App\Models\PrayerTime;
use App\Models\RunningText;
use App\Models\Slide;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'prayer_times' => PrayerTime::count(),
            'imams' => Imam::where('is_active', true)->count(),
            'announcements' => Announcement::where('is_active', true)->count(),
            'running_texts' => RunningText::where('is_active', true)->count(),
            'finances' => Finance::where('is_active', true)->count(),
            'sermons' => FridaySermon::where('is_active', true)->count(),
        ];

        $mosque = MosqueSetting::getSettings();
        $todayPrayer = PrayerTime::getToday();
        $activeFinance = Finance::getActive();
        $upcomingSermon = FridaySermon::getUpcoming();

        return view('admin.dashboard', compact('stats', 'mosque', 'todayPrayer', 'activeFinance', 'upcomingSermon'));
    }
}
