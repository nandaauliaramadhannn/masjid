@extends('admin.layouts.app')

@section('title', isset($sermon) ? 'Edit Khutbah Jum\'at' : 'Tambah Khutbah Jum\'at')

@section('content')
<div class="card" style="max-width: 700px;">
    <form method="POST" action="{{ isset($sermon) ? route('admin.friday-sermons.update', $sermon) : route('admin.friday-sermons.store') }}">
        @csrf
        @if(isset($sermon)) @method('PUT') @endif

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Tanggal (Jumat)</label>
                <input type="date" name="date" class="form-input" value="{{ old('date', isset($sermon) ? $sermon->date->format('Y-m-d') : '') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Hijriyah</label>
                <input type="text" name="hijri_date" class="form-input" value="{{ old('hijri_date', $sermon->hijri_date ?? '') }}" placeholder="04 Dzulqa'dah 1446 H">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Imam</label>
            <input type="text" name="imam" class="form-input" value="{{ old('imam', $sermon->imam ?? '') }}" placeholder="Ustadz ..." required>
        </div>

        <div class="form-group">
            <label class="form-label">Khotib</label>
            <input type="text" name="khotib" class="form-input" value="{{ old('khotib', $sermon->khotib ?? '') }}" placeholder="Ustadz ..." required>
        </div>

        <div class="form-group">
            <label class="form-label">Muazin</label>
            <input type="text" name="muazin" class="form-input" value="{{ old('muazin', $sermon->muazin ?? '') }}" placeholder="Nama muazin" required>
        </div>

        <div class="form-group">
            <label class="form-label" style="display: flex; align-items: center; gap: 0.75rem;">
                Aktif
                <label class="toggle-switch">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $sermon->is_active ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </label>
        </div>

        <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
            <button type="submit" class="btn-primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ isset($sermon) ? 'Perbarui' : 'Simpan' }}
            </button>
            <a href="{{ route('admin.friday-sermons.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
