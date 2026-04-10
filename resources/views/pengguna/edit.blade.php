@extends('layouts.app')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-gray-800">Edit Pengguna</h1>
    <p class="text-sm text-gray-500">Perbarui data pengguna</p>
</div>

<div class="card p-6 max-w-lg">
    <form method="POST" action="{{ route('pengguna.update', $pengguna) }}" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="label">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama', $pengguna->nama) }}" class="input" required>
        </div>
        <div>
            <label class="label">Username</label>
            <input type="text" name="username" value="{{ old('username', $pengguna->username) }}" class="input" required>
        </div>
        <div>
            <label class="label">Password Baru <span class="text-gray-400 font-normal">(kosongkan jika tidak diubah)</span></label>
            <input type="password" name="password" class="input">
        </div>
        <div>
            <label class="label">Role</label>
            <select name="role" class="input" required>
                @foreach(['peminjam', 'petugas', 'admin'] as $r)
                <option value="{{ $r }}" {{ old('role', $pengguna->role) === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Perbarui</button>
            <a href="{{ route('pengguna.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
