@extends('layouts.app')

@section('content')
<div style="margin-bottom:20px;">
    <h1 style="font-size:20px;font-weight:800;color:#111827;margin:0;">🗂️ Kelola Kategori</h1>
    <p style="font-size:13px;color:#6b7280;margin:4px 0 0;">Tambah dan kelola kategori alat</p>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:20px;align-items:start;">

    {{-- Form Tambah --}}
    <div class="card" style="padding:20px;">
        <h2 style="font-size:14px;font-weight:700;color:#111827;margin:0 0 16px;">➕ Tambah Kategori</h2>
        <form method="POST" action="{{ route('kategori.store') }}">
            @csrf
            <label class="label">Nama Kategori</label>
            <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}"
                class="input" placeholder="Contoh: Elektronik" required style="margin-bottom:12px;">
            <button type="submit" class="btn-primary" style="width:100%;justify-content:center;">Simpan</button>
        </form>
    </div>

    {{-- Tabel Kategori --}}
    <div class="card" style="overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid #f3f4f6;">
            <h2 style="font-size:14px;font-weight:700;color:#111827;margin:0;">Daftar Kategori</h2>
        </div>
        <table>
            <thead>
                <tr style="background:linear-gradient(135deg,#faf5ff,#eff6ff);">
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Alat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategori as $i => $k)
                <tr>
                    <td style="color:#9ca3af;font-size:12px;">{{ $i + 1 }}</td>
                    <td style="font-weight:600;color:#111827;">{{ $k->nama_kategori }}</td>
                    <td>
                        @if($k->alat_count > 0)
                            <span class="badge badge-blue">{{ $k->alat_count }} alat</span>
                        @else
                            <span style="color:#d1d5db;font-size:13px;">—</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:8px;align-items:center;">
                            {{-- Inline edit form --}}
                            <form method="POST" action="{{ route('kategori.update', $k) }}" style="display:flex;gap:6px;align-items:center;">
                                @csrf @method('PUT')
                                <input type="text" name="nama_kategori" value="{{ $k->nama_kategori }}"
                                    style="border:1px solid #e5e7eb;border-radius:6px;padding:4px 8px;font-size:12px;width:120px;outline:none;">
                                <button type="submit" class="btn-success">Simpan</button>
                            </form>
                            <form method="POST" action="{{ route('kategori.destroy', $k) }}"
                                onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center;color:#9ca3af;padding:32px;">Belum ada kategori</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
