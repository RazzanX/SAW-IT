@extends('layouts.app')
@section('title', 'Produksi')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <p style="color:var(--text-secondary);font-size:.9rem">Data hasil produksi pabrik</p>
    <a href="{{ route('produksi.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</a>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>No</th><th>Tanggal</th><th>Pabrik</th><th>Produk</th><th>Jumlah (kg)</th><th>Box</th><th>Gudang Jadi</th><th>PJ</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($produksis as $i => $p)
                <tr>
                    <td>{{ $produksis->firstItem() + $i }}</td>
                    <td>{{ $p->tanggal_produksi->format('d/m/Y') }}</td>
                    <td>{{ $p->pabrik->nama_pabrik }}</td>
                    <td>{{ $p->nama_produk }}</td>
                    <td><strong>{{ number_format($p->jumlah_kg,0,',','.') }}</strong></td>
                    <td>{{ $p->jumlah_box }}</td>
                    <td>{{ $p->gudangJadi->nama_gudang }}</td>
                    <td>{{ $p->user->name }}</td>
                    <td>
                        <a href="{{ route('produksi.edit', $p) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('produksi.destroy', $p) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center;color:#999;padding:24px">Belum ada data</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $produksis->links() }}</div>
</div>
@endsection
