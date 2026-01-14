<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Poli;
use App\Models\Doctor;

class ClinicSeeder extends Seeder
{
    /**
     * Menjalankan Seeder Data Klinik.
     * Mencakup data Poliklinik dan Dokter untuk sistem antrian.
     */
    public function run(): void
    {
        // 1. Menyiapkan Data Poliklinik
        $poliUmum = Poli::firstOrCreate(['name' => 'Poli Umum']);
        $poliGigi = Poli::firstOrCreate(['name' => 'Poli Gigi']);
        $poliAnak = Poli::firstOrCreate(['name' => 'Poli Anak']);
        $poliMata = Poli::firstOrCreate(['name' => 'Poli Mata']);

        // 2. Menyiapkan Data Dokter untuk masing-masing Poli
        
        // Dokter di Poli Umum
        Doctor::firstOrCreate(
            ['name' => 'dr. Andi Pratama'],
            [
                'poli_id' => $poliUmum->id,
                'schedule_day' => 'Senin - Jumat',
                'start_time' => '08:00',
                'end_time' => '15:00',
            ]
        );

        // Dokter di Poli Gigi
        Doctor::firstOrCreate(
            ['name' => 'drg. Siti Aminah'],
            [
                'poli_id' => $poliGigi->id,
                'schedule_day' => 'Senin - Kamis',
                'start_time' => '09:00',
                'end_time' => '13:00',
            ]
        );

        // Dokter di Poli Anak
        Doctor::firstOrCreate(
            ['name' => 'dr. Budi Santoso, Sp.A'],
            [
                'poli_id' => $poliAnak->id,
                'schedule_day' => 'Selasa & Jumat',
                'start_time' => '10:00',
                'end_time' => '14:00',
            ]
        );

        // Dokter di Poli Mata
        Doctor::firstOrCreate(
            ['name' => 'dr. Rina Wijaya, Sp.M'],
            [
                'poli_id' => $poliMata->id,
                'schedule_day' => 'Rabu - Sabtu',
                'start_time' => '08:00',
                'end_time' => '12:00',
            ]
        );
    }
}