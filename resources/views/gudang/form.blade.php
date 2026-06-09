@extends('layouts.app')
@section('title', isset($gudang) ? 'Edit Gudang' : 'Tambah Gudang')
@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header"><h3>{{ isset($gudang) ? 'Edit Gudang' : 'Tambah Gudang Baru' }}</h3></div>
    <div class="card-body">
        <form action="{{ isset($gudang) ? route('gudang.update', $gudang) : route('gudang.store') }}" method="POST">
            @csrf
            @if(isset($gudang)) @method('PUT') @endif
            <div class="form-group">
                <label>Nama Gudang</label>
                <input type="text" name="nama_gudang" class="form-control" value="{{ old('nama_gudang', $gudang->nama_gudang ?? '') }}" required>
                @error('nama_gudang') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tipe Gudang</label>
                    <select name="tipe" class="form-control" required id="tipeGudang">
                        <option value="">-- Pilih --</option>
                        @foreach(['transit'=>'Gudang Transit','bahan_mentah'=>'Gudang Bahan Mentah','bahan_jadi'=>'Gudang Bahan Jadi'] as $k=>$v)
                            <option value="{{ $k }}" {{ old('tipe', $gudang->tipe ?? '') == $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" id="subtipeGroup" style="display:none">
                    <label>Subtipe</label>
                    <select name="subtipe" class="form-control">
                        <option value="">-- Pilih --</option>
                        <option value="konsumsi" {{ old('subtipe', $gudang->subtipe ?? '') == 'konsumsi' ? 'selected' : '' }}>Konsumsi</option>
                        <option value="industri" {{ old('subtipe', $gudang->subtipe ?? '') == 'industri' ? 'selected' : '' }}>Industri</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Kapasitas Min (kg)</label>
                    <input type="text" name="kapasitas_min_kg" class="form-control format-number" autocomplete="off" inputmode="decimal" step="0.01" value="{{ old('kapasitas_min_kg', $gudang->kapasitas_min_kg ?? 10000) }}" required>
                </div>
                <div class="form-group">
                    <label>Kapasitas Max (kg)</label>
                    <input type="text" name="kapasitas_max_kg" class="form-control format-number" autocomplete="off" inputmode="decimal" step="0.01" value="{{ old('kapasitas_max_kg', $gudang->kapasitas_max_kg ?? 500000) }}" required>
                </div>
            </div>
            <div style="display:flex;gap:12px">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="{{ route('gudang.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
@section('scripts')
<script>
const tipe = document.getElementById('tipeGudang');
const sub = document.getElementById('subtipeGroup');
function toggleSub() { sub.style.display = tipe.value === 'bahan_jadi' ? 'block' : 'none'; }
tipe.addEventListener('change', toggleSub);
toggleSub();
</script>
@endsection
