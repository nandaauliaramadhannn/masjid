@extends('admin.layouts.app')
@section('title', isset($slide) ? 'Edit Slide' : 'Tambah Slide')
@section('content')
<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ isset($slide) ? route('admin.slides.update', $slide) : route('admin.slides.store') }}">
        @csrf
        @if(isset($slide)) @method('PUT') @endif
        <div class="form-group">
            <label class="form-label">Tipe Konten</label>
            <select name="type" class="form-input" required>
                <option value="profil" {{ old('type', $slide->type ?? '') == 'profil' ? 'selected' : '' }}>Profil Masjid</option>
                <option value="announcement" {{ old('type', $slide->type ?? '') == 'announcement' ? 'selected' : '' }}>Pengumuman</option>
                <option value="imam" {{ old('type', $slide->type ?? '') == 'imam' ? 'selected' : '' }}>Dewan Imam</option>
                <option value="khutbah" {{ old('type', $slide->type ?? '') == 'khutbah' ? 'selected' : '' }}>Khutbah Jum'at</option>
                <option value="keuangan" {{ old('type', $slide->type ?? '') == 'keuangan' ? 'selected' : '' }}>Laporan Keuangan</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Judul (opsional)</label>
            <input type="text" name="title" class="form-input" value="{{ old('title', $slide->title ?? '') }}">
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Urutan</label>
                <input type="number" name="sort_order" class="form-input" value="{{ old('sort_order', $slide->sort_order ?? 0) }}" min="0">
            </div>
            <div class="form-group">
                <label class="form-label">Durasi (detik)</label>
                <input type="number" name="duration" class="form-input" value="{{ old('duration', $slide->duration ?? 10) }}" min="5" max="120" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" style="display: flex; align-items: center; gap: 0.75rem;">Aktif
                <label class="toggle-switch"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $slide->is_active ?? true) ? 'checked' : '' }}><span class="toggle-slider"></span></label>
            </label>
        </div>
        <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
            <button type="submit" class="btn-primary">{{ isset($slide) ? 'Perbarui' : 'Simpan' }}</button>
            <a href="{{ route('admin.slides.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
