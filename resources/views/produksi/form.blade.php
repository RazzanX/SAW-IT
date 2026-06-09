@extends('layouts.app')
@section('title', isset($produksi) ? 'Edit Produksi' : 'Tambah Produksi')
@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header"><h3>{{ isset($produksi) ? 'Edit' : 'Tambah' }} Produksi</h3></div>
    <div class="card-body">
        <form action="{{ isset($produksi) ? route('produksi.update', $produksi) : route('produksi.store') }}" method="POST">
            @csrf
            @if(isset($produksi)) @method('PUT') @endif
            <div class="form-row">
                <div class="form-group">
                    <label>Pabrik</label>
                    <select name="pabrik_id" class="form-control" required><option value="">-- Pilih --</option>@foreach($pabriks as $p)<option value="{{ $p->id }}" {{ old('pabrik_id', $produksi->pabrik_id ?? '') == $p->id ? 'selected' : '' }}>{{ $p->nama_pabrik }}</option>@endforeach</select>
                </div>
                <div class="form-group">
                    <label>Gudang Bahan Jadi</label>
                    <select name="gudang_jadi_id" class="form-control" required><option value="">-- Pilih --</option>@foreach($gudangs as $g)<option value="{{ $g->id }}" {{ old('gudang_jadi_id', $produksi->gudang_jadi_id ?? '') == $g->id ? 'selected' : '' }}>{{ $g->nama_gudang }} {{ $g->subtipe ? '('.ucfirst($g->subtipe).')' : '' }}</option>@endforeach</select>
                </div>
            </div>
            <div class="form-group"><label>Nama Produk</label><input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk', $produksi->nama_produk ?? '') }}" required placeholder="Contoh: CPO, PKO"></div>
            <div class="form-row">
                <div class="form-group"><label>Jumlah (kg)</label><input type="text" name="jumlah_kg" class="form-control format-number" autocomplete="off" inputmode="decimal" step="0.01" min="0.01" value="{{ old('jumlah_kg', $produksi->jumlah_kg ?? '') }}" required>@error('jumlah_kg') <div class="form-error">{{ $message }}</div> @enderror</div>
                <div class="form-group"><label>Jumlah Box</label><input type="text" name="jumlah_box" class="form-control format-number" autocomplete="off" inputmode="decimal" min="0" value="{{ old('jumlah_box', $produksi->jumlah_box ?? 0) }}" required></div>
            </div>
            <div class="form-group"><label>Tanggal Produksi</label><input type="date" name="tanggal_produksi" class="form-control" value="{{ old('tanggal_produksi', isset($produksi) ? $produksi->tanggal_produksi->format('Y-m-d') : date('Y-m-d')) }}" required></div>
            <div class="form-group"><label>Keterangan</label><textarea name="keterangan" class="form-control">{{ old('keterangan', $produksi->keterangan ?? '') }}</textarea></div>
            <div style="display:flex;gap:12px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button><a href="{{ route('produksi.index') }}" class="btn btn-outline">Batal</a></div>
        </form>
    </div>
</div>
@endsection
