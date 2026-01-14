<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    // Tabel Poli [cite: 49]
    Schema::create('polis', function (Blueprint $table) {
        $table->id();
        $table->string('name'); 
        $table->timestamps();
    });

    // Tabel Dokter 
    Schema::create('doctors', function (Blueprint $table) {
        $table->id();
        $table->foreignId('poli_id')->constrained('polis')->onDelete('cascade'); // Relasi Eloquent [cite: 13, 91]
        $table->string('name');
        $table->string('schedule_day');
        $table->time('start_time');
        $table->time('end_time');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinics_tables');
    }
};
