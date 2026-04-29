<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Imam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImamController extends Controller
{
    public function index()
    {
        $imams = Imam::orderBy('sort_order')->paginate(15);
        return view('admin.imams.index', compact('imams'));
    }

    public function create()
    {
        return view('admin.imams.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:100',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('imams', 'public');
        }

        Imam::create($validated);

        return redirect()->route('admin.imams.index')
            ->with('success', 'Data imam berhasil ditambahkan.');
    }

    public function edit(Imam $imam)
    {
        return view('admin.imams.form', compact('imam'));
    }

    public function update(Request $request, Imam $imam)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:100',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($imam->photo) {
                Storage::disk('public')->delete($imam->photo);
            }
            $validated['photo'] = $request->file('photo')->store('imams', 'public');
        }

        $imam->update($validated);

        return redirect()->route('admin.imams.index')
            ->with('success', 'Data imam berhasil diperbarui.');
    }

    public function destroy(Imam $imam)
    {
        if ($imam->photo) {
            Storage::disk('public')->delete($imam->photo);
        }

        $imam->delete();

        return redirect()->route('admin.imams.index')
            ->with('success', 'Data imam berhasil dihapus.');
    }
}
