@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan data konten TV Masjid')

@section('content')
<!-- Stats Grid -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin-bottom:2rem">
    <div class="card card-hover stat-card cyan">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <div style="font-size:0.7rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em">Jadwal Sholat</div>
                <div style="font-size:1.75rem;font-weight:800;color:#1e293b;margin-top:0.25rem">{{ $stats['prayer_times'] }}</div>
            </div>
            <div style="width:2.5rem;height:2.5rem;background:rgba(6,182,212,0.1);border-radius:0.5rem;display:flex;align-items:center;justify-content:center">
                <svg width="18" height="18" fill="none" stroke="#06b6d4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    <div class="card card-hover stat-card emerald">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <div style="font-size:0.7rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em">Dewan Imam</div>
                <div style="font-size:1.75rem;font-weight:800;color:#1e293b;margin-top:0.25rem">{{ $stats['imams'] }}</div>
            </div>
            <div style="width:2.5rem;height:2.5rem;background:rgba(16,185,129,0.1);border-radius:0.5rem;display:flex;align-items:center;justify-content:center">
                <svg width="18" height="18" fill="none" stroke="#10b981" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
    </div>

    <div class="card card-hover stat-card blue">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <div style="font-size:0.7rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em">Pengumuman</div>
                <div style="font-size:1.75rem;font-weight:800;color:#1e293b;margin-top:0.25rem">{{ $stats['announcements'] }}</div>
            </div>
            <div style="width:2.5rem;height:2.5rem;background:rgba(59,130,246,0.1);border-radius:0.5rem;display:flex;align-items:center;justify-content:center">
                <svg width="18" height="18" fill="none" stroke="#3b82f6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
            </div>
        </div>
    </div>

    <div class="card card-hover stat-card amber">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <div style="font-size:0.7rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em">Running Text</div>
                <div style="font-size:1.75rem;font-weight:800;color:#1e293b;margin-top:0.25rem">{{ $stats['running_texts'] }}</div>
            </div>
            <div style="width:2.5rem;height:2.5rem;background:rgba(245,158,11,0.1);border-radius:0.5rem;display:flex;align-items:center;justify-content:center">
                <svg width="18" height="18" fill="none" stroke="#f59e0b" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
            </div>
        </div>
    </div>

    <div class="card card-hover stat-card rose">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <div style="font-size:0.7rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em">Keuangan</div>
                <div style="font-size:1.75rem;font-weight:800;color:#1e293b;margin-top:0.25rem">{{ $stats['finances'] }}</div>
            </div>
            <div style="width:2.5rem;height:2.5rem;background:rgba(244,63,94,0.1);border-radius:0.5rem;display:flex;align-items:center;justify-content:center">
                <svg width="18" height="18" fill="none" stroke="#f43f5e" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    <div class="card card-hover stat-card violet">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <div style="font-size:0.7rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em">Khutbah</div>
                <div style="font-size:1.75rem;font-weight:800;color:#1e293b;margin-top:0.25rem">{{ $stats['sermons'] }}</div>
            </div>
            <div style="width:2.5rem;height:2.5rem;background:rgba(139,92,246,0.1);border-radius:0.5rem;display:flex;align-items:center;justify-content:center">
                <svg width="18" height="18" fill="none" stroke="#8b5cf6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            </div>
        </div>
    </div>
</div>

<!-- Quick Info Cards -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(350px,1fr));gap:1.5rem">
    <!-- Today's Prayer Times -->
    <div class="card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem">
            <h3 style="font-size:0.95rem;font-weight:700;color:#1e293b">Jadwal Sholat Hari Ini</h3>
            <span class="badge badge-info">{{ now()->format('d M Y') }}</span>
        </div>
        @if($todayPrayer)
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:0.5rem">
                @foreach(['subuh','dzuhur','ashar','maghrib','isya','imsak','terbit'] as $prayer)
                    @if($todayPrayer->$prayer)
                    <div style="text-align:center;padding:0.5rem;background:rgba(20,184,166,0.05);border-radius:0.375rem;border:1px solid rgba(20,184,166,0.1)">
                        <div style="font-size:0.65rem;color:#64748b;text-transform:uppercase;font-weight:600">{{ ucfirst($prayer) }}</div>
                        <div style="font-size:0.9rem;font-weight:700;color:#0d9488;margin-top:0.15rem">{{ \Carbon\Carbon::parse($todayPrayer->$prayer)->format('H:i') }}</div>
                    </div>
                    @endif
                @endforeach
            </div>
        @else
            <p style="color:#64748b;font-size:0.85rem">Belum ada jadwal untuk hari ini. <a href="{{ route('admin.prayer-times.create') }}" style="color:#0d9488">Tambah sekarang →</a></p>
        @endif
    </div>

    <!-- Active Finance -->
    <div class="card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem">
            <h3 style="font-size:0.95rem;font-weight:700;color:#1e293b">Laporan Keuangan Aktif</h3>
            @if($activeFinance)<span class="badge badge-success">Aktif</span>@endif
        </div>
        @if($activeFinance)
            <div style="font-size:0.8rem;color:#64748b;margin-bottom:0.75rem">Periode: {{ $activeFinance->period_label }}</div>
            <div style="display:flex;flex-direction:column;gap:0.5rem">
                <div style="display:flex;justify-content:space-between;font-size:0.85rem"><span style="color:#94a3b8">Saldo Awal</span><span style="color:#1e293b;font-weight:600">Rp {{ number_format($activeFinance->saldo_awal,0,',','.') }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:0.85rem"><span style="color:#059669">Pemasukan</span><span style="color:#059669;font-weight:600">+ Rp {{ number_format($activeFinance->pemasukan,0,',','.') }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:0.85rem"><span style="color:#dc2626">Pengeluaran</span><span style="color:#dc2626;font-weight:600">- Rp {{ number_format($activeFinance->pengeluaran,0,',','.') }}</span></div>
                <div style="border-top:1px solid #e2e8f0;padding-top:0.5rem;display:flex;justify-content:space-between;font-size:0.95rem"><span style="color:#1e293b;font-weight:700">Sisa Saldo</span><span style="color:#0d9488;font-weight:800">Rp {{ number_format($activeFinance->sisa_saldo,0,',','.') }}</span></div>
            </div>
        @else
            <p style="color:#64748b;font-size:0.85rem">Belum ada laporan aktif. <a href="{{ route('admin.finances.create') }}" style="color:#0d9488">Tambah sekarang →</a></p>
        @endif
    </div>

    <!-- Upcoming Sermon -->
    <div class="card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem">
            <h3 style="font-size:0.95rem;font-weight:700;color:#1e293b">Khutbah Jum'at Mendatang</h3>
        </div>
        @if($upcomingSermon)
            <div style="font-size:0.8rem;color:#64748b;margin-bottom:0.75rem">{{ $upcomingSermon->hijri_date }} / {{ $upcomingSermon->date->format('d M Y') }}</div>
            <div style="display:flex;flex-direction:column;gap:0.5rem">
                <div style="display:flex;justify-content:space-between;font-size:0.85rem"><span style="color:#94a3b8">Imam</span><span style="color:#1e293b;font-weight:600">{{ $upcomingSermon->imam }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:0.85rem"><span style="color:#94a3b8">Khotib</span><span style="color:#1e293b;font-weight:600">{{ $upcomingSermon->khotib }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:0.85rem"><span style="color:#94a3b8">Muazin</span><span style="color:#1e293b;font-weight:600">{{ $upcomingSermon->muazin }}</span></div>
            </div>
        @else
            <p style="color:#64748b;font-size:0.85rem">Belum ada jadwal khutbah. <a href="{{ route('admin.friday-sermons.create') }}" style="color:#0d9488">Tambah sekarang →</a></p>
        @endif
    </div>

    <!-- Mosque Info -->
    <div class="card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem">
            <h3 style="font-size:0.95rem;font-weight:700;color:#1e293b">Info Masjid</h3>
            <a href="{{ route('admin.settings.mosque') }}" style="font-size:0.75rem;color:#0d9488;text-decoration:none">Edit →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:0.5rem">
            <div style="font-size:0.95rem;font-weight:700;color:#1e293b">{{ $mosque->name }}</div>
            <div style="font-size:0.8rem;color:#64748b;line-height:1.4">{{ $mosque->address }}</div>
            <div style="display:flex;gap:1rem;margin-top:0.25rem">
                <span style="font-size:0.75rem;color:#94a3b8">Durasi Slide: <strong style="color:#1e293b">{{ $mosque->slide_duration }}s</strong></span>
                <span style="font-size:0.75rem;color:#94a3b8">Refresh: <strong style="color:#1e293b">{{ $mosque->fetch_interval }}s</strong></span>
            </div>
        </div>
    </div>
</div>
@endsection
