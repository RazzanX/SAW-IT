@extends('layouts.app')
@section('title', 'Input Barang Keluar')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <p style="color:var(--text-secondary);font-size:.9rem">Pengiriman ke pabrik</p>
    <a href="{{ route('pengiriman.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</a>
</div>
<div class="card">
    <div class="card-body" style="padding-bottom:0">
        <form class="filter-bar" method="GET">
            <div class="form-group"><label>Status</label>
                <select name="status" class="form-control"><option value="">Semua</option><option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option><option value="dikirim" {{ request('status')=='dikirim'?'selected':'' }}>Dikirim</option><option value="diterima" {{ request('status')=='diterima'?'selected':'' }}>Diterima</option></select>
            </div>
            <div class="form-group"><label>Dari</label><input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}"></div>
            <div class="form-group"><label>Sampai</label><input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}"></div>
            <div class="form-group"><label>&nbsp;</label><button class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button></div>
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>No</th><th>Tanggal</th><th>Gudang Asal</th><th>Pabrik Tujuan</th><th>Barang</th><th>Jumlah</th><th>Supir</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($pengiriman as $i => $p)
                <tr>
                    <td>{{ $pengiriman->firstItem() + $i }}</td>
                    <td>{{ $p->tanggal_kirim->format('d/m/Y') }}</td>
                    <td>{{ $p->gudangAsal->nama_gudang }}</td>
                    <td>{{ $p->pabrikTujuan->nama_pabrik }}</td>
                    <td>{{ $p->nama_barang }}</td>
                    <td><strong>{{ number_format($p->jumlah_kg,0,',','.') }} kg</strong></td>
                    <td>{{ $p->nama_supir }}</td>
                    <td><span class="badge badge-{{ $p->status_color }}">{{ $p->status_label }}</span></td>
                    <td style="white-space:nowrap">
                        @if($p->status !== 'diterima')
                        <form action="{{ route('pengiriman.status', $p) }}" method="POST" style="display:inline">@csrf @method('PATCH')
                            @if($p->status == 'pending')<input type="hidden" name="status" value="dikirim"><button class="btn btn-info btn-sm" title="Kirim"><i class="fas fa-paper-plane"></i></button>
                            @else<input type="hidden" name="status" value="diterima"><button class="btn btn-success btn-sm" title="Terima"><i class="fas fa-check"></i></button>@endif
                        </form>
                        @endif
                        <a href="{{ route('pengiriman.edit', $p) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('pengiriman.destroy', $p) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center;color:#999;padding:24px">Belum ada data</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $pengiriman->links() }}</div>
</div>
@endsection
