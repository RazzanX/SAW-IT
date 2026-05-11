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
        $validated = $request->validate([
            'gudang_asal_id' => 'required|exists:gudangs,id',
            'pabrik_tujuan_id' => 'required|exists:pabriks,id',
            'nama_barang' => 'required|string|max:255',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'tanggal_kirim' => 'required|date',
            'nama_supir' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        Pengiriman::create($validated);

        // Kurangi stok gudang asal
        Gudang::find($validated['gudang_asal_id'])->decrement('stok_saat_ini_kg', $validated['jumlah_kg']);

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

        // Revert old stock
        Gudang::find($pengiriman->gudang_asal_id)->increment('stok_saat_ini_kg', $pengiriman->jumlah_kg);

        $pengiriman->update($validated);

        // Apply new stock
        Gudang::find($validated['gudang_asal_id'])->decrement('stok_saat_ini_kg', $validated['jumlah_kg']);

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
        Gudang::find($pengiriman->gudang_asal_id)->increment('stok_saat_ini_kg', $pengiriman->jumlah_kg);

        $pengiriman->delete();

        return redirect()->route('pengiriman.index')
            ->with('success', 'Data pengiriman berhasil dihapus.');
    }
}
