@extends('admin.layouts.app')
@section('title', 'Struktur DKM')
@section('subtitle', 'Kelola anggota Dewan Kemakmuran Masjid')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
    <div></div>
    <a href="{{ route('admin.dkm-members.create') }}" class="btn-primary">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Anggota
    </a>
</div>
<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead><tr><th>Urutan</th><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($members as $m)
                <tr>
                    <td style="font-weight:600">{{ $m->sort_order }}</td>
                    <td>
                        @if($m->photo)
                            <img src="{{ asset('storage/'.$m->photo) }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid #e2e8f0">
                        @else
                            <div style="width:40px;height:40px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-weight:800;color:#64748b;font-size:0.9rem">{{ strtoupper(substr($m->name,0,1)) }}</div>
                        @endif
                    </td>
                    <td style="font-weight:600;color:#1e293b">{{ $m->name }}</td>
                    <td style="color:#0d9488;font-weight:600">{{ $m->position }}</td>
                    <td>@if($m->is_active)<span class="badge badge-success">Aktif</span>@else<span class="badge badge-danger">Nonaktif</span>@endif</td>
                    <td>
                        <div style="display:flex;gap:0.5rem">
                            <a href="{{ route('admin.dkm-members.edit', $m) }}" class="btn-warning">Edit</a>
                            <form action="{{ route('admin.dkm-members.destroy', $m) }}" method="POST" onsubmit="return confirm('Hapus anggota ini?')">@csrf @method('DELETE')<button type="submit" class="btn-danger">Hapus</button></form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:#64748b;padding:2rem">Belum ada anggota DKM.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">{{ $members->links() }}</div>
</div>
@endsection
