<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';
    protected $primaryKey = 'id_alat';
    protected $fillable = ['id_kategori', 'nama_alat', 'stok', 'kondisi'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_alat', 'id_alat');
    }

    public function getStatusAttribute(): string
    {
        $aktif = $this->peminjaman()->whereIn('status', ['menunggu', 'disetujui'])->sum('jumlah');
        if ($this->kondisi !== 'Baik') return 'Perbaikan';
        if ($aktif >= $this->stok) return 'Dipinjam';
        return 'Tersedia';
    }
}
