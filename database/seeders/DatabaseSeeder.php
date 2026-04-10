<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Alat;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['nama' => 'Administrator', 'username' => 'admin', 'password' => Hash::make('password'), 'role' => 'admin']);
        User::create(['nama' => 'Petugas Satu', 'username' => 'petugas', 'password' => Hash::make('password'), 'role' => 'petugas']);
        User::create(['nama' => 'Ahmad Rizki', 'username' => 'ahmad', 'password' => Hash::make('password'), 'role' => 'peminjam']);
        User::create(['nama' => 'Siti Nurhaliza', 'username' => 'siti', 'password' => Hash::make('password'), 'role' => 'peminjam']);
        User::create(['nama' => 'Budi Santoso', 'username' => 'budi', 'password' => Hash::make('password'), 'role' => 'peminjam']);
        User::create(['nama' => 'Dewi Lestari', 'username' => 'dewi', 'password' => Hash::make('password'), 'role' => 'peminjam']);
        User::create(['nama' => 'Eko Prasetyo', 'username' => 'eko', 'password' => Hash::make('password'), 'role' => 'peminjam']);

        $elektronik = Kategori::create(['nama_kategori' => 'Elektronik']);
        $fotografi   = Kategori::create(['nama_kategori' => 'Fotografi']);
        $audio       = Kategori::create(['nama_kategori' => 'Audio']);
        $alatUkur    = Kategori::create(['nama_kategori' => 'Alat Ukur']);

        Alat::create(['id_kategori' => $elektronik->id_kategori, 'nama_alat' => 'Laptop ASUS ROG', 'stok' => 5, 'kondisi' => 'Baik']);
        Alat::create(['id_kategori' => $elektronik->id_kategori, 'nama_alat' => 'Proyektor Epson', 'stok' => 3, 'kondisi' => 'Baik']);
        Alat::create(['id_kategori' => $fotografi->id_kategori, 'nama_alat' => 'Kamera Canon EOS', 'stok' => 2, 'kondisi' => 'Baik']);
        Alat::create(['id_kategori' => $fotografi->id_kategori, 'nama_alat' => 'Tripod Manfrotto', 'stok' => 4, 'kondisi' => 'Rusak Ringan']);
        Alat::create(['id_kategori' => $audio->id_kategori, 'nama_alat' => 'Mikrofon Shure', 'stok' => 6, 'kondisi' => 'Baik']);
        Alat::create(['id_kategori' => $audio->id_kategori, 'nama_alat' => 'Speaker JBL', 'stok' => 2, 'kondisi' => 'Baik']);
        Alat::create(['id_kategori' => $alatUkur->id_kategori, 'nama_alat' => 'Multimeter Digital', 'stok' => 8, 'kondisi' => 'Baik']);
        Alat::create(['id_kategori' => $alatUkur->id_kategori, 'nama_alat' => 'Oscilloscope Rigol', 'stok' => 3, 'kondisi' => 'Baik']);
    }
}
