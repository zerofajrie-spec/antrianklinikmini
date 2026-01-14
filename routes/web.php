<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QueueController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Middleware 'auth' memastikan hanya pengguna yang login bisa mengakses fitur ini
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Utama: Dibedakan di Controller berdasarkan Role
    Route::get('/dashboard', [QueueController::class, 'index'])->name('dashboard');

    // --- FITUR ANTRIAN PASIEN ---
    Route::get('/queues', [QueueController::class, 'index'])->name('queues.index');
    Route::get('/queues/create', [QueueController::class, 'create'])->name('queues.create'); // Form pendaftaran
    Route::post('/queues', [QueueController::class, 'store'])->name('queues.store'); // Simpan pendaftaran
    Route::patch('/queues/{id}/cancel', [QueueController::class, 'cancel'])->name('queues.cancel'); // Batal antrian

    // --- FITUR KHUSUS ADMIN (Manajemen Klinik) ---
    // Menggunakan Gate 'admin-only' sesuai ketentuan UAS
    Route::middleware(['can:admin-only'])->prefix('admin')->name('admin.')->group(function () {
        // Panggil pasien berikutnya
        Route::post('/queues/call-next/{doctor_id}', [QueueController::class, 'callNext'])->name('queues.callNext');
        
        // Simpan data Poli dan Dokter baru melalui UI
        Route::post('/polis', [QueueController::class, 'storePoli'])->name('polis.store');
        Route::post('/doctors', [QueueController::class, 'storeDoctor'])->name('doctors.store');
    });

    // --- FITUR PROFILE (Bawaan Breeze) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';