<?php

namespace Database\Seeders; // note login saya

use App\Models\Armada;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // admin, bisa semua
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // petugas, cuma bisa lihat
        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@gmail.com',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
        ]);

        // data awal armada
        Armada::create([
            'jenis_armada' => 'Forklift',
            'nomor_seri' => 'FL-2026-012',
            'kapasitas' => '3 Ton',
            'status' => 'Tersedia',
            'jadwal_rawat' => '2026-10-15',
        ]);
        Armada::create([
            'jenis_armada' => 'Troli',
            'nomor_seri' => 'TR-2026-004',
            'kapasitas' => '500 Kg',
            'status' => 'Digunakan',
            'jadwal_rawat' => '2026-11-20',
        ]);
    }
}
