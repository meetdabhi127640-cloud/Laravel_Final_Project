<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'category_id',
        'appointment_date',
        'appointment_time',
        'reason',
        'notes',
        'rejection_reason',
        'status', // 'pending', 'accepted', 'rejected', 'completed', 'cancelled'
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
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

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function prescription()
    {
        return $this->hasOne(Prescription::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => '<span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Pending</span>',
            'accepted' => '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Accepted</span>',
            'rejected' => '<span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Rejected</span>',
            'completed' => '<span class="badge bg-primary"><i class="bi bi-check2-all me-1"></i>Completed</span>',
            'cancelled' => '<span class="badge bg-secondary"><i class="bi bi-slash-circle me-1"></i>Cancelled</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>',
        };
    }
}
