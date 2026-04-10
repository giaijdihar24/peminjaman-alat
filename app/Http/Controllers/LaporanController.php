<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $peminjaman = Peminjaman::with(['user', 'alat'])
            ->whereMonth('tgl_pinjam', $bulan)
            ->whereYear('tgl_pinjam', $tahun)
            ->latest()->get();

        $pengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.alat'])
            ->whereMonth('tgl_kembali', $bulan)
            ->whereYear('tgl_kembali', $tahun)
            ->latest()->get();

        // Statistik
        $totalPeminjaman  = $peminjaman->count();
        $totalDiSetujui   = $peminjaman->where('status', 'disetujui')->count();
        $totalSelesai     = $peminjaman->where('status', 'selesai')->count();
        $totalDitolak     = $peminjaman->where('status', 'ditolak')->count();
        $totalDenda       = $pengembalian->sum('denda');

        return view('laporan.index', compact(
            'peminjaman', 'pengembalian',
            'totalPeminjaman', 'totalDiSetujui', 'totalSelesai', 'totalDitolak', 'totalDenda',
            'bulan', 'tahun'
        ));
    }
}
