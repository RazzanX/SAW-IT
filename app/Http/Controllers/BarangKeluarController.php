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
        $request->merge([ 'jumlah_kg' => $this->normalizeNumber($request->input('jumlah_kg')) ]);

        $validated = $request->validate([
            'gudang_asal_id' => 'required|exists:gudangs,id',
            'gudang_tujuan_id' => 'required|exists:gudangs,id|different:gudang_asal_id',
            'nama_barang' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $gudangAsal = Gudang::find($validated['gudang_asal_id']);
        $gudangAsal->recalculateStok();
        if (! $gudangAsal) {
            return back()->withErrors(['gudang_asal_id' => 'Gudang asal tidak ditemukan.'])->withInput();
        }

        if ($validated['jumlah_kg'] > $gudangAsal->stok_saat_ini_kg) {
            return back()->withErrors(['jumlah_kg' => 'Stok gudang asal tidak cukup. Stok tersedia: ' . number_format($gudangAsal->stok_saat_ini_kg, 0, ',', '.') . ' kg.'])->withInput();
        }

        $gudangTujuan = Gudang::find($validated['gudang_tujuan_id']);
        if (! $gudangTujuan) {
            return back()->withErrors(['gudang_tujuan_id' => 'Gudang tujuan tidak ditemukan.'])->withInput();
        }

        if ($validated['jumlah_kg'] > $gudangTujuan->available_capacity_kg) {
            return back()->withErrors(['jumlah_kg' => 'Jumlah melebihi kapasitas gudang tujuan. Sisa kapasitas: ' . number_format($gudangTujuan->available_capacity_kg, 0, ',', '.') . ' kg.'])->withInput();
        }

        $validated['user_id'] = auth()->id();

        BarangKeluar::create($validated);

        // Update stok gudang
        Gudang::find($validated['gudang_asal_id'])->recalculateStok();
        Gudang::find($validated['gudang_tujuan_id'])->recalculateStok();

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
        $request->merge([ 'jumlah_kg' => $this->normalizeNumber($request->input('jumlah_kg')) ]);

        $validated = $request->validate([
            'gudang_asal_id' => 'required|exists:gudangs,id',
            'gudang_tujuan_id' => 'required|exists:gudangs,id|different:gudang_asal_id',
            'nama_barang' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $gudangAsal = Gudang::find($validated['gudang_asal_id']);
        $gudangAsal->recalculateStok();
        if (! $gudangAsal) {
            return back()->withErrors(['gudang_asal_id' => 'Gudang asal tidak ditemukan.'])->withInput();
        }

        $availableStok = $gudangAsal->stok_saat_ini_kg;
        if ($gudangAsal->id === $barangKeluar->gudang_asal_id) {
            $availableStok += $barangKeluar->jumlah_kg;
        }

        if ($validated['jumlah_kg'] > $availableStok) {
            return back()->withErrors(['jumlah_kg' => 'Stok gudang asal tidak cukup. Stok tersedia: ' . number_format($availableStok, 0, ',', '.') . ' kg.'])->withInput();
        }

        $gudangTujuan = Gudang::find($validated['gudang_tujuan_id']);
        if (! $gudangTujuan) {
            return back()->withErrors(['gudang_tujuan_id' => 'Gudang tujuan tidak ditemukan.'])->withInput();
        }

        $availableCapacity = $gudangTujuan->available_capacity_kg;
        if ($gudangTujuan->id === $barangKeluar->gudang_tujuan_id) {
            $availableCapacity += $barangKeluar->jumlah_kg;
        }

        if ($validated['jumlah_kg'] > $availableCapacity) {
            return back()->withErrors(['jumlah_kg' => 'Jumlah melebihi kapasitas gudang tujuan. Sisa kapasitas: ' . number_format($availableCapacity, 0, ',', '.') . ' kg.'])->withInput();
        }

        // Revert old stock
        $affectedGudangIds = array_unique([
        $barangKeluar->gudang_asal_id,
        $barangKeluar->gudang_tujuan_id,
        $validated['gudang_asal_id'],
        $validated['gudang_tujuan_id'],
        ]);

        $barangKeluar->update($validated);

        foreach ($affectedGudangIds as $gudangId) {
            Gudang::find($gudangId)?->recalculateStok();
        }

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Barang keluar berhasil diperbarui.');
    }

    public function destroy(BarangKeluar $barangKeluar)
    {
        $gudangAsalId = $barangKeluar->gudang_asal_id;
        $gudangTujuanId = $barangKeluar->gudang_tujuan_id;

        $barangKeluar->delete();

        // Hitung ulang stok kedua gudang setelah penghapusan
        Gudang::find($gudangAsalId)?->recalculateStok();
        Gudang::find($gudangTujuanId)?->recalculateStok();

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Data barang keluar berhasil dihapus.');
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
