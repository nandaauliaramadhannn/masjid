<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonationChannel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DonationController extends Controller
{
    public function index()
    {
        $channels = DonationChannel::orderBy('sort_order')->paginate(15);
        return view('admin.donations.index', compact('channels'));
    }

    public function create()
    {
        return view('admin.donations.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'nullable|string|max:100',
            'account_holder' => 'nullable|string|max:255',
            'type' => 'required|in:bank,ewallet,qris',
            'qr_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
            'description' => 'nullable|string',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('qr_image')) {
            $validated['qr_image'] = $request->file('qr_image')->store('donations', 'public');
        }
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('donations', 'public');
        }
        DonationChannel::create($validated);
        return redirect()->route('admin.donations.index')->with('success', 'Channel donasi berhasil ditambahkan.');
    }

    public function edit(DonationChannel $donation)
    {
        return view('admin.donations.form', ['channel' => $donation]);
    }

    public function update(Request $request, DonationChannel $donation)
    {
        $validated = $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'nullable|string|max:100',
            'account_holder' => 'nullable|string|max:255',
            'type' => 'required|in:bank,ewallet,qris',
            'qr_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
            'description' => 'nullable|string',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('qr_image')) {
            if ($donation->qr_image) Storage::disk('public')->delete($donation->qr_image);
            $validated['qr_image'] = $request->file('qr_image')->store('donations', 'public');
        }
        if ($request->hasFile('logo')) {
            if ($donation->logo) Storage::disk('public')->delete($donation->logo);
            $validated['logo'] = $request->file('logo')->store('donations', 'public');
        }
        $donation->update($validated);
        return redirect()->route('admin.donations.index')->with('success', 'Channel donasi berhasil diperbarui.');
    }

    public function destroy(DonationChannel $donation)
    {
        if ($donation->qr_image) Storage::disk('public')->delete($donation->qr_image);
        if ($donation->logo) Storage::disk('public')->delete($donation->logo);
        $donation->delete();
        return redirect()->route('admin.donations.index')->with('success', 'Channel donasi berhasil dihapus.');
    }
}
