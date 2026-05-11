@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ $totalUsers }}</div>
        <div class="stat-label">Total User</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-map"></i></div>
        <div class="stat-value">{{ $totalLahans }}</div>
        <div class="stat-label">Lahan Aktif</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-warehouse"></i></div>
        <div class="stat-value">{{ $totalGudangs }}</div>
        <div class="stat-label">Gudang Aktif</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-clock"></i></div>
        <div class="stat-value">{{ $pengirimanPending }}</div>
        <div class="stat-label">Pengiriman Pending</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px">
    <div class="stat-card">
        <div style="display:flex;align-items:center;gap:16px">
            <div class="stat-icon green" style="margin-bottom:0"><i class="fas fa-arrow-down"></i></div>
            <div>
                <div class="stat-value">{{ number_format($barangMasukHariIni, 0, ',', '.') }} kg</div>
                <div class="stat-label">Barang Masuk Hari Ini</div>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div style="display:flex;align-items:center;gap:16px">
            <div class="stat-icon blue" style="margin-bottom:0"><i class="fas fa-arrow-up"></i></div>
            <div>
                <div class="stat-value">{{ number_format($barangKeluarHariIni, 0, ',', '.') }} kg</div>
                <div class="stat-label">Barang Keluar Hari Ini</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>🏭 Status Gudang</h3></div>
    <div class="card-body">
        @foreach($gudangs as $g)
        <div style="margin-bottom:16px">
            <div style="display:flex;justify-content:space-between;font-size:.85rem;margin-bottom:6px">
                <span><strong>{{ $g->nama_gudang }}</strong> <span class="badge badge-{{ $g->tipe == 'transit' ? 'warning' : ($g->tipe == 'bahan_mentah' ? 'info' : 'success') }}">{{ $g->tipe_label }}</span></span>
                <span>{{ number_format($g->stok_saat_ini_kg,0,',','.') }} / {{ number_format($g->kapasitas_max_kg,0,',','.') }} kg ({{ $g->persentase_kapasitas }}%)</span>
            </div>
            <div class="capacity-bar">
                <div class="fill" style="width:{{ $g->persentase_kapasitas }}%;background:{{ $g->persentase_kapasitas > 80 ? '#e53e3e' : ($g->persentase_kapasitas > 50 ? '#ed8936' : '#38a169') }}"></div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>📋 Aktivitas Terbaru</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Tanggal</th><th>Barang</th><th>Lahan</th><th>Gudang</th><th>Jumlah</th><th>Petugas</th></tr></thead>
            <tbody>
            @forelse($aktivitasTerbaru as $a)
                <tr>
                    <td>{{ $a->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $a->nama_barang }}</td>
                    <td>{{ $a->lahan->nama_lahan }}</td>
                    <td>{{ $a->gudang->nama_gudang }}</td>
                    <td>{{ number_format($a->jumlah_kg,0,',','.') }} kg</td>
                    <td>{{ $a->user->name }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;color:#999">Belum ada aktivitas</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
