<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'patient_reference',
        'full_name',
        'date_of_birth',
        'gender',
        'address',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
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

    public static function generateReference(): string
    {
        $year = date('Y');
        $lastPatient = self::latest('id')->first();
        $nextNumber = $lastPatient ? ($lastPatient->id + 1) : 1;
        return 'PAT-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
