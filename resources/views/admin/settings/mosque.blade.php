@extends('admin.layouts.app')
@section('title', 'Pengaturan Masjid')
@section('subtitle', 'Konfigurasi informasi dan tampilan masjid')
@section('content')
<div class="card" style="max-width: 700px;">
    <form method="POST" action="{{ route('admin.settings.mosque') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="form-label">Nama Masjid</label>
            <input type="text" name="name" class="form-input" value="{{ old('name', $setting->name) }}" required>
        </div>
        <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="address" class="form-input">{{ old('address', $setting->address) }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Logo</label>
            <input type="file" name="logo" class="form-input" accept="image/*">
            @if($setting->logo)
                <img src="{{ asset('storage/' . $setting->logo) }}" style="width: 80px; margin-top: 0.5rem; border-radius: 0.375rem;">
            @endif
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Kota</label>
                <input type="text" name="city" class="form-input" value="{{ old('city', $setting->city) }}">
            </div>
            <div class="form-group">
                <label class="form-label">Provinsi</label>
                <input type="text" name="province" class="form-input" value="{{ old('province', $setting->province) }}">
            </div>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Latitude</label>
                <input type="number" step="any" name="latitude" class="form-input" value="{{ old('latitude', $setting->latitude) }}">
            </div>
            <div class="form-group">
                <label class="form-label">Longitude</label>
                <input type="number" step="any" name="longitude" class="form-input" value="{{ old('longitude', $setting->longitude) }}">
            </div>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Durasi Slide (detik)</label>
                <input type="number" name="slide_duration" class="form-input" value="{{ old('slide_duration', $setting->slide_duration) }}" min="5" max="120" required>
            </div>
            <div class="form-group">
                <label class="form-label">Interval Fetch (detik)</label>
                <input type="number" name="fetch_interval" class="form-input" value="{{ old('fetch_interval', $setting->fetch_interval) }}" min="10" max="300" required>
            </div>
        </div>
        <div style="margin-top: 1rem;">
            <button type="submit" class="btn-primary">Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection
