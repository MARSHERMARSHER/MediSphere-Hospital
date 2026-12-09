<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'doctor_id',
        'patient_id',
        'appointment_date',
        'appointment_time',
        'status',
    ];

    // Appointment belongs to Doctor
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    // Appointment belongs to Patient
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}