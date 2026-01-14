<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /**
         * Memanggil Seeder yang telah dibuat sebelumnya.
         * Urutan: UserSeeder (Akun), lalu ClinicSeeder (Poli & Dokter).
         */
        $this->call([
            UserSeeder::class,
            ClinicSeeder::class,
        ]);
    }
}