<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Gudang;
use App\Models\Lahan;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangMasuk::with(['lahan', 'gudang', 'user'])->latest();

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }
        if ($request->filled('lahan_id')) {
            $query->where('lahan_id', $request->lahan_id);
        }

        $barangMasuks = $query->paginate(15)->withQueryString();
        $lahans = Lahan::where('is_active', true)->get();

        return view('barang-masuk.index', compact('barangMasuks', 'lahans'));
    }

    public function create()
    {
        $lahans = Lahan::where('is_active', true)->get();
        $gudangs = Gudang::where('is_active', true)->get();
        return view('barang-masuk.form', compact('lahans', 'gudangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lahan_id' => 'required|exists:lahans,id',
            'gudang_id' => 'required|exists:gudangs,id',
            'nama_barang' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        BarangMasuk::create($validated);

        // Update stok gudang
        $gudang = Gudang::find($validated['gudang_id']);
        $gudang->increment('stok_saat_ini_kg', $validated['jumlah_kg']);

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Barang masuk berhasil dicatat.');
    }

    public function edit(BarangMasuk $barangMasuk)
    {
        $lahans = Lahan::where('is_active', true)->get();
        $gudangs = Gudang::where('is_active', true)->get();
        return view('barang-masuk.form', compact('barangMasuk', 'lahans', 'gudangs'));
    }

    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $validated = $request->validate([
            'lahan_id' => 'required|exists:lahans,id',
            'gudang_id' => 'required|exists:gudangs,id',
            'nama_barang' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        // Revert old stock
        $oldGudang = Gudang::find($barangMasuk->gudang_id);
        $oldGudang->decrement('stok_saat_ini_kg', $barangMasuk->jumlah_kg);

        $barangMasuk->update($validated);

        // Apply new stock
        $newGudang = Gudang::find($validated['gudang_id']);
        $newGudang->increment('stok_saat_ini_kg', $validated['jumlah_kg']);

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Barang masuk berhasil diperbarui.');
    }

    public function destroy(BarangMasuk $barangMasuk)
    {
        // Revert stock
        $gudang = Gudang::find($barangMasuk->gudang_id);
        $gudang->decrement('stok_saat_ini_kg', $barangMasuk->jumlah_kg);

        $barangMasuk->delete();

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Data barang masuk berhasil dihapus.');
    }
}
