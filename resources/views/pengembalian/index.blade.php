@extends('layouts.app')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-gray-800">Pengembalian</h1>
    <p class="text-sm text-gray-500">Riwayat pengembalian alat</p>
</div>

<div class="card overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">ID</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Alat</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Peminjam</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tgl Pinjam</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tgl Kembali</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Kondisi</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Denda</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($pengembalian as $pg)
            @php
                $terlambat = $pg->tgl_kembali->gt($pg->peminjaman->tgl_kembali);
                $badgeClass = $terlambat ? 'badge-red' : 'badge-green';
                $statusLabel = $terlambat ? 'Terlambat' : 'Dikembalikan';
            @endphp
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 text-gray-500 font-mono text-xs">B{{ str_pad($pg->peminjaman->id_peminjaman, 3, '0', STR_PAD_LEFT) }}</td>
                <td class="px-5 py-3 font-medium text-gray-800">{{ $pg->peminjaman->alat->nama_alat }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $pg->peminjaman->user->nama }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $pg->peminjaman->tgl_pinjam->format('Y-m-d') }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $pg->tgl_kembali->format('Y-m-d') }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $pg->kondisi }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $pg->denda > 0 ? 'Rp ' . number_format($pg->denda, 0, ',', '.') : '—' }}</td>
                <td class="px-5 py-3"><span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span></td>
            </tr>
            @empty
            <tr><td colspan="8" class="px-5 py-8 text-center text-gray-400">Belum ada data pengembalian</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
