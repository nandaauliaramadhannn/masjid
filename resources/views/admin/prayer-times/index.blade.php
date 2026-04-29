@extends('admin.layouts.app')

@section('title', 'Waktu Sholat')
@section('subtitle', 'Kelola jadwal waktu sholat harian')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <div></div>
    <a href="{{ route('admin.prayer-times.create') }}" class="btn-primary">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Jadwal
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Imsak</th>
                    <th>Subuh</th>
                    <th>Terbit</th>
                    <th>Dzuhur</th>
                    <th>Ashar</th>
                    <th>Maghrib</th>
                    <th>Isya</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prayerTimes as $pt)
                <tr>
                    <td style="font-weight: 600; color: #1e293b;">{{ $pt->date->format('d/m/Y') }}</td>
                    <td>{{ $pt->imsak ? \Carbon\Carbon::parse($pt->imsak)->format('H:i') : '-' }}</td>
                    <td>{{ $pt->subuh ? \Carbon\Carbon::parse($pt->subuh)->format('H:i') : '-' }}</td>
                    <td>{{ $pt->terbit ? \Carbon\Carbon::parse($pt->terbit)->format('H:i') : '-' }}</td>
                    <td>{{ $pt->dzuhur ? \Carbon\Carbon::parse($pt->dzuhur)->format('H:i') : '-' }}</td>
                    <td>{{ $pt->ashar ? \Carbon\Carbon::parse($pt->ashar)->format('H:i') : '-' }}</td>
                    <td>{{ $pt->maghrib ? \Carbon\Carbon::parse($pt->maghrib)->format('H:i') : '-' }}</td>
                    <td>{{ $pt->isya ? \Carbon\Carbon::parse($pt->isya)->format('H:i') : '-' }}</td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('admin.prayer-times.edit', $pt) }}" class="btn-warning">Edit</a>
                            <form action="{{ route('admin.prayer-times.destroy', $pt) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada data jadwal sholat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">{{ $prayerTimes->links() }}</div>
</div>
@endsection
