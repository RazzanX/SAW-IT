@extends('layouts.app')
@section('title', 'Data Gudang')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <p style="color:var(--text-secondary);font-size:.9rem">Monitoring gudang & kapasitas</p>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('gudang.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Gudang</a>
    @endif
</div>
<div class="stats-grid">
    @foreach($gudangs as $g)
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:12px">
            <strong style="font-size:.95rem">{{ $g->nama_gudang }}</strong>
            <span class="badge badge-{{ $g->tipe == 'transit' ? 'warning' : ($g->tipe == 'bahan_mentah' ? 'info' : 'success') }}">{{ $g->tipe_label }}</span>
        </div>
        @if($g->subtipe)
            <div style="font-size:.78rem;color:var(--text-secondary);margin-bottom:8px">Subtipe: {{ ucfirst($g->subtipe) }}</div>
        @endif
        <div style="font-size:1.3rem;font-weight:700;margin-bottom:4px">{{ number_format($g->stok_saat_ini_kg,0,',','.') }} kg</div>
        <div style="font-size:.78rem;color:var(--text-secondary);margin-bottom:10px">Min: {{ number_format($g->kapasitas_min_kg,0,',','.') }} / Max: {{ number_format($g->kapasitas_max_kg,0,',','.') }} kg</div>
        <div class="capacity-bar">
            <div class="fill" style="width:{{ $g->persentase_kapasitas }}%;background:{{ $g->persentase_kapasitas > 80 ? '#e53e3e' : ($g->persentase_kapasitas > 50 ? '#ed8936' : '#38a169') }}"></div>
        </div>
        <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:.75rem;color:var(--text-secondary)">
            <span>{{ $g->persentase_kapasitas }}% terisi</span>
            <span><span class="badge badge-{{ $g->is_active ? 'success' : 'danger' }}">{{ $g->is_active ? 'Aktif' : 'Nonaktif' }}</span></span>
        </div>
        <div style="margin-top:12px;display:flex;gap:8px">
            <a href="{{ route('gudang.show', $g) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> Detail</a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('gudang.edit', $g) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
            @endif
        </div>
    </div>
    @endforeach
</div>
<div class="pagination-wrap">{{ $gudangs->links() }}</div>
@endsection
