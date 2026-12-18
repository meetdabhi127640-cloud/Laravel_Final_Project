<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $doctor = Auth::user()->doctor;

        $patientIds = Appointment::where('doctor_id', $doctor->id)
            ->pluck('patient_id')
            ->merge(Prescription::where('doctor_id', $doctor->id)->pluck('patient_id'))
            ->unique();

        $query = Patient::with(['user', 'appointments' => function ($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id);
        }, 'prescriptions' => function ($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id);
        }])->whereIn('id', $patientIds);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('patient_reference', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('phone', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $patients = $query->paginate(10)->withQueryString();

        return view('doctor.patients.index', compact('patients'));
    }

    public function show($id)
    {
        $doctor = Auth::user()->doctor;

        // Security check: ensure doctor is authorized to view this patient
        $isAssigned = Appointment::where('doctor_id', $doctor->id)->where('patient_id', $id)->exists()
            || Prescription::where('doctor_id', $doctor->id)->where('patient_id', $id)->exists();

        if (!$isAssigned) {
            abort(403, 'Unauthorized access to this patient record.');
        }

        $patient = Patient::with([
            'user',
            'appointments' => fn($q) => $q->where('doctor_id', $doctor->id)->latest(),
            'prescriptions' => fn($q) => $q->where('doctor_id', $doctor->id)->with('medicines')->latest(),
            'followUps' => fn($q) => $q->where('doctor_id', $doctor->id)->latest(),
        ])->findOrFail($id);

        return view('doctor.patients.show', compact('patient'));
    }
}
