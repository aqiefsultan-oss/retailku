<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;   // <-- Pastikan baris ini ada
use Illuminate\Support\Facades\Hash; // <-- Pastikan baris ini ada

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Lokasi Pusat
        $idLokasi = DB::table('lokasi')->insertGetId([
            'nama' => 'Pusat RetailKu',
            'tipe' => 'Pusat',
            'alamat' => 'Jl. Utama No. 1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Buat Pengguna Admin Default
        DB::table('pengguna')->insert([
            'id_lokasi' => $idLokasi,
            'nama' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('password123'),
            'peran' => 'Admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}