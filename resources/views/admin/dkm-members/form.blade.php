@extends('admin.layouts.app')
@section('title', isset($member) ? 'Edit Anggota DKM' : 'Tambah Anggota DKM')
@section('subtitle', isset($member) ? 'Edit data anggota DKM' : 'Input data anggota DKM baru')
@section('content')
<div class="card" style="max-width:600px">
    <form method="POST" action="{{ isset($member) ? route('admin.dkm-members.update', $member) : route('admin.dkm-members.store') }}" enctype="multipart/form-data">
        @csrf
        @if(isset($member)) @method('PUT') @endif
        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-input" value="{{ old('name', $member->name ?? '') }}" placeholder="Nama anggota DKM" required>
        </div>
        <div class="form-group">
            <label class="form-label">Jabatan</label>
            <input type="text" name="position" class="form-input" value="{{ old('position', $member->position ?? '') }}" placeholder="Ketua DKM, Sekretaris, Bendahara, dll." required>
        </div>
        <div class="form-group">
            <label class="form-label">Foto</label>
            <input type="file" name="photo" class="form-input" accept="image/*">
            @if(isset($member) && $member->photo)
                <img src="{{ asset('storage/'.$member->photo) }}" style="width:60px;height:60px;border-radius:50%;object-fit:cover;margin-top:0.5rem;border:2px solid #e2e8f0">
            @endif
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
            <div class="form-group">
                <label class="form-label">Urutan</label>
                <input type="number" name="sort_order" class="form-input" value="{{ old('sort_order', $member->sort_order ?? 0) }}" min="0">
            </div>
            <div class="form-group">
                <label class="form-label" style="display:flex;align-items:center;gap:0.75rem">Aktif
                    <label class="toggle-switch"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $member->is_active ?? true) ? 'checked' : '' }}><span class="toggle-slider"></span></label>
                </label>
            </div>
        </div>
        <div style="display:flex;gap:0.75rem;margin-top:1rem">
            <button type="submit" class="btn-primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ isset($member) ? 'Perbarui' : 'Simpan' }}
            </button>
            <a href="{{ route('admin.dkm-members.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
