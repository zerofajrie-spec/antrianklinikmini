<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk tabel antrian.
     */
    public function up(): void
    {
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            // Relasi ke User (Pasien yang mendaftar) [cite: 51, 52]
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Relasi ke Dokter yang dipilih [cite: 53]
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            
            // Tanggal kunjungan yang dipilih user [cite: 54]
            $table->date('visit_date');
            
            // Keluhan singkat (Wajib divalidasi minimal 10 karakter nanti) [cite: 56]
            $table->text('complaint');
            
            // Nomor antrian otomatis (Mulai dari 1 per dokter per tanggal) 
            $table->integer('queue_number');
            
            // Status antrian (Default: WAITING) 
            $table->enum('status', ['WAITING', 'CALLED', 'DONE', 'CANCELED'])->default('WAITING');
            
            $table->timestamps();

            /** * ATURAN: Tidak boleh mendaftar dua kali ke dokter yang sama di tanggal yang sama.
             * Constraint unik ini membantu menjaga integritas data di level database.
             */
            $table->unique(['user_id', 'doctor_id', 'visit_date'], 'unique_patient_registration');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};