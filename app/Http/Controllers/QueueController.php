<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Doctor;
use App\Models\Poli; // Pastikan model Poli di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QueueController extends Controller
{
    /**
     * Menampilkan daftar antrian (Riwayat untuk User / Kendali untuk Admin)
     */
    public function index()
    {
        // Mengambil data dokter untuk dropdown panggil dan manajemen
        $doctors = Doctor::with('poli')->get();

        if (Auth::user()->role === 'admin') {
            // Admin melihat semua antrian HARI INI
            $queues = Queue::with(['user', 'doctor.poli'])
                ->whereDate('visit_date', now()->toDateString())
                ->orderBy('queue_number', 'asc')
                ->get();
        } else {
            // User melihat riwayat antriannya sendiri
            $queues = Queue::where('user_id', Auth::id())
                ->with('doctor.poli')
                ->orderBy('visit_date', 'desc')
                ->get();
        }

        return view('queues.index', compact('queues', 'doctors'));
    }

    /**
     * Menampilkan Form Pendaftaran Antrian untuk Pasien
     */
    public function create()
    {
        $doctors = Doctor::with('poli')->get();
        return view('queues.create', compact('doctors'));
    }

    /**
     * Menyimpan pendaftaran antrian baru (Logic NIM Genap)
     */
    public function store(Request $request)
    {
        // 1. Validasi Input: Keluhan minimal 10 karakter
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'visit_date' => 'required|date|after_or_equal:today',
            'complaint' => 'required|string|min:10', 
        ]);

        $userId = Auth::id();

        // 2. Aturan: Tidak boleh daftar dua kali ke dokter & tanggal yang sama 
        $exists = Queue::where('user_id', $userId)
            ->where('doctor_id', $request->doctor_id)
            ->where('visit_date', $request->visit_date)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah mendaftar di dokter ini pada tanggal tersebut.');
        }

        // 3. Aturan: Maksimal antrian per dokter per hari adalah 20
        $currentCount = Queue::where('doctor_id', $request->doctor_id)
            ->where('visit_date', $request->visit_date)
            ->count();

        if ($currentCount >= 20) {
            return back()->with('error', 'Kuota dokter untuk hari ini sudah penuh (Maks 20).');
        }

        // 4. Nomor antrian otomatis
        $queueNumber = $currentCount + 1;

        Queue::create([
            'user_id' => $userId,
            'doctor_id' => $request->doctor_id,
            'visit_date' => $request->visit_date,
            'complaint' => $request->complaint,
            'queue_number' => $queueNumber,
            'status' => 'WAITING',
        ]);

        return redirect()->route('queues.index')->with('success', 'Pendaftaran berhasil! Nomor antrian: ' . $queueNumber);
    }

    /**
     * Fitur Admin: Menambah Poliklinik Baru
     */
    public function storePoli(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        
        Poli::create($request->all());
        
        return back()->with('success', 'Poliklinik baru berhasil ditambahkan!');
    }

    /**
     * Fitur Admin: Menambah Dokter Baru
     */
    public function storeDoctor(Request $request)
    {
        $request->validate([
            'poli_id' => 'required|exists:polis,id',
            'name' => 'required|string|max:255',
            'schedule_day' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        Doctor::create($request->all());

        return back()->with('success', 'Data dokter berhasil ditambahkan!');
    }

    /**
     * Fitur Admin: Panggil Nomor Antrian Berikutnya
     */
    public function callNext($doctorId)
    {
        $next = Queue::where('doctor_id', $doctorId)
            ->where('visit_date', now()->toDateString())
            ->where('status', 'WAITING')
            ->orderBy('queue_number', 'asc')
            ->first();

        if ($next) {
            $next->update(['status' => 'CALLED']);
            return back()->with('success', 'Memanggil nomor antrian ' . $next->queue_number);
        }

        return back()->with('error', 'Tidak ada pasien dalam daftar tunggu.');
    }

    /**
     * Fitur Admin: Update Status Manual (Waiting/Done/Canceled)
     */
    public function updateStatus(Request $request, $id)
    {
        $queue = Queue::findOrFail($id);
        $queue->update(['status' => $request->status]);
        
        return back()->with('success', 'Status antrian diperbarui.');
    }

    /**
     * Fitur User: Membatalkan antrian
     */
    public function cancel($id)
    {
        $queue = Queue::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ($queue->status !== 'WAITING') {
            return back()->with('error', 'Hanya antrian berstatus WAITING yang bisa dibatalkan.');
        }

        $queue->update(['status' => 'CANCELED']);
        return back()->with('success', 'Antrian berhasil dibatalkan.');
    }
}