<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\DkmMember;
use App\Models\Finance;
use App\Models\FridaySermon;
use App\Models\Imam;
use App\Models\MosqueSetting;
use App\Models\PrayerTime;
use App\Models\RunningText;
use App\Models\Slide;

class TvDisplayController extends Controller
{
    public function index()
    {
        $mosque = MosqueSetting::getSettings();
        $prayerTime = PrayerTime::getToday();
        $finance = Finance::getActive();
        $sermon = FridaySermon::getUpcoming();
        $imams = Imam::active()->get();
        $dkmMembers = DkmMember::active()->get();
        $announcements = Announcement::active()->get();
        $runningTexts = RunningText::active()->get();
        $slides = Slide::active()->get();

        return view('tv.display', compact(
            'mosque', 'prayerTime', 'finance', 'sermon',
            'imams', 'dkmMembers', 'announcements', 'runningTexts', 'slides'
        ));
    }
}
