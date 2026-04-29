@extends('admin.layouts.app')
@section('title', 'Pengaturan Slide')
@section('subtitle', 'Atur urutan dan durasi tampil slide di TV')
@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <div></div>
    <a href="{{ route('admin.slides.create') }}" class="btn-primary">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Slide
    </a>
</div>
<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead><tr><th>Urutan</th><th>Tipe</th><th>Judul</th><th>Durasi</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($slides as $s)
                <tr>
                    <td style="font-weight: 600;">{{ $s->sort_order }}</td>
                    <td><span class="badge badge-info">{{ ucfirst($s->type) }}</span></td>
                    <td style="color: #1e293b;">{{ $s->title ?? '-' }}</td>
                    <td>{{ $s->duration }}s</td>
                    <td>@if($s->is_active)<span class="badge badge-success">Aktif</span>@else<span class="badge badge-danger">Nonaktif</span>@endif</td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('admin.slides.edit', $s) }}" class="btn-warning">Edit</a>
                            <form action="{{ route('admin.slides.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button type="submit" class="btn-danger">Hapus</button></form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada slide.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
