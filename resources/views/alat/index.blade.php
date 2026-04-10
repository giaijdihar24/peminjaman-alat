@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-xl font-bold text-gray-800">Kelola Alat</h1>
        <p class="text-sm text-gray-500">Daftar semua alat yang tersedia</p>
    </div>
    @if(!auth()->user()->isPeminjam())
    <a href="{{ route('alat.create') }}" class="btn-primary">
        <i class="fa-solid fa-plus text-xs"></i> Tambah Alat
    </a>
    @endif
</div>

{{-- Filter --}}
<div class="flex items-center gap-3 mb-4">
    <form method="GET" action="{{ route('alat.index') }}" class="flex items-center gap-3 flex-1">
        <div class="relative flex-1 max-w-xs">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari alat..."
                class="w-full border border-gray-300 rounded-lg pl-8 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex gap-1">
            @php $activeKat = request('kategori', 'Semua'); @endphp
            <a href="{{ route('alat.index', array_merge(request()->except('kategori'))) }}"
               class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ $activeKat === 'Semua' ? 'bg-blue-600 text-white' : 'bg-white border border-gray-300 text-gray-600 hover:bg-gray-50' }}">Semua</a>
            @foreach($kategori as $k)
            <a href="{{ route('alat.index', array_merge(request()->all(), ['kategori' => $k->nama_kategori])) }}"
               class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ $activeKat === $k->nama_kategori ? 'bg-blue-600 text-white' : 'bg-white border border-gray-300 text-gray-600 hover:bg-gray-50' }}">{{ $k->nama_kategori }}</a>
            @endforeach
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Nama Alat</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Kategori</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Jumlah</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Kondisi</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                @if(!auth()->user()->isPeminjam())
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($alat as $a)
            @php
                $status = $a->status;
                $badgeClass = match($status) {
                    'Tersedia' => 'badge-green',
                    'Dipinjam' => 'badge-blue',
                    'Perbaikan' => 'badge-orange',
                    default => 'badge-gray',
                };
            @endphp
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $a->nama_alat }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $a->kategori->nama_kategori }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $a->stok }} unit</td>
                <td class="px-5 py-3 text-gray-600">{{ $a->kondisi }}</td>
                <td class="px-5 py-3"><span class="badge {{ $badgeClass }}">{{ $status }}</span></td>
                @if(!auth()->user()->isPeminjam())
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('alat.edit', $a) }}" class="btn-success">Edit</a>
                        <form method="POST" action="{{ route('alat.destroy', $a) }}" onsubmit="return confirm('Hapus alat ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger">Hapus</button>
                        </form>
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Belum ada data alat</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
