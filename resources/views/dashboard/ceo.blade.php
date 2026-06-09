@extends('layouts.app')
@section('title', 'Dashboard CEO')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
    <h1 style="font-size:1.25rem">Dashboard CEO</h1>
    <a href="{{ route('dashboard.export') }}" class="btn btn-success"><i class="fas fa-file-excel"></i> Export Bulanan ke Excel</a>
</div>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-arrow-down"></i></div>
        <div class="stat-value">{{ number_format($totalBarangMasuk, 0, ',', '.') }}</div>
        <div class="stat-label">Total Barang Masuk (kg)</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-arrow-up"></i></div>
        <div class="stat-value">{{ number_format($totalBarangKeluar, 0, ',', '.') }}</div>
        <div class="stat-label">Total Barang Keluar (kg)</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-truck"></i></div>
        <div class="stat-value">{{ $totalPengiriman }}</div>
        <div class="stat-label">Total Pengiriman</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-industry"></i></div>
        <div class="stat-value">{{ number_format($totalProduksi, 0, ',', '.') }}</div>
        <div class="stat-label">Total Produksi (kg)</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px">
    <div class="card">
        <div class="card-header"><h3>📊 Trend Barang Masuk (Bulanan)</h3></div>
        <div class="card-body"><canvas id="chartBulanan" height="200"></canvas></div>
    </div>
    <div class="card">
        <div class="card-header"><h3>🏭 Kapasitas Gudang</h3></div>
        <div class="card-body">
            @foreach($gudangs as $g)
            <div style="margin-bottom:16px">
                <div style="display:flex;justify-content:space-between;font-size:.85rem;margin-bottom:6px">
                    <span><strong>{{ $g->nama_gudang }}</strong> <span class="badge badge-{{ $g->tipe == 'transit' ? 'warning' : ($g->tipe == 'bahan_mentah' ? 'info' : 'success') }}">{{ $g->tipe_label }}</span></span>
                    <span>{{ number_format($g->stok_saat_ini_kg,0,',','.') }} / {{ number_format($g->kapasitas_max_kg,0,',','.') }} kg</span>
                </div>
                <div class="capacity-bar">
                    <div class="fill" style="width:{{ $g->persentase_kapasitas }}%;background:{{ $g->persentase_kapasitas > 80 ? '#e53e3e' : ($g->persentase_kapasitas > 50 ? '#ed8936' : '#38a169') }}"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
    <div class="card">
        <div class="card-header"><h3>📦 Barang Masuk Terbaru</h3></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Tanggal</th><th>Lahan</th><th>Jumlah</th><th>PJ</th></tr></thead>
                <tbody>
                @forelse($barangMasukTerbaru as $bm)
                    <tr><td>{{ $bm->tanggal->format('d/m/Y') }}</td><td>{{ $bm->lahan->nama_lahan }}</td><td>{{ number_format($bm->jumlah_kg,0,',','.') }} kg</td><td>{{ $bm->user->name }}</td></tr>
                @empty
                    <tr><td colspan="4" style="text-align:center;color:#999">Belum ada data</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>🚚 Pengiriman Terbaru</h3></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Tanggal</th><th>Tujuan</th><th>Jumlah</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($pengirimanTerbaru as $p)
                    <tr><td>{{ $p->tanggal_kirim->format('d/m/Y') }}</td><td>{{ $p->pabrikTujuan->nama_pabrik }}</td><td>{{ number_format($p->jumlah_kg,0,',','.') }} kg</td><td><span class="badge badge-{{ $p->status_color }}">{{ $p->status_label }}</span></td></tr>
                @empty
                    <tr><td colspan="4" style="text-align:center;color:#999">Belum ada data</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const bulanan = @json($barangMasukBulanan);
new Chart(document.getElementById('chartBulanan'), {
    type: 'bar',
    data: {
        labels: bulanan.map(b => b.bulan),
        datasets: [{
            label: 'Barang Masuk (kg)',
            data: bulanan.map(b => b.total_kg),
            backgroundColor: 'rgba(46,125,50,.7)',
            borderRadius: 6,
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
</script>
@endsection
