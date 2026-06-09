@extends('layouts.app')
@section('title', isset($barangKeluar) ? 'Edit Input Barang Masuk' : 'Tambah Input Barang Masuk')
@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header"><h3>{{ isset($barangKeluar) ? 'Edit' : 'Tambah' }} Input Barang Masuk</h3></div>
    <div class="card-body">
        <form action="{{ isset($barangKeluar) ? route('barang-keluar.update', $barangKeluar) : route('barang-keluar.store') }}" method="POST">
            @csrf
            @if(isset($barangKeluar)) @method('PUT') @endif
            <div class="form-row">
                <div class="form-group">
                    <label>Gudang Asal</label>
                    <select name="gudang_asal_id" class="form-control" required><option value="">-- Pilih --</option>@foreach($gudangs as $g)<option value="{{ $g->id }}" {{ old('gudang_asal_id', $barangKeluar->gudang_asal_id ?? '') == $g->id ? 'selected' : '' }}>{{ $g->nama_gudang }}</option>@endforeach</select>
                    @error('gudang_asal_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Gudang Tujuan</label>
                    <select name="gudang_tujuan_id" class="form-control" required><option value="">-- Pilih --</option>@foreach($gudangs as $g)<option value="{{ $g->id }}" {{ old('gudang_tujuan_id', $barangKeluar->gudang_tujuan_id ?? '') == $g->id ? 'selected' : '' }}>{{ $g->nama_gudang }}</option>@endforeach</select>
                    @error('gudang_tujuan_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Nama Barang</label><input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang', $barangKeluar->nama_barang ?? 'Sawit') }}" required></div>
                <div class="form-group"><label>Jumlah (kg)</label><input type="text" name="jumlah_kg" class="form-control format-number" autocomplete="off" inputmode="decimal" step="0.01" min="0.01" value="{{ old('jumlah_kg', $barangKeluar->jumlah_kg ?? '') }}" required>@error('jumlah_kg') <div class="form-error">{{ $message }}</div> @enderror</div>
            </div>
            <div class="form-group"><label>Tanggal</label><input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', isset($barangKeluar) ? $barangKeluar->tanggal->format('Y-m-d') : date('Y-m-d')) }}" required></div>
            <div class="form-group"><label>Keterangan</label><textarea name="keterangan" class="form-control">{{ old('keterangan', $barangKeluar->keterangan ?? '') }}</textarea></div>
            <div style="display:flex;gap:12px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button><a href="{{ route('barang-keluar.index') }}" class="btn btn-outline">Batal</a></div>
        </form>
    </div>
</div>
@endsection
