@extends('layouts.app')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
    <div>
        <h1 style="font-size:20px;font-weight:800;color:#111827;margin:0;">📋 Peminjaman</h1>
        <p style="font-size:13px;color:#6b7280;margin:4px 0 0;">Kelola semua peminjaman alat</p>
    </div>
    <a href="{{ route('peminjaman.create') }}" class="btn-primary">
        <i class="fa-solid fa-plus" style="font-size:11px;"></i> Ajukan Peminjaman
    </a>
</div>

{{-- Filter --}}
<div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;flex-wrap:wrap;">
    <form method="GET" action="{{ route('peminjaman.index') }}" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <div class="search-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari peminjaman atau alat..." class="search-input">
        </div>
        @php $activeStatus = request('status', 'semua'); @endphp
        <div style="display:flex;gap:6px;flex-wrap:wrap;">
            @foreach(['semua'=>'Semua','menunggu'=>'Menunggu','disetujui'=>'Disetujui','menunggu_kembali'=>'Minta Kembali','selesai'=>'Dikembalikan','terlambat'=>'Terlambat'] as $val=>$label)
            <a href="{{ route('peminjaman.index', array_merge(request()->all(), ['status'=>$val])) }}"
               class="tab {{ $activeStatus===$val ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
    </form>
</div>

<div class="card" style="overflow:hidden;">
    <table>
        <thead>
            <tr style="background:linear-gradient(135deg,#faf5ff,#eff6ff);">
                <th>ID</th><th>Alat</th><th>Peminjam</th><th>Jumlah</th>
                <th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $p)
            @php
                $terlambat = $p->is_terlambat ?? false;
                $statusLabel = $terlambat ? 'Terlambat' : match($p->status) {
                    'menunggu'         => 'Menunggu',
                    'disetujui'        => 'Disetujui',
                    'ditolak'          => 'Ditolak',
                    'selesai'          => 'Dikembalikan',
                    'menunggu_kembali' => 'Minta Kembali',
                    default            => $p->status
                };
                $badgeClass = match(true) {
                    $terlambat                        => 'badge-red',
                    $p->status === 'disetujui'        => 'badge-green',
                    $p->status === 'menunggu'         => 'badge-yellow',
                    $p->status === 'selesai'          => 'badge-gray',
                    $p->status === 'ditolak'          => 'badge-red',
                    $p->status === 'menunggu_kembali' => 'badge-orange',
                    default                           => 'badge-gray',
                };
            @endphp
            <tr>
                <td style="font-family:monospace;font-size:12px;color:#8b5cf6;font-weight:600;">B{{ str_pad($p->id_peminjaman,3,'0',STR_PAD_LEFT) }}</td>
                <td style="font-weight:600;color:#111827;">{{ $p->alat->nama_alat }}</td>
                <td style="color:#6b7280;">{{ $p->user->nama }}</td>
                <td style="color:#6b7280;">{{ $p->jumlah }}</td>
                <td style="color:#6b7280;">{{ $p->tgl_pinjam->format('Y-m-d') }}</td>
                <td style="color:#6b7280;">{{ $p->tgl_kembali->format('Y-m-d') }}</td>
                <td><span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span></td>
                <td>
                    <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">

                        {{-- Admin/Petugas: setujui atau tolak peminjaman --}}
                        @if(!auth()->user()->isPeminjam() && $p->status === 'menunggu')
                            <form method="POST" action="{{ route('peminjaman.setujui', $p) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-success">Setujui</button>
                            </form>
                            <form method="POST" action="{{ route('peminjaman.tolak', $p) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-danger">Tolak</button>
                            </form>

                        {{-- Admin/Petugas: proses pengembalian (disetujui atau minta kembali) --}}
                        @elseif(!auth()->user()->isPeminjam() && in_array($p->status, ['disetujui','menunggu_kembali']) && !$p->pengembalian)
                            <a href="{{ route('pengembalian.create', $p) }}" class="btn-success">
                                {{ $p->status === 'menunggu_kembali' ? '✅ Konfirmasi Kembali' : 'Kembalikan' }}
                            </a>

                        {{-- Peminjam: ajukan pengembalian --}}
                        @elseif(auth()->user()->isPeminjam() && $p->status === 'disetujui' && $p->id_user === auth()->id())
                            <form method="POST" action="{{ route('peminjaman.ajukan-kembali', $p) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-success">↩ Ajukan Kembali</button>
                            </form>

                        {{-- Peminjam: sudah mengajukan, tunggu konfirmasi --}}
                        @elseif(auth()->user()->isPeminjam() && $p->status === 'menunggu_kembali')
                            <span style="font-size:12px;color:#f97316;font-weight:500;">⏳ Menunggu konfirmasi</span>

                        @else
                            <span style="color:#d1d5db;font-size:13px;">—</span>
                        @endif

                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:#9ca3af;padding:32px;">🗂️ Belum ada data peminjaman</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
