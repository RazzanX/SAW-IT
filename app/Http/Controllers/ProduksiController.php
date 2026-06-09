<?php

namespace App\Http\Controllers;

use App\Models\Produksi;
use App\Models\Gudang;
use App\Models\Pabrik;
use App\Models\Pengiriman;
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
        $request->merge([
            'jumlah_kg' => $this->normalizeNumber($request->input('jumlah_kg')),
            'jumlah_box' => $this->normalizeNumber($request->input('jumlah_box')),
        ]);

        $validated = $request->validate([
            'pabrik_id' => 'required|exists:pabriks,id',
            'gudang_jadi_id' => 'required|exists:gudangs,id',
            'nama_produk' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'jumlah_box' => 'required|integer|min:0',
            'tanggal_produksi' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $pabrik = Pabrik::find($validated['pabrik_id']);
        if (! $pabrik) {
            return back()->withErrors(['pabrik_id' => 'Pabrik tidak ditemukan.'])->withInput();
        }

        // Hitung stok bahan mentah yang tersedia di pabrik (pengiriman diterima - produksi)
        $totalReceived = Pengiriman::where('pabrik_tujuan_id', $pabrik->id)
            ->where('status', 'diterima')
            ->sum('jumlah_kg');
        $totalProduced = Produksi::where('pabrik_id', $pabrik->id)->sum('jumlah_kg');
        $availableRaw = max(0, $totalReceived - $totalProduced);

        if ($validated['jumlah_kg'] > $availableRaw) {
            return back()->withErrors(['jumlah_kg' => 'Stok pabrik tidak cukup. Stok tersedia: ' . number_format($availableRaw, 0, ',', '.') . ' kg.'])->withInput();
        }

        $gudangJadi = Gudang::find($validated['gudang_jadi_id']);
        if (! $gudangJadi) {
            return back()->withErrors(['gudang_jadi_id' => 'Gudang tujuan tidak ditemukan.'])->withInput();
        }

        if ($validated['jumlah_kg'] > $gudangJadi->available_capacity_kg) {
            return back()->withErrors(['jumlah_kg' => 'Jumlah melebihi kapasitas gudang jadi. Sisa kapasitas: ' . number_format($gudangJadi->available_capacity_kg, 0, ',', '.') . ' kg.'])->withInput();
        }

        $validated['user_id'] = auth()->id();

        Produksi::create($validated);

        $gudangJadi->recalculateStok();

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
        $request->merge([
            'jumlah_kg' => $this->normalizeNumber($request->input('jumlah_kg')),
            'jumlah_box' => $this->normalizeNumber($request->input('jumlah_box')),
        ]);

        $validated = $request->validate([
            'pabrik_id' => 'required|exists:pabriks,id',
            'gudang_jadi_id' => 'required|exists:gudangs,id',
            'nama_produk' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'jumlah_box' => 'required|integer|min:0',
            'tanggal_produksi' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $pabrik = Pabrik::find($validated['pabrik_id']);
        if (! $pabrik) {
            return back()->withErrors(['pabrik_id' => 'Pabrik tidak ditemukan.'])->withInput();
        }

        // Hitung stok pabrik saat ini (pengiriman diterima - produksi)
        $totalReceived = Pengiriman::where('pabrik_tujuan_id', $pabrik->id)
            ->where('status', 'diterima')
            ->sum('jumlah_kg');
        $totalProduced = Produksi::where('pabrik_id', $pabrik->id)->sum('jumlah_kg');
        $availableRaw = max(0, $totalReceived - $totalProduced);

        // jika mengupdate produksi yang sama, kembalikan jumlah produksi lama ke available
        if ($produksi->pabrik_id === $pabrik->id) {
            $availableRaw += $produksi->jumlah_kg;
        }

        if ($validated['jumlah_kg'] > $availableRaw) {
            return back()->withErrors(['jumlah_kg' => 'Stok pabrik tidak cukup. Stok tersedia: ' . number_format($availableRaw, 0, ',', '.') . ' kg.'])->withInput();
        }

        $gudangJadi = Gudang::find($validated['gudang_jadi_id']);
        if (! $gudangJadi) {
            return back()->withErrors(['gudang_jadi_id' => 'Gudang tujuan tidak ditemukan.'])->withInput();
        }

        $availableCapacity = $gudangJadi->available_capacity_kg;
        if ($gudangJadi->id === $produksi->gudang_jadi_id) {
            $availableCapacity += $produksi->jumlah_kg;
        }

        if ($validated['jumlah_kg'] > $availableCapacity) {
            return back()->withErrors(['jumlah_kg' => 'Jumlah melebihi kapasitas gudang jadi. Sisa kapasitas: ' . number_format($availableCapacity, 0, ',', '.') . ' kg.'])->withInput();
        }

        $affectedGudangIds = array_unique([
            $produksi->gudang_jadi_id,
            $validated['gudang_jadi_id'],
        ]);

        foreach ($affectedGudangIds as $gudangId) {
            Gudang::find($gudangId)?->recalculateStok();
        }

        return redirect()->route('produksi.index')
            ->with('success', 'Data produksi berhasil diperbarui.');
    }

    public function destroy(Produksi $produksi)
    {
        $gudangJadi = Gudang::find($produksi->gudang_jadi_id);

        $produksi->delete();

        $gudangJadi?->recalculateStok();

        return redirect()->route('produksi.index')
            ->with('success', 'Data produksi berhasil dihapus.');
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
