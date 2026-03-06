<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('peminjaman')->insert([
            [
                'barang_id' => 1,
                'nama_peminjam' => 'Andi Saputra',
                'kelas' => 'XII RPL 1',
                'kontak' => '08123456789',
                'tanggal_pinjam' => Carbon::now()->subDays(2),
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
                'keterangan' => 'Untuk praktik jaringan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
