<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use App\Models\Gudang;
use App\Models\Pabrik;
use Illuminate\Http\Request;

class PengirimanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengiriman::with(['gudangAsal', 'pabrikTujuan', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_kirim', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_kirim', '<=', $request->tanggal_sampai);
        }

        $pengiriman = $query->paginate(15)->withQueryString();

        return view('pengiriman.index', compact('pengiriman'));
    }

    public function create()
    {
        $gudangs = Gudang::where('tipe', 'bahan_mentah')->where('is_active', true)->get();
        $pabriks = Pabrik::where('is_active', true)->with(['gudangMentah'])->get();
        return view('pengiriman.form', compact('gudangs', 'pabriks'));
    }

    public function store(Request $request)
    {
        $request->merge([ 'jumlah_kg' => $this->normalizeNumber($request->input('jumlah_kg')) ]);

        $validated = $request->validate([
            'gudang_asal_id' => 'required|exists:gudangs,id',
            'pabrik_tujuan_id' => 'required|exists:pabriks,id',
            'nama_barang' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'tanggal_kirim' => 'required|date',
            'nama_supir' => 'required|string|max:255',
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

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        Pengiriman::create($validated);

        // Recalculate warehouse stock after pengiriman is recorded
        Gudang::find($validated['gudang_asal_id'])->recalculateStok();

        return redirect()->route('pengiriman.index')
            ->with('success', 'Pengiriman berhasil dicatat.');
    }

    public function edit(Pengiriman $pengiriman)
    {
        $gudangs = Gudang::where('tipe', 'bahan_mentah')->where('is_active', true)->get();
        $pabriks = Pabrik::where('is_active', true)->get();
        return view('pengiriman.form', compact('pengiriman', 'gudangs', 'pabriks'));
    }

    public function update(Request $request, Pengiriman $pengiriman)
    {
        $request->merge([ 'jumlah_kg' => $this->normalizeNumber($request->input('jumlah_kg')) ]);

        $validated = $request->validate([
            'gudang_asal_id' => 'required|exists:gudangs,id',
            'pabrik_tujuan_id' => 'required|exists:pabriks,id',
            'nama_barang' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'tanggal_kirim' => 'required|date',
            'nama_supir' => 'required|string|max:255',
            'status' => 'required|in:pending,dikirim,diterima',
            'keterangan' => 'nullable|string',
        ]);

        $gudangAsal = Gudang::find($validated['gudang_asal_id']);
        $gudangAsal->recalculateStok();
        if (! $gudangAsal) {
            return back()->withErrors(['gudang_asal_id' => 'Gudang asal tidak ditemukan.'])->withInput();
        }

        $availableStok = $gudangAsal->stok_saat_ini_kg;
        if ($gudangAsal->id === $pengiriman->gudang_asal_id) {
            $availableStok += $pengiriman->jumlah_kg;
        }

        if ($validated['jumlah_kg'] > $availableStok) {
            return back()->withErrors(['jumlah_kg' => 'Stok gudang asal tidak cukup. Stok tersedia: ' . number_format($availableStok, 0, ',', '.') . ' kg.'])->withInput();
        }

        // Revert old stock and then recalculate affected gudang stocks
        $affectedGudangIds = array_unique([
            $pengiriman->gudang_asal_id,
            $validated['gudang_asal_id'],
        ]);

        $pengiriman->update($validated);

        foreach ($affectedGudangIds as $gudangId) {
            Gudang::find($gudangId)?->recalculateStok();
        }

        return redirect()->route('pengiriman.index')
            ->with('success', 'Pengiriman berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Pengiriman $pengiriman)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,dikirim,diterima',
        ]);

        $pengiriman->update($validated);

        return redirect()->route('pengiriman.index')
            ->with('success', 'Status pengiriman berhasil diperbarui.');
    }

    public function destroy(Pengiriman $pengiriman)
    {
        $gudangAsal = Gudang::find($pengiriman->gudang_asal_id);

        $pengiriman->delete();

        $gudangAsal?->recalculateStok();

        return redirect()->route('pengiriman.index')
            ->with('success', 'Data pengiriman berhasil dihapus.');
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
