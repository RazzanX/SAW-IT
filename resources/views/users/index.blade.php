@extends('layouts.app')
@section('title', 'Manajemen User')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <p style="color:var(--text-secondary);font-size:.9rem">Kelola akun pengguna sistem</p>
    <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah User</a>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>Terdaftar</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($users as $i => $u)
                <tr>
                    <td>{{ $users->firstItem() + $i }}</td>
                    <td><strong>{{ $u->name }}</strong></td>
                    <td>{{ $u->email }}</td>
                    <td><span class="badge badge-{{ $u->role=='ceo'?'success':($u->role=='admin'?'info':'secondary') }}">{{ strtoupper($u->role) }}</span></td>
                    <td>{{ $u->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('users.edit', $u) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        @if($u->id !== auth()->id())
                        <form action="{{ route('users.destroy', $u) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus user ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;color:#999;padding:24px">Tidak ada user</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $users->links() }}</div>
</div>
@endsection
