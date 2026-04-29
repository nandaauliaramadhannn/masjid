@extends('admin.layouts.app')

@section('title', isset($imam) ? 'Edit Imam' : 'Tambah Imam')

@section('content')
<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ isset($imam) ? route('admin.imams.update', $imam) : route('admin.imams.store') }}" enctype="multipart/form-data">
        @csrf
        @if(isset($imam)) @method('PUT') @endif

        <div class="form-group">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-input" value="{{ old('name', $imam->name ?? '') }}" required>
        </div>
        <div class="form-group">
            <label class="form-label">Gelar</label>
            <input type="text" name="title" class="form-input" value="{{ old('title', $imam->title ?? '') }}" placeholder="Ustad">
        </div>
        <div class="form-group">
            <label class="form-label">Foto</label>
            <input type="file" name="photo" class="form-input" accept="image/*">
            @if(isset($imam) && $imam->photo)
                <img src="{{ asset('storage/' . $imam->photo) }}" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; margin-top: 0.5rem;">
            @endif
        </div>
        <div class="form-group">
            <label class="form-label">Urutan</label>
            <input type="number" name="sort_order" class="form-input" value="{{ old('sort_order', $imam->sort_order ?? 0) }}" min="0">
        </div>
        <div class="form-group">
            <label class="form-label" style="display: flex; align-items: center; gap: 0.75rem;">Aktif
                <label class="toggle-switch"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $imam->is_active ?? true) ? 'checked' : '' }}><span class="toggle-slider"></span></label>
            </label>
        </div>
        <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
            <button type="submit" class="btn-primary">{{ isset($imam) ? 'Perbarui' : 'Simpan' }}</button>
            <a href="{{ route('admin.imams.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
