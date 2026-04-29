@extends('admin.layouts.app')

@section('title', isset($prayerTime) ? 'Edit Jadwal Sholat' : 'Tambah Jadwal Sholat')
@section('subtitle', isset($prayerTime) ? 'Edit jadwal waktu sholat' : 'Input jadwal waktu sholat baru')

@section('content')
<div class="card" style="max-width: 700px;">
    <form method="POST" action="{{ isset($prayerTime) ? route('admin.prayer-times.update', $prayerTime) : route('admin.prayer-times.store') }}">
        @csrf
        @if(isset($prayerTime)) @method('PUT') @endif

        <div class="form-group">
            <label class="form-label">Tanggal</label>
            <input type="date" name="date" class="form-input" value="{{ old('date', isset($prayerTime) ? $prayerTime->date->format('Y-m-d') : '') }}" required>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 1rem;">
            @foreach(['imsak', 'subuh', 'terbit', 'dzuhur', 'ashar', 'maghrib', 'isya'] as $prayer)
            <div class="form-group">
                <label class="form-label">{{ ucfirst($prayer) }}</label>
                <input type="time" name="{{ $prayer }}" class="form-input" value="{{ old($prayer, isset($prayerTime) ? ($prayerTime->$prayer ? \Carbon\Carbon::parse($prayerTime->$prayer)->format('H:i') : '') : '') }}">
            </div>
            @endforeach
        </div>

        <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
            <button type="submit" class="btn-primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ isset($prayerTime) ? 'Perbarui' : 'Simpan' }}
            </button>
            <a href="{{ route('admin.prayer-times.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
