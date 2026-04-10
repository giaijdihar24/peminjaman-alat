@extends('layouts.app')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-gray-800">Tambah Pengguna</h1>
    <p class="text-sm text-gray-500">Tambahkan pengguna baru ke sistem</p>
</div>

<div class="card p-6 max-w-lg">
    <form method="POST" action="{{ route('pengguna.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="label">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama') }}" class="input" required>
        </div>
        <div>
            <label class="label">Username</label>
            <input type="text" name="username" value="{{ old('username') }}" class="input" required>
        </div>
        <div>
            <label class="label">Password</label>
            <input type="password" name="password" class="input" required>
        </div>
        <div>
            <label class="label">Role</label>
            <select name="role" class="input" required>
                <option value="peminjam" {{ old('role') === 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                <option value="petugas" {{ old('role') === 'petugas' ? 'selected' : '' }}>Petugas</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('pengguna.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
