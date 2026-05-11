@extends('layouts.app')
@section('title', 'Data Lahan')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <p style="color:var(--text-secondary);font-size:.9rem">Kelola data lahan sawit</p>
    <a href="{{ route('lahan.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Lahan</a>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>No</th><th>Nama Lahan</th><th>Lokasi</th><th>Luas (ha)</th><th>Penanggung Jawab</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($lahans as $i => $l)
                <tr>
                    <td>{{ $lahans->firstItem() + $i }}</td>
                    <td><strong>{{ $l->nama_lahan }}</strong></td>
                    <td>{{ $l->lokasi }}</td>
                    <td>{{ $l->luas_hektar ? number_format($l->luas_hektar,1,',','.') : '-' }}</td>
                    <td>{{ $l->penanggung_jawab }}</td>
                    <td><span class="badge badge-{{ $l->is_active ? 'success' : 'danger' }}">{{ $l->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('lahan.edit', $l) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('lahan.destroy', $l) }}" method="POST" style="display:inline" onsubmit="return confirm('Nonaktifkan lahan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-ban"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;color:#999;padding:24px">Belum ada data lahan</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $lahans->links() }}</div>
</div>
@endsection
