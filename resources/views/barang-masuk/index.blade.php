@extends('layouts.app')
@section('title', 'Input Barang Transit')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <p style="color:var(--text-secondary);font-size:.9rem">Data barang masuk dari lahan</p>
    <a href="{{ route('barang-masuk.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</a>
</div>
<div class="card">
    <div class="card-body" style="padding-bottom:0">
        <form class="filter-bar" method="GET">
            <div class="form-group"><label>Dari Tanggal</label><input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}"></div>
            <div class="form-group"><label>Sampai</label><input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}"></div>
            <div class="form-group"><label>Lahan</label>
                <select name="lahan_id" class="form-control"><option value="">Semua</option>@foreach($lahans as $l)<option value="{{ $l->id }}" {{ request('lahan_id') == $l->id ? 'selected' : '' }}>{{ $l->nama_lahan }}</option>@endforeach</select>
            </div>
            <div class="form-group"><label>&nbsp;</label><button class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button></div>
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>No</th><th>Tanggal</th><th>Barang</th><th>Asal Lahan</th><th>Gudang</th><th>Jumlah (kg)</th><th>PJ</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($barangMasuks as $i => $bm)
                <tr>
                    <td>{{ $barangMasuks->firstItem() + $i }}</td>
                    <td>{{ $bm->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $bm->nama_barang }}</td>
                    <td>{{ $bm->lahan->nama_lahan }}</td>
                    <td>{{ $bm->gudang->nama_gudang }}</td>
                    <td><strong>{{ number_format($bm->jumlah_kg,0,',','.') }}</strong></td>
                    <td>{{ $bm->user->name }}</td>
                    <td>
                        <a href="{{ route('barang-masuk.edit', $bm) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('barang-masuk.destroy', $bm) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center;color:#999;padding:24px">Belum ada data</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $barangMasuks->links() }}</div>
</div>
@endsection
