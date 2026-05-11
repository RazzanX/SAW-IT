@extends('layouts.app')
@section('title', isset($lahan) ? 'Edit Lahan' : 'Tambah Lahan')
@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header"><h3>{{ isset($lahan) ? 'Edit Lahan' : 'Tambah Lahan Baru' }}</h3></div>
    <div class="card-body">
        <form action="{{ isset($lahan) ? route('lahan.update', $lahan) : route('lahan.store') }}" method="POST">
            @csrf
            @if(isset($lahan)) @method('PUT') @endif
            <div class="form-group">
                <label>Nama Lahan</label>
                <input type="text" name="nama_lahan" class="form-control" value="{{ old('nama_lahan', $lahan->nama_lahan ?? '') }}" required>
                @error('nama_lahan') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $lahan->lokasi ?? '') }}" required>
                    @error('lokasi') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Luas (Hektar)</label>
                    <input type="number" name="luas_hektar" class="form-control" step="0.01" value="{{ old('luas_hektar', $lahan->luas_hektar ?? '') }}">
                </div>
            </div>
            <div class="form-group">
                <label>Penanggung Jawab</label>
                <input type="text" name="penanggung_jawab" class="form-control" value="{{ old('penanggung_jawab', $lahan->penanggung_jawab ?? '') }}" required>
                @error('penanggung_jawab') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div style="display:flex;gap:12px">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="{{ route('lahan.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
