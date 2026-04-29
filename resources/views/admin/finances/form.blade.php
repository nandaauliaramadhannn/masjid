@extends('admin.layouts.app')

@section('title', isset($finance) ? 'Edit Keuangan' : 'Tambah Keuangan')
@section('subtitle', isset($finance) ? 'Edit laporan keuangan' : 'Input laporan keuangan baru')

@section('content')
<div class="card" style="max-width: 700px;">
    <form method="POST" action="{{ isset($finance) ? route('admin.finances.update', $finance) : route('admin.finances.store') }}">
        @csrf
        @if(isset($finance)) @method('PUT') @endif

        <div class="form-group">
            <label class="form-label">Label Periode</label>
            <input type="text" name="period_label" class="form-input" value="{{ old('period_label', $finance->period_label ?? '') }}" placeholder="25 April - 01 Mei 2025" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="period_start" class="form-input" value="{{ old('period_start', isset($finance) ? $finance->period_start->format('Y-m-d') : '') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="period_end" class="form-input" value="{{ old('period_end', isset($finance) ? $finance->period_end->format('Y-m-d') : '') }}" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Sisa Saldo Periode Kemarin</label>
            <input type="number" name="saldo_awal" class="form-input" value="{{ old('saldo_awal', $finance->saldo_awal ?? 0) }}" min="0" step="1" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Pemasukan</label>
                <input type="number" name="pemasukan" class="form-input" value="{{ old('pemasukan', $finance->pemasukan ?? 0) }}" min="0" step="1" required>
            </div>
            <div class="form-group">
                <label class="form-label">Pengeluaran</label>
                <input type="number" name="pengeluaran" class="form-input" value="{{ old('pengeluaran', $finance->pengeluaran ?? 0) }}" min="0" step="1" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" style="display: flex; align-items: center; gap: 0.75rem;">
                Tampilkan di TV
                <label class="toggle-switch">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $finance->is_active ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </label>
        </div>

        <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
            <button type="submit" class="btn-primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ isset($finance) ? 'Perbarui' : 'Simpan' }}
            </button>
            <a href="{{ route('admin.finances.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
