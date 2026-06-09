@extends('layouts.app')
@section('title', 'Input Barang Masuk')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <p style="color:var(--text-secondary);font-size:.9rem">Distribusi barang antar gudang</p>
    <a href="{{ route('barang-keluar.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</a>
</div>
<div class="card">
    <div class="card-body" style="padding-bottom:0">
        <form class="filter-bar" method="GET">
            <div class="form-group"><label>Dari</label><input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}"></div>
            <div class="form-group"><label>Sampai</label><input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}"></div>
            <div class="form-group"><label>&nbsp;</label><button class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button></div>
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>No</th><th>Tanggal</th><th>Barang</th><th>Gudang Asal</th><th>Gudang Tujuan</th><th>Jumlah (kg)</th><th>PJ</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($barangKeluars as $i => $bk)
                <tr>
                    <td>{{ $barangKeluars->firstItem() + $i }}</td>
                    <td>{{ $bk->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $bk->nama_barang }}</td>
                    <td>{{ $bk->gudangAsal->nama_gudang }}</td>
                    <td>{{ $bk->gudangTujuan->nama_gudang }}</td>
                    <td><strong>{{ number_format($bk->jumlah_kg,0,',','.') }}</strong></td>
                    <td>{{ $bk->user->name }}</td>
                    <td>
                        <a href="{{ route('barang-keluar.edit', $bk) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('barang-keluar.destroy', $bk) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center;color:#999;padding:24px">Belum ada data</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $barangKeluars->links() }}</div>
</div>
@endsection
