<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\FridaySermonController;
use App\Http\Controllers\Admin\ImamController;
use App\Http\Controllers\Admin\MosqueSettingController;
use App\Http\Controllers\Admin\PrayerTimeController;
use App\Http\Controllers\Admin\RunningTextController;
use App\Http\Controllers\Admin\SlideController;
use App\Http\Controllers\Admin\DkmMemberController;
use App\Http\Controllers\Admin\DonationController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\TvDisplayController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Landing Page (Website Masjid)
Route::get('/', [LandingController::class, 'index'])->name('landing');

// TV Display (untuk layar TV masjid)
Route::get('/tv', [TvDisplayController::class, 'index'])->name('tv.display');

// API for TV Display auto-fetch
Route::get('/api/tv-data', [ApiController::class, 'tvData'])->name('api.tv-data');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (Protected)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Waktu Sholat
    Route::resource('prayer-times', PrayerTimeController::class)->except(['show']);

    // Keuangan
    Route::resource('finances', FinanceController::class)->except(['show']);

    // Donasi (Channel Rekening)
    Route::resource('donations', DonationController::class)->except(['show'])->parameters(['donations' => 'donation:id']);

    // Khutbah Jum'at
    Route::resource('friday-sermons', FridaySermonController::class)->except(['show']);

    // Dewan Imam
    Route::resource('imams', ImamController::class)->except(['show']);

    // Struktur DKM
    Route::resource('dkm-members', DkmMemberController::class)->except(['show']);

    // Pengumuman
    Route::resource('announcements', AnnouncementController::class)->except(['show']);

    // Running Text
    Route::resource('running-texts', RunningTextController::class)->except(['show']);

    // Pengaturan Slide
    Route::resource('slides', SlideController::class)->except(['show']);

    // Pengaturan Masjid
    Route::get('/settings/mosque', [MosqueSettingController::class, 'edit'])->name('settings.mosque');
    Route::put('/settings/mosque', [MosqueSettingController::class, 'update']);
});
