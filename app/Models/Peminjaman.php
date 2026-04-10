<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';
    protected $fillable = ['id_user', 'id_alat', 'jumlah', 'tgl_pinjam', 'tgl_kembali', 'status'];

    protected $casts = [
        'tgl_pinjam'  => 'date',
        'tgl_kembali' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'id_alat', 'id_alat');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function isTerlambat(): bool
    {
        return $this->status === 'disetujui' && $this->tgl_kembali->isPast();
    }

    public function isMenungguKembali(): bool
    {
        return $this->status === 'menunggu_kembali';
    }
}
