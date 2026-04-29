<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Finance;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index()
    {
        $finances = Finance::orderBy('period_start', 'desc')->paginate(15);
        return view('admin.finances.index', compact('finances'));
    }

    public function create()
    {
        return view('admin.finances.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'period_label' => 'required|string|max:255',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'saldo_awal' => 'required|numeric|min:0',
            'pemasukan' => 'required|numeric|min:0',
            'pengeluaran' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        // Deactivate others if this is active
        if ($validated['is_active']) {
            Finance::where('is_active', true)->update(['is_active' => false]);
        }

        Finance::create($validated);

        return redirect()->route('admin.finances.index')
            ->with('success', 'Laporan keuangan berhasil ditambahkan.');
    }

    public function edit(Finance $finance)
    {
        return view('admin.finances.form', compact('finance'));
    }

    public function update(Request $request, Finance $finance)
    {
        $validated = $request->validate([
            'period_label' => 'required|string|max:255',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'saldo_awal' => 'required|numeric|min:0',
            'pemasukan' => 'required|numeric|min:0',
            'pengeluaran' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($validated['is_active']) {
            Finance::where('is_active', true)->where('id', '!=', $finance->id)->update(['is_active' => false]);
        }

        $finance->update($validated);

        return redirect()->route('admin.finances.index')
            ->with('success', 'Laporan keuangan berhasil diperbarui.');
    }

    public function destroy(Finance $finance)
    {
        $finance->delete();

        return redirect()->route('admin.finances.index')
            ->with('success', 'Laporan keuangan berhasil dihapus.');
    }
}
