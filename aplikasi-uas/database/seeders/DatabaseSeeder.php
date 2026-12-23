<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Manajer
        Pengguna::create([
            'id'            => 'USR-MGR01',
            'nama'          => 'Manajer Rainbow',
            'nomer_telepon' => '0812345678',
            'password'      => Hash::make('123456'),
            'role'          => 'manajer',
        ]);

        // Akun Kasir
        Pengguna::create([
            'id'            => 'USR-KSR01',
            'nama'          => 'Kasir Rainbow',
            'nomer_telepon' => '0823456789',
            'password'      => Hash::make('123456'),
            'role'          => 'kasir',
        ]);

        // Akun Pelanggan
        Pengguna::create([
            'id'            => 'USR-PLG01',
            'nama'          => 'Pelanggan Contoh',
            'nomer_telepon' => '0834567890',
            'password'      => Hash::make('123456'),
            'role'          => 'pelanggan',
        ]);
    }
}