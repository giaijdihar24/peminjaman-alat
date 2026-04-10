<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // SQLite tidak support ALTER COLUMN enum, jadi kita pakai workaround
        // Ubah kolom status jadi string dulu, lalu validasi di aplikasi
        DB::statement('PRAGMA foreign_keys=off');
        DB::statement("CREATE TABLE peminjaman_new (
            id_peminjaman INTEGER PRIMARY KEY AUTOINCREMENT,
            id_user INTEGER NOT NULL,
            id_alat INTEGER NOT NULL,
            jumlah INTEGER DEFAULT 1,
            tgl_pinjam DATE NOT NULL,
            tgl_kembali DATE NOT NULL,
            status VARCHAR(20) DEFAULT 'menunggu',
            created_at DATETIME,
            updated_at DATETIME,
            FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
            FOREIGN KEY (id_alat) REFERENCES alat(id_alat) ON DELETE CASCADE
        )");
        DB::statement('INSERT INTO peminjaman_new SELECT * FROM peminjaman');
        DB::statement('DROP TABLE peminjaman');
        DB::statement('ALTER TABLE peminjaman_new RENAME TO peminjaman');
        DB::statement('PRAGMA foreign_keys=on');
    }

    public function down(): void {}
};
