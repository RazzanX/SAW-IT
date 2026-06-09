<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use App\Models\Produksi;
use Illuminate\Http\Request;

class GudangController extends Controller
{
    public function index()
    {
        $gudangs = Gudang::latest()->paginate(15);
        $gudangs->getCollection()->each->recalculateStok();
        return view('gudang.index', compact('gudangs'));
    }

    public function create()
    {
        return view('gudang.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_gudang' => 'required|string|max:255',
            'tipe' => 'required|in:transit,bahan_mentah,bahan_jadi',
            'subtipe' => 'nullable|in:konsumsi,industri',
            'kapasitas_min_kg' => 'required|numeric|min:0',
            'kapasitas_max_kg' => 'required|numeric|min:0',
        ]);

        Gudang::create($validated);

        return redirect()->route('gudang.index')
            ->with('success', 'Gudang berhasil ditambahkan.');
    }

    public function show(Gudang $gudang)
    {
        $gudang->recalculateStok();
        $gudang->load(['barangMasuks' => function ($q) {
            $q->orderBy('tanggal', 'desc')->take(10);
        }, 'barangKeluarAsal' => function ($q) {
            $q->orderBy('tanggal', 'desc')->take(10);
        }, 'pengiriman' => function ($q) {
            $q->orderBy('tanggal_kirim', 'desc')->take(10);
        }, 'pabrikMentah', 'pabrikJadi']);

        $produksis = Produksi::where('gudang_jadi_id', $gudang->id)->orderBy('tanggal_produksi', 'desc')->take(10)->get();

        return view('gudang.show', compact('gudang', 'produksis'));
    }

    public function edit(Gudang $gudang)
    {
        return view('gudang.form', compact('gudang'));
    }

    public function update(Request $request, Gudang $gudang)
    {
        $validated = $request->validate([
            'nama_gudang' => 'required|string|max:255',
            'tipe' => 'required|in:transit,bahan_mentah,bahan_jadi',
            'subtipe' => 'nullable|in:konsumsi,industri',
            'kapasitas_min_kg' => 'required|numeric|min:0',
            'kapasitas_max_kg' => 'required|numeric|min:0',
        ]);

        $gudang->update($validated);

        return redirect()->route('gudang.index')
            ->with('success', 'Gudang berhasil diperbarui.');
    }

    public function destroy(Gudang $gudang)
    {
        $gudang->update(['is_active' => false]);

        return redirect()->route('gudang.index')
            ->with('success', 'Gudang berhasil dinonaktifkan.');
    }
}
