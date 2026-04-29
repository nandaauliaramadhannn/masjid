@extends('admin.layouts.app')
@section('title', 'Running Text')
@section('subtitle', 'Kelola teks berjalan di footer TV')
@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <div></div>
    <a href="{{ route('admin.running-texts.create') }}" class="btn-primary">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Teks
    </a>
</div>
<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead><tr><th>Urutan</th><th>Teks</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($texts as $t)
                <tr>
                    <td style="font-weight: 600;">{{ $t->sort_order }}</td>
                    <td style="color: #1e293b;">{{ Str::limit($t->text, 80) }}</td>
                    <td>@if($t->is_active)<span class="badge badge-success">Aktif</span>@else<span class="badge badge-danger">Nonaktif</span>@endif</td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('admin.running-texts.edit', $t) }}" class="btn-warning">Edit</a>
                            <form action="{{ route('admin.running-texts.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button type="submit" class="btn-danger">Hapus</button></form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada running text.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">{{ $texts->links() }}</div>
</div>
@endsection
