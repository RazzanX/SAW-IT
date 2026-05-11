<?php

namespace App\Http\Controllers;

use App\Models\Produksi;
use App\Models\Gudang;
use App\Models\Pabrik;
use Illuminate\Http\Request;

class ProduksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Produksi::with(['pabrik', 'gudangJadi', 'user'])->latest();

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_produksi', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_produksi', '<=', $request->tanggal_sampai);
        }

        $produksis = $query->paginate(15)->withQueryString();

        return view('produksi.index', compact('produksis'));
    }

    public function create()
    {
        $pabriks = Pabrik::where('is_active', true)->get();
        $gudangs = Gudang::where('tipe', 'bahan_jadi')->where('is_active', true)->get();
        return view('produksi.form', compact('pabriks', 'gudangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pabrik_id' => 'required|exists:pabriks,id',
            'gudang_jadi_id' => 'required|exists:gudangs,id',
            'nama_produk' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'jumlah_box' => 'required|integer|min:0',
            'tanggal_produksi' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        Produksi::create($validated);

        // Update stok gudang jadi
        Gudang::find($validated['gudang_jadi_id'])->increment('stok_saat_ini_kg', $validated['jumlah_kg']);

        return redirect()->route('produksi.index')
            ->with('success', 'Data produksi berhasil dicatat.');
    }

    public function edit(Produksi $produksi)
    {
        $pabriks = Pabrik::where('is_active', true)->get();
        $gudangs = Gudang::where('tipe', 'bahan_jadi')->where('is_active', true)->get();
        return view('produksi.form', compact('produksi', 'pabriks', 'gudangs'));
    }

    public function update(Request $request, Produksi $produksi)
    {
        $validated = $request->validate([
            'pabrik_id' => 'required|exists:pabriks,id',
            'gudang_jadi_id' => 'required|exists:gudangs,id',
            'nama_produk' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'jumlah_box' => 'required|integer|min:0',
            'tanggal_produksi' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        // Revert old stock
        Gudang::find($produksi->gudang_jadi_id)->decrement('stok_saat_ini_kg', $produksi->jumlah_kg);

        $produksi->update($validated);

        // Apply new stock
        Gudang::find($validated['gudang_jadi_id'])->increment('stok_saat_ini_kg', $validated['jumlah_kg']);

        return redirect()->route('produksi.index')
            ->with('success', 'Data produksi berhasil diperbarui.');
    }

    public function destroy(Produksi $produksi)
    {
        Gudang::find($produksi->gudang_jadi_id)->decrement('stok_saat_ini_kg', $produksi->jumlah_kg);

        $produksi->delete();

        return redirect()->route('produksi.index')
            ->with('success', 'Data produksi berhasil dihapus.');
    }
}
