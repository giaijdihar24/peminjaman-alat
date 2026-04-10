@extends('layouts.app')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-gray-800">Edit Alat</h1>
    <p class="text-sm text-gray-500">Perbarui data alat</p>
</div>

<div class="card p-6 max-w-lg">
    <form method="POST" action="{{ route('alat.update', $alat) }}" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="label">Nama Alat</label>
            <input type="text" name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat) }}" class="input" required>
        </div>
        <div>
            <label class="label">Kategori</label>
            <select name="id_kategori" class="input" required>
                @foreach($kategori as $k)
                <option value="{{ $k->id_kategori }}" {{ old('id_kategori', $alat->id_kategori) == $k->id_kategori ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label">Stok</label>
            <input type="number" name="stok" value="{{ old('stok', $alat->stok) }}" min="0" class="input" required>
        </div>
        <div>
            <label class="label">Kondisi</label>
            <select name="kondisi" class="input" required>
                @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat'] as $k)
                <option value="{{ $k }}" {{ old('kondisi', $alat->kondisi) === $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Perbarui</button>
            <a href="{{ route('alat.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
