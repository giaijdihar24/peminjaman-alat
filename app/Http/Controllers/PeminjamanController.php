<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'alat']);

        // Peminjam hanya lihat milik sendiri
        if (auth()->user()->isPeminjam()) {
            $query->where('id_user', auth()->id());
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('user', fn($u) => $u->where('nama', 'like', '%' . $request->search . '%'))
                  ->orWhereHas('alat', fn($a) => $a->where('nama_alat', 'like', '%' . $request->search . '%'));
            });
        }

        if ($request->status && $request->status !== 'semua') {
            if ($request->status === 'terlambat') {
                $query->where('status', 'disetujui')->whereDate('tgl_kembali', '<', now());
            } else {
                $query->where('status', $request->status);
            }
        }

        $peminjaman = $query->latest()->get();

        // Tandai terlambat
        $peminjaman->each(function ($p) {
            $p->is_terlambat = $p->status === 'disetujui' && $p->tgl_kembali->isPast();
        });

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $alat = Alat::with('kategori')->get()->filter(fn($a) => $a->status === 'Tersedia');
        return view('peminjaman.create', compact('alat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_alat'     => 'required|exists:alat,id_alat',
            'jumlah'      => 'required|integer|min:1',
            'tgl_pinjam'  => 'required|date',
            'tgl_kembali' => 'required|date|after:tgl_pinjam',
        ]);

        $alat = Alat::findOrFail($request->id_alat);
        if ($request->jumlah > $alat->stok) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi.'])->withInput();
        }

        Peminjaman::create([
            'id_user'     => auth()->id(),
            'id_alat'     => $request->id_alat,
            'jumlah'      => $request->jumlah,
            'tgl_pinjam'  => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'status'      => 'menunggu',
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diajukan.');
    }

    public function setujui(Peminjaman $peminjaman)
    {
        $peminjaman->update(['status' => 'disetujui']);
        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function tolak(Peminjaman $peminjaman)
    {
        $peminjaman->update(['status' => 'ditolak']);
        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function ajukanKembali(Peminjaman $peminjaman)
    {
        // Hanya peminjam pemilik yang bisa ajukan kembali
        if ($peminjaman->id_user !== auth()->id()) {
            abort(403);
        }
        $peminjaman->update(['status' => 'menunggu_kembali']);
        return back()->with('success', 'Pengajuan pengembalian berhasil dikirim. Menunggu konfirmasi petugas.');
    }
}
