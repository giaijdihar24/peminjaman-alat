<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAlat       = Alat::sum('stok');
        $sedangDipinjam  = Peminjaman::where('status', 'disetujui')->count();
        $menunggu        = Peminjaman::where('status', 'menunggu')->count();
        $terlambat       = Peminjaman::where('status', 'disetujui')
                            ->whereDate('tgl_kembali', '<', now())->count();

        $peminjaman = Peminjaman::with(['user', 'alat'])
                        ->latest()->take(5)->get();

        $alat = Alat::with('kategori')->get();

        return view('dashboard', compact('totalAlat', 'sedangDipinjam', 'menunggu', 'terlambat', 'peminjaman', 'alat'));
    }
}
