@extends('layouts.app')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-gray-800">Ajukan Peminjaman</h1>
    <p class="text-sm text-gray-500">Isi form untuk mengajukan peminjaman alat</p>
</div>

<div class="card p-6 max-w-lg">
    <form method="POST" action="{{ route('peminjaman.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="label">Pilih Alat</label>
            <select name="id_alat" class="input" required>
                <option value="">-- Pilih Alat --</option>
                @foreach($alat as $a)
                <option value="{{ $a->id_alat }}" {{ old('id_alat') == $a->id_alat ? 'selected' : '' }}>
                    {{ $a->nama_alat }} ({{ $a->kategori->nama_kategori }}) — Stok: {{ $a->stok }}
                </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label">Jumlah</label>
            <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" class="input" required>
        </div>
        <div>
            <label class="label">Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" class="input" required>
        </div>
        <div>
            <label class="label">Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" value="{{ old('tgl_kembali') }}" class="input" required>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Ajukan</button>
            <a href="{{ route('peminjaman.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
