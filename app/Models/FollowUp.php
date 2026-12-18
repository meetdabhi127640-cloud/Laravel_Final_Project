<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    use HasFactory;

    protected $fillable = [
        'prescription_id',
        'patient_id',
        'doctor_id',
        'follow_up_date',
        'status',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'follow_up_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function getEffectiveStatusAttribute(): string
    {
        if ($this->status === 'completed') {
            return 'completed';
        }

        $date = Carbon::parse($this->follow_up_date)->startOfDay();
        $today = Carbon::today();

        if ($date->equalTo($today)) {
            return 'due_today';
        } elseif ($date->lessThan($today)) {
            return 'overdue';
        } else {
            return 'upcoming';
        }
    }

    public function getStatusBadgeAttribute(): string
    {
        $status = $this->effective_status;
        return match ($status) {
            'completed' => '<span class="badge bg-success"><i class="bi bi-check2-circle me-1"></i>Completed</span>',
            'due_today' => '<span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle me-1"></i>Due Today</span>',
            'overdue' => '<span class="badge bg-danger"><i class="bi bi-clock-history me-1"></i>Overdue</span>',
            default => '<span class="badge bg-info text-dark"><i class="bi bi-calendar-event me-1"></i>Upcoming</span>',
        };
    }
}
