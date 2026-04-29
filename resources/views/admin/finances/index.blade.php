@extends('admin.layouts.app')

@section('title', 'Keuangan')
@section('subtitle', 'Kelola laporan keuangan masjid')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <div></div>
    <a href="{{ route('admin.finances.create') }}" class="btn-primary">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Laporan
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th>Saldo Awal</th>
                    <th>Pemasukan</th>
                    <th>Pengeluaran</th>
                    <th>Sisa Saldo</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($finances as $f)
                <tr>
                    <td style="font-weight: 600; color: #1e293b;">{{ $f->period_label }}</td>
                    <td>Rp {{ number_format($f->saldo_awal, 0, ',', '.') }}</td>
                    <td style="color: #059669;">+ Rp {{ number_format($f->pemasukan, 0, ',', '.') }}</td>
                    <td style="color: #dc2626;">- Rp {{ number_format($f->pengeluaran, 0, ',', '.') }}</td>
                    <td style="font-weight: 700; color: #0d9488;">Rp {{ number_format($f->sisa_saldo, 0, ',', '.') }}</td>
                    <td>
                        @if($f->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('admin.finances.edit', $f) }}" class="btn-warning">Edit</a>
                            <form action="{{ route('admin.finances.destroy', $f) }}" method="POST" onsubmit="return confirm('Hapus laporan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada data keuangan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">{{ $finances->links() }}</div>
</div>
@endsection
