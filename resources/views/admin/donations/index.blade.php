@extends('admin.layouts.app')
@section('title', 'Channel Donasi')
@section('subtitle', 'Kelola nomor rekening & channel donasi masjid')
@section('content')
<div style="display:flex;justify-content:flex-end;margin-bottom:1rem">
    <a href="{{ route('admin.donations.create') }}" class="btn-primary">+ Tambah Channel</a>
</div>
<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead><tr><th>Urutan</th><th>Logo</th><th>Nama Bank/Channel</th><th>No. Rekening</th><th>Atas Nama</th><th>Tipe</th><th>QR</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($channels as $ch)
                <tr>
                    <td style="font-weight:600">{{ $ch->sort_order }}</td>
                    <td>@if($ch->logo)<img src="{{ asset('storage/'.$ch->logo) }}" style="height:28px">@else - @endif</td>
                    <td style="font-weight:700;color:#1e293b">{{ $ch->bank_name }}</td>
                    <td style="font-family:monospace;font-weight:700;color:#0d9488;letter-spacing:1px">{{ $ch->account_number ?? '-' }}</td>
                    <td>{{ $ch->account_holder ?? '-' }}</td>
                    <td><span class="badge badge-info">{{ strtoupper($ch->type) }}</span></td>
                    <td>@if($ch->qr_image)<img src="{{ asset('storage/'.$ch->qr_image) }}" style="height:35px;border-radius:4px">@else - @endif</td>
                    <td>@if($ch->is_active)<span class="badge badge-success">Aktif</span>@else<span class="badge badge-danger">Nonaktif</span>@endif</td>
                    <td>
                        <div style="display:flex;gap:0.5rem">
                            <a href="{{ route('admin.donations.edit', $ch) }}" class="btn-warning">Edit</a>
                            <form action="{{ route('admin.donations.destroy', $ch) }}" method="POST" onsubmit="return confirm('Hapus channel ini?')">@csrf @method('DELETE')<button type="submit" class="btn-danger">Hapus</button></form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;color:#64748b;padding:2rem">Belum ada channel donasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">{{ $channels->links() }}</div>
</div>
@endsection
