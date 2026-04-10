<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Custom route model bindings for non-standard primary keys
        Route::bind('alat', fn($value) => Alat::where('id_alat', $value)->firstOrFail());
        Route::bind('peminjaman', fn($value) => Peminjaman::where('id_peminjaman', $value)->firstOrFail());
        Route::bind('pengembalian', fn($value) => Pengembalian::where('id_pengembalian', $value)->firstOrFail());
        Route::bind('pengguna', fn($value) => User::where('id_user', $value)->firstOrFail());
        Route::bind('kategori', fn($value) => \App\Models\Kategori::where('id_kategori', $value)->firstOrFail());
    }
}
