@extends('admin.layouts.app')
@section('title', isset($channel) ? 'Edit Channel Donasi' : 'Tambah Channel Donasi')
@section('content')
<div class="card" style="max-width:600px">
    <form method="POST" action="{{ isset($channel) ? route('admin.donations.update', $channel) : route('admin.donations.store') }}" enctype="multipart/form-data">
        @csrf
        @if(isset($channel)) @method('PUT') @endif
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
            <div class="form-group">
                <label class="form-label">Nama Bank / Channel</label>
                <input type="text" name="bank_name" class="form-input" value="{{ old('bank_name', $channel->bank_name ?? '') }}" placeholder="BSI, BRI, Mandiri, QRIS, dll" required>
            </div>
            <div class="form-group">
                <label class="form-label">Tipe</label>
                <select name="type" class="form-input" required>
                    <option value="bank" {{ old('type', $channel->type ?? '') == 'bank' ? 'selected' : '' }}>Bank</option>
                    <option value="ewallet" {{ old('type', $channel->type ?? '') == 'ewallet' ? 'selected' : '' }}>E-Wallet</option>
                    <option value="qris" {{ old('type', $channel->type ?? '') == 'qris' ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
            <div class="form-group">
                <label class="form-label">No. Rekening / No. HP</label>
                <input type="text" name="account_number" class="form-input" value="{{ old('account_number', $channel->account_number ?? '') }}" placeholder="1234567890">
            </div>
            <div class="form-group">
                <label class="form-label">Atas Nama</label>
                <input type="text" name="account_holder" class="form-input" value="{{ old('account_holder', $channel->account_holder ?? '') }}" placeholder="DKM Masjid ...">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Deskripsi (opsional)</label>
            <textarea name="description" class="form-input" rows="2">{{ old('description', $channel->description ?? '') }}</textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
            <div class="form-group">
                <label class="form-label">Logo Bank</label>
                <input type="file" name="logo" class="form-input" accept="image/*">
                @if(isset($channel) && $channel->logo)<img src="{{ asset('storage/'.$channel->logo) }}" style="height:30px;margin-top:0.5rem">@endif
            </div>
            <div class="form-group">
                <label class="form-label">QR Code / QRIS</label>
                <input type="file" name="qr_image" class="form-input" accept="image/*">
                @if(isset($channel) && $channel->qr_image)<img src="{{ asset('storage/'.$channel->qr_image) }}" style="height:50px;margin-top:0.5rem;border-radius:4px">@endif
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
            <div class="form-group">
                <label class="form-label">Urutan</label>
                <input type="number" name="sort_order" class="form-input" value="{{ old('sort_order', $channel->sort_order ?? 0) }}" min="0">
            </div>
            <div class="form-group">
                <label class="form-label" style="display:flex;align-items:center;gap:0.75rem">Aktif
                    <label class="toggle-switch"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $channel->is_active ?? true) ? 'checked' : '' }}><span class="toggle-slider"></span></label>
                </label>
            </div>
        </div>
        <div style="display:flex;gap:0.75rem;margin-top:1rem">
            <button type="submit" class="btn-primary">{{ isset($channel) ? 'Perbarui' : 'Simpan' }}</button>
            <a href="{{ route('admin.donations.index') }}" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
