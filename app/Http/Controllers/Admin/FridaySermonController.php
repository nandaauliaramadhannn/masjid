<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FridaySermon;
use Illuminate\Http\Request;

class FridaySermonController extends Controller
{
    public function index()
    {
        $sermons = FridaySermon::orderBy('date', 'desc')->paginate(15);
        return view('admin.friday-sermons.index', compact('sermons'));
    }

    public function create()
    {
        return view('admin.friday-sermons.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date|unique:friday_sermons,date',
            'hijri_date' => 'nullable|string|max:255',
            'imam' => 'required|string|max:255',
            'khotib' => 'required|string|max:255',
            'muazin' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        FridaySermon::create($validated);

        return redirect()->route('admin.friday-sermons.index')
            ->with('success', 'Jadwal Khutbah Jum\'at berhasil ditambahkan.');
    }

    public function edit(FridaySermon $fridaySermon)
    {
        return view('admin.friday-sermons.form', ['sermon' => $fridaySermon]);
    }

    public function update(Request $request, FridaySermon $fridaySermon)
    {
        $validated = $request->validate([
            'date' => 'required|date|unique:friday_sermons,date,' . $fridaySermon->id,
            'hijri_date' => 'nullable|string|max:255',
            'imam' => 'required|string|max:255',
            'khotib' => 'required|string|max:255',
            'muazin' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $fridaySermon->update($validated);

        return redirect()->route('admin.friday-sermons.index')
            ->with('success', 'Jadwal Khutbah Jum\'at berhasil diperbarui.');
    }

    public function destroy(FridaySermon $fridaySermon)
    {
        $fridaySermon->delete();

        return redirect()->route('admin.friday-sermons.index')
            ->with('success', 'Jadwal Khutbah Jum\'at berhasil dihapus.');
    }
}
