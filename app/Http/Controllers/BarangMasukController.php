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
        $gudangTransit = Gudang::where('tipe', 'transit')->where('is_active', true)->first();
        return view('barang-masuk.form', compact('lahans', 'gudangTransit'));
    }

    public function store(Request $request)
    {
        $request->merge([ 'jumlah_kg' => $this->normalizeNumber($request->input('jumlah_kg')) ]);

        $validated = $request->validate([
            'lahan_id' => 'required|exists:lahans,id',
            'gudang_id' => 'required|exists:gudangs,id',
            'nama_barang' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $gudang = Gudang::find($validated['gudang_id']);
        if (! $gudang) {
            return back()->withErrors(['gudang_id' => 'Gudang tujuan tidak ditemukan.'])->withInput();
        }

        $gudang->recalculateStok();

        $availableCapacity = $gudang->available_capacity_kg;

        if ($validated['jumlah_kg'] > $availableCapacity) {
            return back()->withErrors(['jumlah_kg' => 'Jumlah melebihi kapasitas gudang. Sisa kapasitas: ' . number_format($availableCapacity, 0, ',', '.') . ' kg.'])->withInput();
        }

        $validated['user_id'] = auth()->id();

        BarangMasuk::create($validated);

        // Update stok gudang
        $gudang = Gudang::find($validated['gudang_id']);
        $gudang->recalculateStok();

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Barang masuk berhasil dicatat.');
    }

    public function edit(BarangMasuk $barangMasuk)
    {
        $lahans = Lahan::where('is_active', true)->get();
        $gudangTransit = Gudang::where('tipe', 'transit')->where('is_active', true)->first();
        return view('barang-masuk.form', compact('barangMasuk', 'lahans', 'gudangTransit'));
    }

    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $request->merge([ 'jumlah_kg' => $this->normalizeNumber($request->input('jumlah_kg')) ]);

        $validated = $request->validate([
            'lahan_id' => 'required|exists:lahans,id',
            'gudang_id' => 'required|exists:gudangs,id',
            'nama_barang' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $gudang = Gudang::find($validated['gudang_id']);
        if (! $gudang) {
            return back()->withErrors(['gudang_id' => 'Gudang tujuan tidak ditemukan.'])->withInput();
        }

        $gudang->recalculateStok();

        $availableCapacity = $gudang->available_capacity_kg;
        if ($gudang->id === $barangMasuk->gudang_id) {
            $availableCapacity += $barangMasuk->jumlah_kg;
        }

        if ($validated['jumlah_kg'] > $availableCapacity) {
            return back()->withErrors(['jumlah_kg' => 'Jumlah melebihi kapasitas gudang. Sisa kapasitas: ' . number_format($availableCapacity, 0, ',', '.') . ' kg.'])->withInput();
        }

        // Revert old stock
        $oldGudangId = $barangMasuk->gudang_id;

        $barangMasuk->update($validated);

        if ($oldGudangId != $validated['gudang_id']) {
            Gudang::find($oldGudangId)->recalculateStok();
        }
        Gudang::find($validated['gudang_id'])->recalculateStok();

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Barang masuk berhasil diperbarui.');
    }

  public function destroy(BarangMasuk $barangMasuk)
{
    $gudangId = $barangMasuk->gudang_id;

    $barangMasuk->delete();

    // Hitung ulang stok setelah penghapusan
    $gudang = Gudang::find($gudangId);
    if ($gudang) {
        $gudang->recalculateStok();
    }

    return redirect()->route('barang-masuk.index')
        ->with('success', 'Data barang masuk berhasil dihapus.');
}

    private function normalizeNumber($value)
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);
        $value = str_replace(['.', ','], ['', '.'], $value);
        return preg_replace('/[^0-9\.\-]/', '', $value);
    }
}
