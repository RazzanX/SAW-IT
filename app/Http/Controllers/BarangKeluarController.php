<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\Gudang;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangKeluar::with(['gudangAsal', 'gudangTujuan', 'user'])->latest();

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $barangKeluars = $query->paginate(15)->withQueryString();
        $gudangs = Gudang::where('is_active', true)->get();

        return view('barang-keluar.index', compact('barangKeluars', 'gudangs'));
    }

    public function create()
    {
        $gudangs = Gudang::where('is_active', true)->get();
        return view('barang-keluar.form', compact('gudangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gudang_asal_id' => 'required|exists:gudangs,id',
            'gudang_tujuan_id' => 'required|exists:gudangs,id|different:gudang_asal_id',
            'nama_barang' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        BarangKeluar::create($validated);

        // Update stok gudang
        Gudang::find($validated['gudang_asal_id'])->decrement('stok_saat_ini_kg', $validated['jumlah_kg']);
        Gudang::find($validated['gudang_tujuan_id'])->increment('stok_saat_ini_kg', $validated['jumlah_kg']);

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Barang keluar berhasil dicatat.');
    }

    public function edit(BarangKeluar $barangKeluar)
    {
        $gudangs = Gudang::where('is_active', true)->get();
        return view('barang-keluar.form', compact('barangKeluar', 'gudangs'));
    }

    public function update(Request $request, BarangKeluar $barangKeluar)
    {
        $validated = $request->validate([
            'gudang_asal_id' => 'required|exists:gudangs,id',
            'gudang_tujuan_id' => 'required|exists:gudangs,id|different:gudang_asal_id',
            'nama_barang' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        // Revert old stock
        Gudang::find($barangKeluar->gudang_asal_id)->increment('stok_saat_ini_kg', $barangKeluar->jumlah_kg);
        Gudang::find($barangKeluar->gudang_tujuan_id)->decrement('stok_saat_ini_kg', $barangKeluar->jumlah_kg);

        $barangKeluar->update($validated);

        // Apply new stock
        Gudang::find($validated['gudang_asal_id'])->decrement('stok_saat_ini_kg', $validated['jumlah_kg']);
        Gudang::find($validated['gudang_tujuan_id'])->increment('stok_saat_ini_kg', $validated['jumlah_kg']);

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Barang keluar berhasil diperbarui.');
    }

    public function destroy(BarangKeluar $barangKeluar)
    {
        // Revert stock
        Gudang::find($barangKeluar->gudang_asal_id)->increment('stok_saat_ini_kg', $barangKeluar->jumlah_kg);
        Gudang::find($barangKeluar->gudang_tujuan_id)->decrement('stok_saat_ini_kg', $barangKeluar->jumlah_kg);

        $barangKeluar->delete();

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Data barang keluar berhasil dihapus.');
    }
}
