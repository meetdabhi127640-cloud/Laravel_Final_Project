<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $patient = Auth::user()->patient;

        $query = Prescription::with(['doctor.user', 'medicines', 'followUp'])
            ->where('patient_id', $patient->id);

        if ($request->filled('date')) {
            $query->whereDate('prescription_date', $request->date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('diagnosis_notes', 'like', "%{$search}%")
                  ->orWhereHas('doctor', function ($dq) use ($search) {
                      $dq->where('specialization', 'like', "%{$search}%")
                         ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
                  })
                  ->orWhereHas('medicines', function ($mq) use ($search) {
                      $mq->where('medicine_name', 'like', "%{$search}%");
                  });
            });
        }

        $prescriptions = $query->latest('prescription_date')->get();

        return view('patient.prescriptions.index', compact('prescriptions'));
    }

    public function show($id)
    {
        $patient = Auth::user()->patient;

        // IDOR protection: strictly belongs to logged-in patient
        $prescription = Prescription::with([
            'patient.user',
            'doctor.user',
            'medicines',
            'appointment',
            'followUp'
        ])->where('patient_id', $patient->id)->findOrFail($id);

        return view('patient.prescriptions.show', compact('prescription'));
    }

    public function print($id)
    {
        $patient = Auth::user()->patient;

        $prescription = Prescription::with([
            'patient.user',
            'doctor.user',
            'medicines',
            'appointment',
            'followUp'
        ])->where('patient_id', $patient->id)->findOrFail($id);

        return view('prescriptions.print', compact('prescription'));
    }

    public function history()
    {
        $patient = Auth::user()->patient;

        $prescriptions = Prescription::with(['doctor.user', 'medicines', 'followUp'])
            ->where('patient_id', $patient->id)
            ->orderBy('prescription_date', 'desc')
            ->get();

        return view('patient.prescriptions.history', compact('prescriptions'));
    }
}
