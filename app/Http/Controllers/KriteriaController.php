<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KriteriaController extends Controller
{
    public function index(): View
    {
        $kriterias = Kriteria::orderBy('kode')->get();

        return view('kriteria.index', compact('kriterias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:10|unique:kriterias,kode',
            'nama' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:0',
            'tipe' => 'required|in:benefit,cost',
        ]);

        Kriteria::create($validated);

        return back()->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:10|unique:kriterias,kode,'.$kriteria->id,
            'nama' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:0',
            'tipe' => 'required|in:benefit,cost',
        ]);

        $kriteria->update($validated);

        return back()->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();

        return back()->with('success', 'Kriteria berhasil dihapus.');
    }
}
