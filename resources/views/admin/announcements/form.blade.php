@extends('admin.layouts.app')
@section('title', isset($announcement) ? 'Edit Pengumuman' : 'Tambah Pengumuman')
@section('content')
<div class="card" style="max-width: 700px;">
    <form method="POST" action="{{ isset($announcement) ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" enctype="multipart/form-data">
        @csrf
        @if(isset($announcement)) @method('PUT') @endif
        <div class="form-group">
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-input" value="{{ old('title', $announcement->title ?? '') }}" required>
        </div>
        <div class="form-group">
            <label class="form-label">Konten</label>
            <textarea name="content" class="form-input">{{ old('content', $announcement->content ?? '') }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Gambar</label>
            <input type="file" name="image" class="form-input" accept="image/*">
            @if(isset($announcement) && $announcement->image)
                <img src="{{ asset('storage/' . $announcement->image) }}" style="width: 120px; margin-top: 0.5rem; border-radius: 0.375rem;">
            @endif
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Tipe</label>
                <select name="type" class="form-input">
                    <option value="general" {{ old('type', $announcement->type ?? '') == 'general' ? 'selected' : '' }}>General</option>
                    <option value="event" {{ old('type', $announcement->type ?? '') == 'event' ? 'selected' : '' }}>Event</option>
                    <option value="info" {{ old('type', $announcement->type ?? '') == 'info' ? 'selected' : '' }}>Info</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Urutan</label>
                <input type="number" name="sort_order" class="form-input" value="{{ old('sort_order', $announcement->sort_order ?? 0) }}" min="0">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" style="display: flex; align-items: center; gap: 0.75rem;">Aktif
                <label class="toggle-switch"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $announcement->is_active ?? true) ? 'checked' : '' }}><span class="toggle-slider"></span></label>
            </label>
        </div>
        <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
            <button type="submit" class="btn-primary">{{ isset($announcement) ? 'Perbarui' : 'Simpan' }}</button>
            <a href="{{ route('admin.announcements.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
