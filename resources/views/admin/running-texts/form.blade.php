@extends('admin.layouts.app')
@section('title', isset($text) && $text->exists ? 'Edit Running Text' : 'Tambah Running Text')
@section('content')
<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ isset($text) && $text->exists ? route('admin.running-texts.update', $text) : route('admin.running-texts.store') }}">
        @csrf
        @if(isset($text) && $text->exists) @method('PUT') @endif
        <div class="form-group">
            <label class="form-label">Teks</label>
            <textarea name="text" class="form-input" required>{{ old('text', $text->text ?? '') }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Urutan</label>
            <input type="number" name="sort_order" class="form-input" value="{{ old('sort_order', $text->sort_order ?? 0) }}" min="0">
        </div>
        <div class="form-group">
            <label class="form-label" style="display: flex; align-items: center; gap: 0.75rem;">Aktif
                <label class="toggle-switch"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $text->is_active ?? true) ? 'checked' : '' }}><span class="toggle-slider"></span></label>
            </label>
        </div>
        <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
            <button type="submit" class="btn-primary">{{ isset($text) && $text->exists ? 'Perbarui' : 'Simpan' }}</button>
            <a href="{{ route('admin.running-texts.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
