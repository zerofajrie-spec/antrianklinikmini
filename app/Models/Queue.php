<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    // Mass assignment untuk kolom-kolom wajib [cite: 52]
    protected $fillable = [
        'user_id', 
        'doctor_id', 
        'visit_date', 
        'complaint', 
        'queue_number', 
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}