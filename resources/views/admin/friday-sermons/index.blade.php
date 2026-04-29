@extends('admin.layouts.app')

@section('title', 'Khutbah Jum\'at')
@section('subtitle', 'Kelola jadwal imam, khotib, dan muazin Jum\'at')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <div></div>
    <a href="{{ route('admin.friday-sermons.create') }}" class="btn-primary">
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
                    <th>Tanggal Hijri</th>
                    <th>Imam</th>
                    <th>Khotib</th>
                    <th>Muazin</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sermons as $s)
                <tr>
                    <td style="font-weight: 600; color: #1e293b;">{{ $s->date->format('d/m/Y') }}</td>
                    <td style="color: #94a3b8;">{{ $s->hijri_date ?? '-' }}</td>
                    <td>{{ $s->imam }}</td>
                    <td>{{ $s->khotib }}</td>
                    <td>{{ $s->muazin }}</td>
                    <td>
                        @if($s->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('admin.friday-sermons.edit', $s) }}" class="btn-warning">Edit</a>
                            <form action="{{ route('admin.friday-sermons.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada data khutbah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">{{ $sermons->links() }}</div>
</div>
@endsection
