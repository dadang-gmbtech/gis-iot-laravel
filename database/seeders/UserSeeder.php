<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun Admin
        User::updateOrCreate(['email' => 'admin@gis.com'], [
            'name' => 'Administrator',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Buat akun User Biasa
        User::updateOrCreate(['email' => 'user@gis.com'], [
            'name' => 'Pengguna Biasa',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }
}
