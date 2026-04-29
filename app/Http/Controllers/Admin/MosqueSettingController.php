<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MosqueSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MosqueSettingController extends Controller
{
    public function edit()
    {
        $setting = MosqueSetting::getSettings();
        return view('admin.settings.mosque', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'city' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'slide_duration' => 'required|integer|min:5|max:120',
            'fetch_interval' => 'required|integer|min:10|max:300',
        ]);

        $setting = MosqueSetting::getSettings();

        if ($request->hasFile('logo')) {
            if ($setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }
            $validated['logo'] = $request->file('logo')->store('mosque', 'public');
        }

        $setting->update($validated);

        return redirect()->route('admin.settings.mosque')
            ->with('success', 'Pengaturan masjid berhasil diperbarui.');
    }
}
