@extends('layouts.app')

@section('content')
<div style="margin-bottom:4px;">
    <h1 style="font-size:20px;font-weight:800;color:#111827;margin:0;">🏠 Dashboard</h1>
    <p style="font-size:13px;color:#6b7280;margin:4px 0 0;">Ringkasan data peminjaman alat</p>
</div>

{{-- Summary Cards --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:20px;">
    <div style="background:linear-gradient(135deg,#6d28d9,#4f46e5);border-radius:16px;padding:20px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 8px 20px rgba(109,40,217,0.25);">
        <div>
            <p style="font-size:12px;color:rgba(255,255,255,0.8);font-weight:500;margin:0;">Total Alat</p>
            <p style="font-size:28px;font-weight:800;color:#fff;margin:4px 0 0;">{{ $totalAlat }}</p>
        </div>
        <div style="font-size:28px;">🧰</div>
    </div>
    <div style="background:linear-gradient(135deg,#059669,#10b981);border-radius:16px;padding:20px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 8px 20px rgba(5,150,105,0.25);">
        <div>
            <p style="font-size:12px;color:rgba(255,255,255,0.8);font-weight:500;margin:0;">Sedang Dipinjam</p>
            <p style="font-size:28px;font-weight:800;color:#fff;margin:4px 0 0;">{{ $sedangDipinjam }}</p>
        </div>
        <div style="font-size:28px;">📋</div>
    </div>
    <div style="background:linear-gradient(135deg,#d97706,#f59e0b);border-radius:16px;padding:20px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 8px 20px rgba(217,119,6,0.25);">
        <div>
            <p style="font-size:12px;color:rgba(255,255,255,0.8);font-weight:500;margin:0;">Menunggu Persetujuan</p>
            <p style="font-size:28px;font-weight:800;color:#fff;margin:4px 0 0;">{{ $menunggu }}</p>
        </div>
        <div style="font-size:28px;">⏳</div>
    </div>
    <div style="background:linear-gradient(135deg,#dc2626,#ef4444);border-radius:16px;padding:20px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 8px 20px rgba(220,38,38,0.25);">
        <div>
            <p style="font-size:12px;color:rgba(255,255,255,0.8);font-weight:500;margin:0;">Terlambat</p>
            <p style="font-size:28px;font-weight:800;color:#fff;margin:4px 0 0;">{{ $terlambat }}</p>
        </div>
        <div style="font-size:28px;">🚨</div>
    </div>
</div>

{{-- Peminjaman Terbaru --}}
<div class="card" style="margin-top:20px;overflow:hidden;">
    <div style="padding:16px 20px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;gap:8px;">
        <span style="font-size:16px;">📊</span>
        <h2 style="font-size:14px;font-weight:700;color:#111827;margin:0;">Peminjaman Terbaru</h2>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr style="background:linear-gradient(135deg,#faf5ff,#eff6ff);">
                    <th>ID</th><th>Alat</th><th>Peminjam</th>
                    <th>Tanggal Pinjam</th><th>Tanggal Kembali</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $p)
                @php
                    $telat = $p->status === 'disetujui' && $p->tgl_kembali->isPast();
                    $label = $telat ? 'Terlambat' : ucfirst($p->status);
                    $badge = $telat ? 'badge-red' : match($p->status) {
                        'disetujui' => 'badge-green', 'menunggu' => 'badge-yellow',
                        'selesai' => 'badge-gray', default => 'badge-gray'
                    };
                @endphp
                <tr>
                    <td style="font-family:monospace;font-size:12px;color:#8b5cf6;font-weight:600;">B{{ str_pad($p->id_peminjaman,3,'0',STR_PAD_LEFT) }}</td>
                    <td style="font-weight:600;color:#111827;">{{ $p->alat->nama_alat }}</td>
                    <td style="color:#6b7280;">{{ $p->user->nama }}</td>
                    <td style="color:#6b7280;">{{ $p->tgl_pinjam->format('Y-m-d') }}</td>
                    <td style="color:#6b7280;">{{ $p->tgl_kembali->format('Y-m-d') }}</td>
                    <td><span class="badge {{ $badge }}">{{ $label }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:32px;">🗂️ Belum ada data peminjaman</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Status Alat --}}
<div class="card" style="margin-top:20px;overflow:hidden;">
    <div style="padding:16px 20px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;gap:8px;">
        <span style="font-size:16px;">🔧</span>
        <h2 style="font-size:14px;font-weight:700;color:#111827;margin:0;">Status Alat</h2>
    </div>
    <div style="padding:16px 20px;display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
        @foreach($alat as $a)
        @php
            $st = $a->status;
            $bc = match($st) { 'Tersedia'=>'badge-green','Dipinjam'=>'badge-blue','Perbaikan'=>'badge-orange',default=>'badge-gray' };
            $icon = match($st) { 'Tersedia'=>'✅','Dipinjam'=>'📤','Perbaikan'=>'🔨',default=>'❓' };
        @endphp
        <div style="border:1px solid #e9d5ff;border-radius:12px;padding:12px;display:flex;align-items:center;justify-content:space-between;gap:8px;background:linear-gradient(135deg,#faf5ff,#fff);">
            <div style="min-width:0;">
                <p style="font-size:12px;font-weight:700;color:#111827;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $icon }} {{ $a->nama_alat }}</p>
                <p style="font-size:11px;color:#9ca3af;margin:2px 0 0;">{{ $a->kategori->nama_kategori }} · {{ $a->stok }} unit</p>
            </div>
            <span class="badge {{ $bc }}" style="flex-shrink:0;">{{ $st }}</span>
        </div>
        @endforeach
    </div>
</div>
@endsection
