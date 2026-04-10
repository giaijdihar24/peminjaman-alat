@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-xl font-bold text-gray-800">Pengguna</h1>
        <p class="text-sm text-gray-500">Kelola data pengguna sistem</p>
    </div>
    <a href="{{ route('pengguna.create') }}" class="btn-primary">
        <i class="fa-solid fa-plus text-xs"></i> Tambah Pengguna
    </a>
</div>

<div class="card overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Nama</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Username</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Role</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($pengguna as $u)
            @php
                $badgeClass = match($u->role) {
                    'admin' => 'badge-red', 'petugas' => 'badge-blue', default => 'badge-gray'
                };
            @endphp
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $u->nama }}</td>
                <td class="px-5 py-3 text-gray-600 font-mono">{{ $u->username }}</td>
                <td class="px-5 py-3"><span class="badge {{ $badgeClass }}">{{ ucfirst($u->role) }}</span></td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('pengguna.edit', $u) }}" class="btn-success">Edit</a>
                        @if($u->id_user !== auth()->id())
                        <form method="POST" action="{{ route('pengguna.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger">Hapus</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Belum ada data pengguna</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
