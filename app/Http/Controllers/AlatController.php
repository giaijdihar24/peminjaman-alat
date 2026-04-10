<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        $query = Alat::with('kategori');

        if ($request->search) {
            $query->where('nama_alat', 'like', '%' . $request->search . '%');
        }

        if ($request->kategori && $request->kategori !== 'Semua') {
            $query->whereHas('kategori', fn($q) => $q->where('nama_kategori', $request->kategori));
        }

        $alat      = $query->get();
        $kategori  = Kategori::all();

        return view('alat.index', compact('alat', 'kategori'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('alat.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_alat'   => 'required|string|max:100',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'stok'        => 'required|integer|min:0',
            'kondisi'     => 'required|in:Baik,Rusak Ringan,Rusak Berat',
        ]);

        Alat::create($request->only('nama_alat', 'id_kategori', 'stok', 'kondisi'));
        return redirect()->route('alat.index')->with('success', 'Alat berhasil ditambahkan.');
    }

    public function edit(Alat $alat)
    {
        $kategori = Kategori::all();
        return view('alat.edit', compact('alat', 'kategori'));
    }

    public function update(Request $request, Alat $alat)
    {
        $request->validate([
            'nama_alat'   => 'required|string|max:100',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'stok'        => 'required|integer|min:0',
            'kondisi'     => 'required|in:Baik,Rusak Ringan,Rusak Berat',
        ]);

        $alat->update($request->only('nama_alat', 'id_kategori', 'stok', 'kondisi'));
        return redirect()->route('alat.index')->with('success', 'Alat berhasil diperbarui.');
    }

    public function destroy(Alat $alat)
    {
        $alat->delete();
        return redirect()->route('alat.index')->with('success', 'Alat berhasil dihapus.');
    }
}
