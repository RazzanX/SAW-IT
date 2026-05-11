@extends('layouts.app')
@section('title', isset($user) ? 'Edit User' : 'Tambah User')
@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header"><h3>{{ isset($user) ? 'Edit User' : 'Tambah User Baru' }}</h3></div>
    <div class="card-body">
        <form action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}" method="POST">
            @csrf
            @if(isset($user)) @method('PUT') @endif
            <div class="form-group"><label>Nama</label><input type="text" name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required>@error('name') <div class="form-error">{{ $message }}</div> @enderror</div>
            <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required>@error('email') <div class="form-error">{{ $message }}</div> @enderror</div>
            <div class="form-group"><label>Role</label>
                <select name="role" class="form-control" required><option value="karyawan" {{ old('role', $user->role ?? '')=='karyawan'?'selected':'' }}>Karyawan</option><option value="admin" {{ old('role', $user->role ?? '')=='admin'?'selected':'' }}>Administrator</option><option value="ceo" {{ old('role', $user->role ?? '')=='ceo'?'selected':'' }}>CEO</option></select>
            </div>
            <div class="form-group"><label>Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }}</label><input type="password" name="password" class="form-control" {{ isset($user) ? '' : 'required' }}>@error('password') <div class="form-error">{{ $message }}</div> @enderror</div>
            <div class="form-group"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control" {{ isset($user) ? '' : 'required' }}></div>
            <div style="display:flex;gap:12px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button><a href="{{ route('users.index') }}" class="btn btn-outline">Batal</a></div>
        </form>
    </div>
</div>
@endsection
