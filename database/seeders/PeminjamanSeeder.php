<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peminjaman;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
{
    // Masih dipinjam
    Peminjaman::create([
        'siswa_id' => 1,
        'buku_id' => 1,
        'tanggal_pinjam' => now()->subDays(3),
        'status' => 'dipinjam'
    ]);

    // Sudah dikembalikan
    Peminjaman::create([
        'siswa_id' => 2,
        'buku_id' => 2,
        'tanggal_pinjam' => now()->subDays(7),
        'tanggal_kembali' => now()->subDays(1),
        'status' => 'dikembalikan'
    ]);
}

}

