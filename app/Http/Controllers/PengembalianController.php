<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Pengembalian::with(['peminjaman.user', 'peminjaman.alat'])->latest()->get();
        return view('pengembalian.index', compact('pengembalian'));
    }

    public function create(Peminjaman $peminjaman)
    {
        return view('pengembalian.create', compact('peminjaman'));
    }

    public function store(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'kondisi'     => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'tgl_kembali' => 'required|date',
        ]);

        // Hitung denda: Rp 10.000/hari jika terlambat
        $denda = 0;
        $tglKembali = \Carbon\Carbon::parse($request->tgl_kembali);
        if ($tglKembali->gt($peminjaman->tgl_kembali)) {
            $selisih = $peminjaman->tgl_kembali->diffInDays($tglKembali);
            $denda   = $selisih * 10000;
        }

        Pengembalian::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'tgl_kembali'   => $request->tgl_kembali,
            'kondisi'       => $request->kondisi,
            'denda'         => $denda,
        ]);

        $peminjaman->update(['status' => 'selesai']);

        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil dicatat.');
    }
}
