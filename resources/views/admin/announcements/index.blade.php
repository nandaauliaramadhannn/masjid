@extends('admin.layouts.app')
@section('title', 'Pengumuman')
@section('subtitle', 'Kelola slide pengumuman')
@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <div></div>
    <a href="{{ route('admin.announcements.create') }}" class="btn-primary">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Pengumuman
    </a>
</div>
<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead><tr><th>Urutan</th><th>Judul</th><th>Tipe</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($announcements as $a)
                <tr>
                    <td style="font-weight: 600;">{{ $a->sort_order }}</td>
                    <td style="font-weight: 600; color: #1e293b;">{{ $a->title }}</td>
                    <td><span class="badge badge-info">{{ ucfirst($a->type) }}</span></td>
                    <td>@if($a->is_active)<span class="badge badge-success">Aktif</span>@else<span class="badge badge-danger">Nonaktif</span>@endif</td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('admin.announcements.edit', $a) }}" class="btn-warning">Edit</a>
                            <form action="{{ route('admin.announcements.destroy', $a) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button type="submit" class="btn-danger">Hapus</button></form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada pengumuman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">{{ $announcements->links() }}</div>
</div>
@endsection
