<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DkmMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DkmMemberController extends Controller
{
    public function index()
    {
        $members = DkmMember::orderBy('sort_order')->paginate(15);
        return view('admin.dkm-members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.dkm-members.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('dkm-members', 'public');
        }

        DkmMember::create($validated);

        return redirect()->route('admin.dkm-members.index')
            ->with('success', 'Anggota DKM berhasil ditambahkan.');
    }

    public function edit(DkmMember $dkmMember)
    {
        return view('admin.dkm-members.form', ['member' => $dkmMember]);
    }

    public function update(Request $request, DkmMember $dkmMember)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('photo')) {
            if ($dkmMember->photo) {
                Storage::disk('public')->delete($dkmMember->photo);
            }
            $validated['photo'] = $request->file('photo')->store('dkm-members', 'public');
        }

        $dkmMember->update($validated);

        return redirect()->route('admin.dkm-members.index')
            ->with('success', 'Anggota DKM berhasil diperbarui.');
    }

    public function destroy(DkmMember $dkmMember)
    {
        if ($dkmMember->photo) {
            Storage::disk('public')->delete($dkmMember->photo);
        }

        $dkmMember->delete();

        return redirect()->route('admin.dkm-members.index')
            ->with('success', 'Anggota DKM berhasil dihapus.');
    }
}
