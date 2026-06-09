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

<div class="card" style="margin-top:24px">
    <div class="card-header"><h3>🏭 Status Pabrik - Bahan Mentah Diterima</h3></div>
    <div class="card-body">
        @forelse($pabriks as $p)
        <div style="margin-bottom:20px;padding-bottom:20px;border-bottom:1px solid #eee">
            <div style="font-size:.95rem;font-weight:700;margin-bottom:12px">{{ $p->nama_pabrik }}</div>
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;font-size:.85rem;margin-bottom:12px">
                <div style="background:#f0f4f8;padding:12px;border-radius:6px">
                    <div style="color:var(--text-secondary);margin-bottom:4px">Bahan Diterima</div>
                    <div style="font-weight:700;font-size:1.1rem">{{ number_format($p->totalPengirimanDiterima, 0, ',', '.') }} kg</div>
                </div>
                <div style="background:#fff3cd;padding:12px;border-radius:6px">
                    <div style="color:var(--text-secondary);margin-bottom:4px">Pengiriman Pending</div>
                    <div style="font-weight:700;font-size:1.1rem">{{ number_format($p->totalPengirimanPending, 0, ',', '.') }} kg</div>
                </div>
                <div style="background:#d4edda;padding:12px;border-radius:6px">
                    <div style="color:var(--text-secondary);margin-bottom:4px">Total Produksi</div>
                    <div style="font-weight:700;font-size:1.1rem">{{ number_format($p->totalProduksi, 0, ',', '.') }} kg</div>
                </div>
                <div style="background:#e8f5e9;padding:12px;border-radius:6px">
                    <div style="color:var(--text-secondary);margin-bottom:4px">Bahan Tersedia di Pabrik</div>
                    <div style="font-weight:700;font-size:1.1rem">{{ number_format($p->availableRaw ?? 0, 0, ',', '.') }} kg</div>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;font-size:.85rem">
                <div style="background:#f8f9fa;padding:12px;border-radius:6px">
                    <div style="color:var(--text-secondary);margin-bottom:4px">Gudang Bahan Mentah</div>
                    @if($p->gudangMentah)
                        <div style="font-weight:700;margin-bottom:6px">{{ $p->gudangMentah->nama_gudang }}</div>
                        <div style="margin-bottom:6px">{{ number_format($p->gudangMentah->stok_saat_ini_kg,0,',','.') }} / {{ number_format($p->gudangMentah->kapasitas_max_kg,0,',','.') }} kg ({{ $p->gudangMentah->persentase_kapasitas }}%)</div>
                        <div class="capacity-bar" style="height:6px">
                            <div class="fill" style="width:{{ $p->gudangMentah->persentase_kapasitas }}%;background:{{ $p->gudangMentah->persentase_kapasitas > 80 ? '#e53e3e' : ($p->gudangMentah->persentase_kapasitas > 50 ? '#ed8936' : '#38a169') }}"></div>
                        </div>
                    @else
                        <span style="color:#999">Tidak ada gudang mentah</span>
                    @endif
                </div>
                <div style="background:#f8f9fa;padding:12px;border-radius:6px">
                    <div style="color:var(--text-secondary);margin-bottom:4px">Gudang Bahan Jadi</div>
                    @if($p->gudangJadi)
                        <div style="font-weight:700;margin-bottom:6px">{{ $p->gudangJadi->nama_gudang }}</div>
                        <div style="margin-bottom:6px">{{ number_format($p->gudangJadi->stok_saat_ini_kg,0,',','.') }} / {{ number_format($p->gudangJadi->kapasitas_max_kg,0,',','.') }} kg ({{ $p->gudangJadi->persentase_kapasitas }}%)</div>
                        <div class="capacity-bar" style="height:6px">
                            <div class="fill" style="width:{{ $p->gudangJadi->persentase_kapasitas }}%;background:{{ $p->gudangJadi->persentase_kapasitas > 80 ? '#e53e3e' : ($p->gudangJadi->persentase_kapasitas > 50 ? '#ed8936' : '#38a169') }}"></div>
                        </div>
                    @else
                        <span style="color:#999">Tidak ada gudang jadi</span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div style="text-align:center;color:#999">Tidak ada pabrik yang aktif</div>
        @endforelse
    </div>
</div>

@endsection
