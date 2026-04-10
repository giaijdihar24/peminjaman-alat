@extends('layouts.app')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-gray-800">Tambah Alat</h1>
    <p class="text-sm text-gray-500">Tambahkan alat baru ke sistem</p>
</div>

<div class="card p-6 max-w-lg">
    <form method="POST" action="{{ route('alat.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="label">Nama Alat</label>
            <input type="text" name="nama_alat" value="{{ old('nama_alat') }}" class="input" placeholder="Contoh: Laptop ASUS ROG" required>
        </div>
        <div>
            <label class="label">Kategori</label>
            <select name="id_kategori" class="input" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategori as $k)
                <option value="{{ $k->id_kategori }}" {{ old('id_kategori') == $k->id_kategori ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label">Stok</label>
            <input type="number" name="stok" value="{{ old('stok', 1) }}" min="0" class="input" required>
        </div>
        <div>
            <label class="label">Kondisi</label>
            <select name="kondisi" class="input" required>
                <option value="Baik" {{ old('kondisi') === 'Baik' ? 'selected' : '' }}>Baik</option>
                <option value="Rusak Ringan" {{ old('kondisi') === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                <option value="Rusak Berat" {{ old('kondisi') === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
            </select>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('alat.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
