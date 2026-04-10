@extends('layouts.app')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-gray-800">Proses Pengembalian</h1>
    <p class="text-sm text-gray-500">Catat pengembalian alat</p>
</div>

<div class="card p-6 max-w-lg">
    {{-- Info Peminjaman --}}
    <div class="bg-gray-50 rounded-lg p-4 mb-5 space-y-2 text-sm">
        <div class="flex justify-between">
            <span class="text-gray-500">Alat</span>
            <span class="font-medium text-gray-800">{{ $peminjaman->alat->nama_alat }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Peminjam</span>
            <span class="font-medium text-gray-800">{{ $peminjaman->user->nama }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Jumlah</span>
            <span class="font-medium text-gray-800">{{ $peminjaman->jumlah }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Tgl Pinjam</span>
            <span class="font-medium text-gray-800">{{ $peminjaman->tgl_pinjam->format('d M Y') }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Batas Kembali</span>
            <span class="font-medium {{ $peminjaman->tgl_kembali->isPast() ? 'text-red-600' : 'text-gray-800' }}">
                {{ $peminjaman->tgl_kembali->format('d M Y') }}
                @if($peminjaman->tgl_kembali->isPast()) <span class="text-xs">(Terlambat)</span> @endif
            </span>
        </div>
    </div>

    <form method="POST" action="{{ route('pengembalian.store', $peminjaman) }}" class="space-y-4">
        @csrf
        <div>
            <label class="label">Tanggal Kembali Aktual</label>
            <input type="date" name="tgl_kembali" value="{{ old('tgl_kembali', date('Y-m-d')) }}" class="input" required>
            <p class="text-xs text-gray-400 mt-1">Denda Rp 10.000/hari jika melebihi batas kembali</p>
        </div>
        <div>
            <label class="label">Kondisi Alat</label>
            <select name="kondisi" class="input" required>
                @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat'] as $k)
                <option value="{{ $k }}" {{ old('kondisi') === $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Simpan Pengembalian</button>
            <a href="{{ route('peminjaman.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
