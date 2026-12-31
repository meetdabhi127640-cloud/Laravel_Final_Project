<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'qualification',
        'specialization',
        'department',
        'medical_registration_number',
        'years_of_experience',
        'approval_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class)->latest();
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class)->latest();
    }

    public function followUps()
    {
        return $this->hasMany(FollowUp::class)->orderBy('follow_up_date', 'asc');
    }

    public function isApproved(): bool
    {
        return $this->approval_status === 'approved' && $this->user?->status === 'active';
    }
}
