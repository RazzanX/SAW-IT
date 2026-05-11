@extends('layouts.app')
@section('title', isset($barangMasuk) ? 'Edit Barang Masuk' : 'Tambah Barang Masuk')
@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header"><h3>{{ isset($barangMasuk) ? 'Edit' : 'Tambah' }} Barang Masuk</h3></div>
    <div class="card-body">
        <form action="{{ isset($barangMasuk) ? route('barang-masuk.update', $barangMasuk) : route('barang-masuk.store') }}" method="POST">
            @csrf
            @if(isset($barangMasuk)) @method('PUT') @endif
            <div class="form-row">
                <div class="form-group">
                    <label>Asal Lahan</label>
                    <select name="lahan_id" class="form-control" required><option value="">-- Pilih --</option>@foreach($lahans as $l)<option value="{{ $l->id }}" {{ old('lahan_id', $barangMasuk->lahan_id ?? '') == $l->id ? 'selected' : '' }}>{{ $l->nama_lahan }}</option>@endforeach</select>
                    @error('lahan_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Gudang Tujuan</label>
                    <select name="gudang_id" class="form-control" required><option value="">-- Pilih --</option>@foreach($gudangs as $g)<option value="{{ $g->id }}" {{ old('gudang_id', $barangMasuk->gudang_id ?? '') == $g->id ? 'selected' : '' }}>{{ $g->nama_gudang }} ({{ $g->tipe_label }})</option>@endforeach</select>
                    @error('gudang_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Nama Barang</label><input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang', $barangMasuk->nama_barang ?? 'Sawit') }}" required>@error('nama_barang') <div class="form-error">{{ $message }}</div> @enderror</div>
                <div class="form-group"><label>Jumlah (kg)</label><input type="number" name="jumlah_kg" class="form-control" step="0.01" min="0.01" value="{{ old('jumlah_kg', $barangMasuk->jumlah_kg ?? '') }}" required>@error('jumlah_kg') <div class="form-error">{{ $message }}</div> @enderror</div>
            </div>
            <div class="form-group"><label>Tanggal</label><input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', isset($barangMasuk) ? $barangMasuk->tanggal->format('Y-m-d') : date('Y-m-d')) }}" required></div>
            <div class="form-group"><label>Keterangan</label><textarea name="keterangan" class="form-control">{{ old('keterangan', $barangMasuk->keterangan ?? '') }}</textarea></div>
            <div style="display:flex;gap:12px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button><a href="{{ route('barang-masuk.index') }}" class="btn btn-outline">Batal</a></div>
        </form>
    </div>
</div>
@endsection
