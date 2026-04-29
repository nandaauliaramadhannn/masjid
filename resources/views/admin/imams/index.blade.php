@extends('admin.layouts.app')
@section('title', 'Dewan Imam')
@section('subtitle', 'Kelola data imam masjid')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
    <div></div>
    <a href="{{ route('admin.imams.create') }}" class="btn-primary">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Imam
    </a>
</div>
<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead><tr><th>Urutan</th><th>Foto</th><th>Nama</th><th>Gelar</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($imams as $imam)
                <tr>
                    <td style="font-weight:600">{{ $imam->sort_order }}</td>
                    <td>
                        @if($imam->photo)
                            <img src="{{ asset('storage/'.$imam->photo) }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid #e2e8f0">
                        @else
                            <div style="width:40px;height:40px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-weight:800;color:#64748b;font-size:0.9rem">{{ strtoupper(substr($imam->name,0,1)) }}</div>
                        @endif
                    </td>
                    <td style="font-weight:600;color:#1e293b">{{ $imam->name }}</td>
                    <td style="color:#64748b">{{ $imam->title ?? '-' }}</td>
                    <td>@if($imam->is_active)<span class="badge badge-success">Aktif</span>@else<span class="badge badge-danger">Nonaktif</span>@endif</td>
                    <td>
                        <div style="display:flex;gap:0.5rem">
                            <a href="{{ route('admin.imams.edit', $imam) }}" class="btn-warning">Edit</a>
                            <form action="{{ route('admin.imams.destroy', $imam) }}" method="POST" onsubmit="return confirm('Hapus imam ini?')">@csrf @method('DELETE')<button type="submit" class="btn-danger">Hapus</button></form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:#64748b;padding:2rem">Belum ada data imam.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">{{ $imams->links() }}</div>
</div>
@endsection
