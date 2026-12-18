<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_id',
        'prescription_date',
        'diagnosis_notes',
        'follow_up_date',
    ];

    protected function casts(): array
    {
        return [
            'prescription_date' => 'date',
            'follow_up_date' => 'date',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function medicines()
    {
        return $this->hasMany(PrescriptionMedicine::class);
    }

    public function followUp()
    {
        return $this->hasOne(FollowUp::class);
    }

    public function getPrescriptionCode(): string
    {
        return 'RX-' . $this->created_at->format('Y') . '-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }
}
