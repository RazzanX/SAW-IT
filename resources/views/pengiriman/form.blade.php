@extends('layouts.app')
@section('title', isset($pengiriman) ? 'Edit Input Barang Keluar' : 'Tambah Input Barang Keluar')
@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header"><h3>{{ isset($pengiriman) ? 'Edit' : 'Tambah' }} Input Barang Keluar</h3></div>
    <div class="card-body">
        <form action="{{ isset($pengiriman) ? route('pengiriman.update', $pengiriman) : route('pengiriman.store') }}" method="POST">
            @csrf
            @if(isset($pengiriman)) @method('PUT') @endif
            <div class="form-row">
                <div class="form-group">
                    <label>Gudang Asal</label>
                    <select name="gudang_asal_id" class="form-control" required><option value="">-- Pilih --</option>@foreach($gudangs as $g)<option value="{{ $g->id }}" {{ old('gudang_asal_id', $pengiriman->gudang_asal_id ?? '') == $g->id ? 'selected' : '' }}>{{ $g->nama_gudang }}</option>@endforeach</select>
                    @error('gudang_asal_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Pabrik Tujuan</label>
                    <select name="pabrik_tujuan_id" class="form-control" required><option value="">-- Pilih --</option>@foreach($pabriks as $p)<option value="{{ $p->id }}" {{ old('pabrik_tujuan_id', $pengiriman->pabrik_tujuan_id ?? '') == $p->id ? 'selected' : '' }}>{{ $p->nama_pabrik }}</option>@endforeach</select>
                    @error('pabrik_tujuan_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Nama Barang</label><input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang', $pengiriman->nama_barang ?? 'Sawit') }}" required></div>
                <div class="form-group"><label>Jumlah (kg)</label><input type="text" name="jumlah_kg" class="form-control format-number" autocomplete="off" inputmode="decimal" step="0.01" min="0.01" value="{{ old('jumlah_kg', $pengiriman->jumlah_kg ?? '50000') }}" required>@error('jumlah_kg') <div class="form-error">{{ $message }}</div> @enderror</div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Tanggal Kirim</label><input type="date" name="tanggal_kirim" class="form-control" value="{{ old('tanggal_kirim', isset($pengiriman) ? $pengiriman->tanggal_kirim->format('Y-m-d') : date('Y-m-d')) }}" required></div>
                <div class="form-group"><label>Nama Supir</label><input type="text" name="nama_supir" class="form-control" value="{{ old('nama_supir', $pengiriman->nama_supir ?? '') }}" required>@error('nama_supir') <div class="form-error">{{ $message }}</div> @enderror</div>
            </div>
            @if(isset($pengiriman))
            <div class="form-group"><label>Status</label>
                <select name="status" class="form-control"><option value="pending" {{ $pengiriman->status=='pending'?'selected':'' }}>Pending</option><option value="dikirim" {{ $pengiriman->status=='dikirim'?'selected':'' }}>Dikirim</option><option value="diterima" {{ $pengiriman->status=='diterima'?'selected':'' }}>Diterima</option></select>
            </div>
            @endif
            <div class="form-group"><label>Keterangan</label><textarea name="keterangan" class="form-control">{{ old('keterangan', $pengiriman->keterangan ?? '') }}</textarea></div>
            <div style="display:flex;gap:12px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button><a href="{{ route('pengiriman.index') }}" class="btn btn-outline">Batal</a></div>
        </form>
    </div>
</div>
@endsection
