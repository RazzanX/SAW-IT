@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<div class="card">
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><label>Periode</label>
                <select name="periode" class="form-control"><option value="bulanan" {{ $periode=='bulanan'?'selected':'' }}>Bulanan</option><option value="tahunan" {{ $periode=='tahunan'?'selected':'' }}>Tahunan</option></select>
            </div>
            <div class="form-group"><label>Bulan</label>
                <select name="bulan" class="form-control">@for($m=1;$m<=12;$m++)<option value="{{ $m }}" {{ $bulan==$m?'selected':'' }}>{{ DateTime::createFromFormat('!m',$m)->format('F') }}</option>@endfor</select>
            </div>
            <div class="form-group"><label>Tahun</label><input type="number" name="tahun" class="form-control" value="{{ $tahun }}" min="2020" max="2030"></div>
            <div class="form-group"><label>&nbsp;</label><button class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Tampilkan</button></div>
        </form>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon green"><i class="fas fa-arrow-down"></i></div><div class="stat-value">{{ number_format($totalMasuk,0,',','.') }}</div><div class="stat-label">Barang Masuk (kg)</div></div>
    <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-arrow-up"></i></div><div class="stat-value">{{ number_format($totalKeluar,0,',','.') }}</div><div class="stat-label">Barang Keluar (kg)</div></div>
    <div class="stat-card"><div class="stat-icon orange"><i class="fas fa-truck"></i></div><div class="stat-value">{{ $jumlahPengiriman }}</div><div class="stat-label">Jumlah Pengiriman</div></div>
    <div class="stat-card"><div class="stat-icon red"><i class="fas fa-industry"></i></div><div class="stat-value">{{ number_format($totalProduksi,0,',','.') }}</div><div class="stat-label">Produksi (kg)</div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px">
    <div class="card">
        <div class="card-header"><h3>📊 Trend Aktivitas (kg)</h3></div>
            <div class="card-body"><canvas id="chartLaporan" height="220"></canvas></div>
    </div>
    <div class="card">
        <div class="card-header"><h3>🌴 Per Lahan</h3></div>
        <div class="table-wrap"><table><thead><tr><th>Lahan</th><th>Total (kg)</th><th>Transaksi</th></tr></thead><tbody>
        @forelse($perLahan as $pl)
            <tr><td>{{ $pl->lahan->nama_lahan ?? '-' }}</td><td><strong>{{ number_format($pl->total_kg,0,',','.') }}</strong></td><td>{{ $pl->jumlah_transaksi }}</td></tr>
        @empty
            <tr><td colspan="3" style="text-align:center;color:#999">Tidak ada data</td></tr>
        @endforelse
        </tbody></table></div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>🏭 Status Gudang Saat Ini</h3></div>
    <div class="table-wrap"><table><thead><tr><th>Gudang</th><th>Tipe</th><th>Stok (kg)</th><th>Kapasitas Max</th><th>Terisi</th></tr></thead><tbody>
    @foreach($gudangs as $g)
        <tr><td><strong>{{ $g->nama_gudang }}</strong></td><td><span class="badge badge-{{ $g->tipe=='transit'?'warning':($g->tipe=='bahan_mentah'?'info':'success') }}">{{ $g->tipe_label }}</span></td><td>{{ number_format($g->stok_saat_ini_kg,0,',','.') }}</td><td>{{ number_format($g->kapasitas_max_kg,0,',','.') }}</td><td>
            <div class="capacity-bar" style="width:120px;display:inline-block;vertical-align:middle"><div class="fill" style="width:{{ $g->persentase_kapasitas }}%;background:{{ $g->persentase_kapasitas > 80 ? '#e53e3e' : '#38a169' }}"></div></div> {{ $g->persentase_kapasitas }}%
        </td></tr>
    @endforeach
    </tbody></table></div>
</div>
@endsection
@section('scripts')
<script>
const cd = @json($chartData);
new Chart(document.getElementById('chartLaporan'), {
    type: 'line',
    data: {
        labels: cd.map(c=>c.tanggal_chart),
        datasets: [
            { label: 'Masuk (kg)', data: cd.map(c=>c.masuk), borderColor: '#2E7D32', backgroundColor: 'rgba(46,125,50,.08)', fill: true, tension: .3 },
            { label: 'Keluar (kg)', data: cd.map(c=>c.keluar), borderColor: '#1E40AF', backgroundColor: 'rgba(59,130,246,.06)', fill: true, tension: .3 },
            { label: 'Pengiriman (kg)', data: cd.map(c=>c.kirim), borderColor: '#C05621', backgroundColor: 'rgba(240,173,78,.06)', fill: true, tension: .3 },
            { label: 'Produksi (kg)', data: cd.map(c=>c.produksi), borderColor: '#B91C1C', backgroundColor: 'rgba(185,28,28,.06)', fill: true, tension: .3 }
        ]
    },
    options: { responsive: true, plugins: { legend: { display: true } }, scales: { y: { beginAtZero: true } } }
});
</script>
@endsection
