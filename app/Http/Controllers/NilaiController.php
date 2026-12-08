<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\Kriteria;
use App\Models\Nilai;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function index(): View
    {
        $kecamatans = Kecamatan::orderBy('nama')->get();
        $kriterias = Kriteria::orderBy('kode')->get();
        $nilais = Nilai::with('kecamatan', 'kriteria')->get();

        return view('nilai.index', compact('kecamatans', 'kriterias', 'nilais'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kecamatan_id' => 'required|exists:kecamatans,id',
            'kriteria_id' => 'required|exists:kriterias,id',
            'nilai' => 'required|numeric',
        ]);

        Nilai::updateOrCreate(
            ['kecamatan_id' => $validated['kecamatan_id'], 'kriteria_id' => $validated['kriteria_id']],
            ['nilai' => $validated['nilai']]
        );

        return back()->with('success', 'Nilai indikator berhasil disimpan.');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();

        return back()->with('success', 'Nilai indikator berhasil dihapus.');
    }
}
