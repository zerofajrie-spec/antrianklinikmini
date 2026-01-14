<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin [cite: 79]
        User::create([
            'name' => 'Admin Klinik',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin', // Pastikan kolom role sudah ada di migrasi
        ]);

        // Membuat akun User/Pasien [cite: 80]
        User::create([
            'name' => 'User Pasien',
            'email' => 'user@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}