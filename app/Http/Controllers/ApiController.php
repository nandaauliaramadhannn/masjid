<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Finance;
use App\Models\FridaySermon;
use App\Models\Imam;
use App\Models\MosqueSetting;
use App\Models\PrayerTime;
use App\Models\RunningText;
use App\Models\Slide;
use Illuminate\Http\JsonResponse;

class ApiController extends Controller
{
    /**
     * Get all data for TV display (fetched every X seconds).
     */
    public function tvData(): JsonResponse
    {
        $mosque = MosqueSetting::getSettings();
        $prayerTime = PrayerTime::getToday();
        $finance = Finance::getActive();
        $sermon = FridaySermon::getUpcoming();
        $imams = Imam::active()->get();
        $announcements = Announcement::active()->get();
        $runningTexts = RunningText::active()->get();
        $slides = Slide::active()->get();

        return response()->json([
            'mosque' => $mosque,
            'prayer_time' => $prayerTime,
            'finance' => $finance ? [
                'period_label' => $finance->period_label,
                'saldo_awal' => $finance->saldo_awal,
                'pemasukan' => $finance->pemasukan,
                'pengeluaran' => $finance->pengeluaran,
                'sisa_saldo' => $finance->sisa_saldo,
            ] : null,
            'sermon' => $sermon,
            'imams' => $imams->map(function ($imam) {
                return [
                    'id' => $imam->id,
                    'name' => $imam->name,
                    'title' => $imam->title,
                    'photo' => $imam->photo ? asset('storage/' . $imam->photo) : null,
                ];
            }),
            'announcements' => $announcements->map(function ($a) {
                return [
                    'id' => $a->id,
                    'title' => $a->title,
                    'content' => $a->content,
                    'image' => $a->image ? asset('storage/' . $a->image) : null,
                    'type' => $a->type,
                ];
            }),
            'running_texts' => $runningTexts->pluck('text'),
            'slides' => $slides,
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
