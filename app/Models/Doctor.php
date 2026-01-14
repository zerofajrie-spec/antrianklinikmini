<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = ['poli_id', 'name', 'schedule_day', 'start_time', 'end_time'];

    // Relasi: Dokter belongsTo Poli 
    public function poli()
    {
        return $this->belongsTo(Poli::class);
    }

    // Relasi: Dokter hasMany Queue (Antrian) 
    public function queues()
    {
        return $this->hasMany(Queue::class);
    }
}