<?php

namespace App\Http\Controllers;

use App\Models\Lahan;
use Illuminate\Http\Request;

class LahanController extends Controller
{
    public function index()
    {
        $lahans = Lahan::latest()->paginate(15);
        return view('lahan.index', compact('lahans'));
    }

    public function create()
    {
        return view('lahan.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lahan' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'luas_hektar' => 'nullable|numeric|min:0',
            'penanggung_jawab' => 'required|string|max:255',
        ]);

        Lahan::create($validated);

        return redirect()->route('lahan.index')
            ->with('success', 'Lahan berhasil ditambahkan.');
    }

    public function edit(Lahan $lahan)
    {
        return view('lahan.form', compact('lahan'));
    }

    public function update(Request $request, Lahan $lahan)
    {
        $validated = $request->validate([
            'nama_lahan' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'luas_hektar' => 'nullable|numeric|min:0',
            'penanggung_jawab' => 'required|string|max:255',
        ]);

        $lahan->update($validated);

        return redirect()->route('lahan.index')
            ->with('success', 'Lahan berhasil diperbarui.');
    }

    public function destroy(Lahan $lahan)
    {
        $lahan->update(['is_active' => false]);

        return redirect()->route('lahan.index')
            ->with('success', 'Lahan berhasil dinonaktifkan.');
    }
}
