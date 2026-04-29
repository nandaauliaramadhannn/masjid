<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\DkmMember;
use App\Models\DonationChannel;
use App\Models\Finance;
use App\Models\FridaySermon;
use App\Models\Imam;
use App\Models\MosqueSetting;
use App\Models\PrayerTime;
use App\Models\RunningText;
use App\Models\Slide;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin Masjid',
            'email' => 'admin@masjid.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Mosque settings
        MosqueSetting::create([
            'name' => 'Masjid Jami Baiturrahman',
            'address' => 'Perum Pesona Cilegon & Grand Pesona, Kec. Bojonegara, Kab. Serang, Provinsi Banten',
            'city' => 'Serang',
            'province' => 'Banten',
            'latitude' => -6.0474,
            'longitude' => 106.0542,
            'slide_duration' => 10,
            'fetch_interval' => 30,
        ]);

        // Prayer times for today
        PrayerTime::create([
            'date' => now()->toDateString(),
            'imsak' => '04:28',
            'subuh' => '04:38',
            'terbit' => '05:52',
            'dzuhur' => '11:56',
            'ashar' => '15:16',
            'maghrib' => '17:52',
            'isya' => '19:03',
        ]);

        // Finance
        Finance::create([
            'period_label' => '25 April - 01 Mei 2025',
            'period_start' => '2025-04-25',
            'period_end' => '2025-05-01',
            'saldo_awal' => 17214800,
            'pemasukan' => 6270000,
            'pengeluaran' => 5224000,
            'is_active' => true,
        ]);

        // Friday Sermon
        FridaySermon::create([
            'date' => now()->next('Friday')->toDateString(),
            'hijri_date' => '04 Dzulqa\'dah 1446 H',
            'imam' => 'Ustadz Abdul Muiz',
            'khotib' => 'Ustadz Faridulloh S.Pdi',
            'muazin' => 'Adinda Hanaji',
            'is_active' => true,
        ]);

        // Imams
        $imams = [
            ['name' => 'Ustad Mulyadi', 'title' => 'Ustad', 'sort_order' => 1],
            ['name' => 'Ustad Abdul Muidz', 'title' => 'Ustad', 'sort_order' => 2],
            ['name' => 'Ustad Agus Mukhlis', 'title' => 'Ustad', 'sort_order' => 3],
            ['name' => 'Ustad Edi Supriyadi', 'title' => 'Ustad', 'sort_order' => 4],
        ];

        foreach ($imams as $imam) {
            Imam::create(array_merge($imam, ['is_active' => true]));
        }

        // Announcements
        Announcement::create([
            'title' => 'NgaMals - Ngaji Malam Sabtu',
            'content' => 'Bersama : Ust. Ridwan | Tiap Malam SABTU Pekan Ini Ba\'da Sholat Isya',
            'type' => 'event',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Running Texts
        $texts = [
            'Selamat datang di Masjid Jami Baiturrahman Pesona',
            'Jadilah pemuda yang hatinya terpaut dengan masjid',
            'Mari makmurkan masjid dengan sholat berjamaah',
        ];

        foreach ($texts as $i => $text) {
            RunningText::create([
                'text' => $text,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        // DKM Members
        $dkmMembers = [
            ['name' => 'Bpk. H. Ahmad', 'position' => 'Ketua DKM', 'sort_order' => 1],
            ['name' => 'Bpk. Budi Santoso', 'position' => 'Sekretaris', 'sort_order' => 2],
            ['name' => 'Bpk. Cecep', 'position' => 'Bendahara', 'sort_order' => 3],
        ];

        foreach ($dkmMembers as $dkm) {
            DkmMember::create(array_merge($dkm, ['is_active' => true]));
        }

        // Donation Channels
        $donationChannels = [
            [
                'bank_name' => 'BSI (Bank Syariah Indonesia)',
                'account_number' => '7123456789',
                'account_holder' => 'DKM Masjid Baiturrahman',
                'type' => 'bank',
                'description' => 'Untuk infaq operasional masjid',
                'sort_order' => 1
            ],
            [
                'bank_name' => 'Mandiri',
                'account_number' => '163000123456',
                'account_holder' => 'DKM Masjid Baiturrahman',
                'type' => 'bank',
                'description' => 'Untuk sedekah anak yatim',
                'sort_order' => 2
            ]
        ];

        foreach ($donationChannels as $channel) {
            DonationChannel::create(array_merge($channel, ['is_active' => true]));
        }

        // Slides configuration
        $slides = [
            ['type' => 'profil', 'title' => 'Profil Masjid', 'sort_order' => 1, 'duration' => 10],
            ['type' => 'announcement', 'title' => 'Pengumuman', 'sort_order' => 2, 'duration' => 10],
            ['type' => 'imam', 'title' => 'Dewan Imam', 'sort_order' => 3, 'duration' => 10],
            ['type' => 'khutbah', 'title' => 'Khutbah Jum\'at', 'sort_order' => 4, 'duration' => 10],
            ['type' => 'keuangan', 'title' => 'Laporan Keuangan', 'sort_order' => 5, 'duration' => 10],
        ];

        foreach ($slides as $slide) {
            Slide::create(array_merge($slide, ['is_active' => true]));
        }
    }
}
