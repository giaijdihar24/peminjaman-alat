@extends('layouts.app')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
    <div>
        <h1 style="font-size:20px;font-weight:800;color:#111827;margin:0;">📊 Laporan</h1>
        <p style="font-size:13px;color:#6b7280;margin:4px 0 0;">Laporan peminjaman & pengembalian alat</p>
    </div>
    {{-- Filter bulan & tahun --}}
    <form method="GET" action="{{ route('laporan.index') }}" style="display:flex;gap:8px;align-items:center;">
        <select name="bulan" class="input" style="width:auto;">
            @foreach(['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $val=>$label)
            <option value="{{ $val }}" {{ $bulan == $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <select name="tahun" class="input" style="width:auto;">
            @for($y = date('Y'); $y >= date('Y')-3; $y--)
            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
        <button type="submit" class="btn-primary">Filter</button>
    </form>
</div>

{{-- Statistik --}}
<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin-bottom:20px;">
    <div style="background:linear-gradient(135deg,#6d28d9,#4f46e5);border-radius:14px;padding:16px;text-align:center;box-shadow:0 6px 16px rgba(109,40,217,0.2);">
        <p style="font-size:11px;color:rgba(255,255,255,0.8);margin:0;">Total Peminjaman</p>
        <p style="font-size:24px;font-weight:800;color:#fff;margin:4px 0 0;">{{ $totalPeminjaman }}</p>
    </div>
    <div style="background:linear-gradient(135deg,#059669,#10b981);border-radius:14px;padding:16px;text-align:center;box-shadow:0 6px 16px rgba(5,150,105,0.2);">
        <p style="font-size:11px;color:rgba(255,255,255,0.8);margin:0;">Disetujui</p>
        <p style="font-size:24px;font-weight:800;color:#fff;margin:4px 0 0;">{{ $totalDiSetujui }}</p>
    </div>
    <div style="background:linear-gradient(135deg,#2563eb,#3b82f6);border-radius:14px;padding:16px;text-align:center;box-shadow:0 6px 16px rgba(37,99,235,0.2);">
        <p style="font-size:11px;color:rgba(255,255,255,0.8);margin:0;">Selesai</p>
        <p style="font-size:24px;font-weight:800;color:#fff;margin:4px 0 0;">{{ $totalSelesai }}</p>
    </div>
    <div style="background:linear-gradient(135deg,#dc2626,#ef4444);border-radius:14px;padding:16px;text-align:center;box-shadow:0 6px 16px rgba(220,38,38,0.2);">
        <p style="font-size:11px;color:rgba(255,255,255,0.8);margin:0;">Ditolak</p>
        <p style="font-size:24px;font-weight:800;color:#fff;margin:4px 0 0;">{{ $totalDitolak }}</p>
    </div>
    <div style="background:linear-gradient(135deg,#d97706,#f59e0b);border-radius:14px;padding:16px;text-align:center;box-shadow:0 6px 16px rgba(217,119,6,0.2);">
        <p style="font-size:11px;color:rgba(255,255,255,0.8);margin:0;">Total Denda</p>
        <p style="font-size:18px;font-weight:800;color:#fff;margin:4px 0 0;">Rp {{ number_format($totalDenda,0,',','.') }}</p>
    </div>
</div>

{{-- Tabel Peminjaman --}}
<div class="card" style="overflow:hidden;margin-bottom:20px;">
    <div style="padding:14px 20px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;gap:8px;">
        <span style="font-size:15px;">📋</span>
        <h2 style="font-size:14px;font-weight:700;color:#111827;margin:0;">Laporan Peminjaman</h2>
        <span class="badge badge-blue" style="margin-left:auto;">{{ $totalPeminjaman }} data</span>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr style="background:linear-gradient(135deg,#faf5ff,#eff6ff);">
                    <th>ID</th><th>Peminjam</th><th>Alat</th>
                    <th>Jumlah</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $p)
                @php
                    $terlambat = $p->status === 'disetujui' && $p->tgl_kembali->isPast();
                    $label = $terlambat ? 'Terlambat' : match($p->status) {
                        'menunggu'=>'Menunggu','disetujui'=>'Disetujui',
                        'ditolak'=>'Ditolak','selesai'=>'Selesai',
                        'menunggu_kembali'=>'Minta Kembali', default=>$p->status
                    };
                    $badge = match(true) {
                        $terlambat => 'badge-red',
                        $p->status==='disetujui' => 'badge-green',
                        $p->status==='menunggu' => 'badge-yellow',
                        $p->status==='selesai' => 'badge-blue',
                        $p->status==='ditolak' => 'badge-red',
                        default => 'badge-gray'
                    };
                @endphp
                <tr>
                    <td style="font-family:monospace;font-size:12px;color:#8b5cf6;font-weight:600;">B{{ str_pad($p->id_peminjaman,3,'0',STR_PAD_LEFT) }}</td>
                    <td style="font-weight:600;color:#111827;">{{ $p->user->nama }}</td>
                    <td style="color:#6b7280;">{{ $p->alat->nama_alat }}</td>
                    <td style="color:#6b7280;">{{ $p->jumlah }}</td>
                    <td style="color:#6b7280;">{{ $p->tgl_pinjam->format('d M Y') }}</td>
                    <td style="color:#6b7280;">{{ $p->tgl_kembali->format('d M Y') }}</td>
                    <td><span class="badge {{ $badge }}">{{ $label }}</span></td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;color:#9ca3af;padding:24px;">Tidak ada data peminjaman bulan ini</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Tabel Pengembalian --}}
<div class="card" style="overflow:hidden;">
    <div style="padding:14px 20px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;gap:8px;">
        <span style="font-size:15px;">↩️</span>
        <h2 style="font-size:14px;font-weight:700;color:#111827;margin:0;">Laporan Pengembalian</h2>
        <span class="badge badge-green" style="margin-left:auto;">{{ $pengembalian->count() }} data</span>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr style="background:linear-gradient(135deg,#faf5ff,#eff6ff);">
                    <th>ID</th><th>Peminjam</th><th>Alat</th>
                    <th>Tgl Kembali</th><th>Kondisi</th><th>Denda</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengembalian as $pg)
                @php
                    $terlambat = $pg->tgl_kembali->gt($pg->peminjaman->tgl_kembali);
                @endphp
                <tr>
                    <td style="font-family:monospace;font-size:12px;color:#8b5cf6;font-weight:600;">B{{ str_pad($pg->peminjaman->id_peminjaman,3,'0',STR_PAD_LEFT) }}</td>
                    <td style="font-weight:600;color:#111827;">{{ $pg->peminjaman->user->nama }}</td>
                    <td style="color:#6b7280;">{{ $pg->peminjaman->alat->nama_alat }}</td>
                    <td style="color:#6b7280;">{{ $pg->tgl_kembali->format('d M Y') }}</td>
                    <td style="color:#6b7280;">{{ $pg->kondisi }}</td>
                    <td style="color:{{ $pg->denda > 0 ? '#dc2626' : '#6b7280' }};font-weight:{{ $pg->denda > 0 ? '600' : '400' }};">
                        {{ $pg->denda > 0 ? 'Rp '.number_format($pg->denda,0,',','.') : '—' }}
                    </td>
                    <td><span class="badge {{ $terlambat ? 'badge-red' : 'badge-green' }}">{{ $terlambat ? 'Terlambat' : 'Tepat Waktu' }}</span></td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;color:#9ca3af;padding:24px;">Tidak ada data pengembalian bulan ini</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
