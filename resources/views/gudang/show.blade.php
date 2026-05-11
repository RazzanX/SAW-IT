@extends('layouts.app')
@section('title', 'Detail Gudang: ' . $gudang->nama_gudang)
@section('content')
<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3>{{ $gudang->nama_gudang }}</h3></div>
    <div class="card-body">
        <div class="stats-grid" style="margin-bottom:0">
            <div class="stat-card">
                <div class="stat-label">Tipe</div>
                <div class="stat-value" style="font-size:1.1rem">{{ $gudang->tipe_label }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Stok Saat Ini</div>
                <div class="stat-value" style="font-size:1.1rem">{{ number_format($gudang->stok_saat_ini_kg,0,',','.') }} kg</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Kapasitas Max</div>
                <div class="stat-value" style="font-size:1.1rem">{{ number_format($gudang->kapasitas_max_kg,0,',','.') }} kg</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Terisi</div>
                <div class="stat-value" style="font-size:1.1rem">{{ $gudang->persentase_kapasitas }}%</div>
            </div>
        </div>
    </div>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
    <div class="card">
        <div class="card-header"><h3>📦 Barang Masuk Terakhir</h3></div>
        <div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Barang</th><th>Jumlah</th></tr></thead><tbody>
        @forelse($gudang->barangMasuks as $bm)
            <tr><td>{{ $bm->tanggal->format('d/m/Y') }}</td><td>{{ $bm->nama_barang }}</td><td>{{ number_format($bm->jumlah_kg,0,',','.') }} kg</td></tr>
        @empty
            <tr><td colspan="3" style="text-align:center;color:#999">Tidak ada data</td></tr>
        @endforelse
        </tbody></table></div>
    </div>
    <div class="card">
        <div class="card-header"><h3>📤 Barang Keluar Terakhir</h3></div>
        <div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Barang</th><th>Jumlah</th></tr></thead><tbody>
        @forelse($gudang->barangKeluarAsal as $bk)
            <tr><td>{{ $bk->tanggal->format('d/m/Y') }}</td><td>{{ $bk->nama_barang }}</td><td>{{ number_format($bk->jumlah_kg,0,',','.') }} kg</td></tr>
        @empty
            <tr><td colspan="3" style="text-align:center;color:#999">Tidak ada data</td></tr>
        @endforelse
        </tbody></table></div>
    </div>
</div>
<div style="margin-top:16px"><a href="{{ route('gudang.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a></div>
@endsection
