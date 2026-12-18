<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Prescription::with(['patient.user', 'doctor.user', 'medicines', 'followUp']);

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('prescription_date', $request->date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('diagnosis_notes', 'like', "%{$search}%")
                  ->orWhereHas('patient', function ($pq) use ($search) {
                      $pq->where('full_name', 'like', "%{$search}%")
                         ->orWhere('patient_reference', 'like', "%{$search}%");
                  })
                  ->orWhereHas('doctor.user', function ($dq) use ($search) {
                      $dq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('medicines', function ($mq) use ($search) {
                      $mq->where('medicine_name', 'like', "%{$search}%");
                  });
            });
        }

        $prescriptions = $query->latest('prescription_date')->paginate(10)->withQueryString();

        $doctors = Doctor::with('user')->where('approval_status', 'approved')->get();
        $patients = Patient::select('id', 'full_name', 'patient_reference')->get();

        return view('admin.prescriptions.index', compact('prescriptions', 'doctors', 'patients'));
    }

    public function show($id)
    {
        $prescription = Prescription::with([
            'patient.user',
            'doctor.user',
            'medicines',
            'appointment',
            'followUp'
        ])->findOrFail($id);

        return view('admin.prescriptions.show', compact('prescription'));
    }

    public function print($id)
    {
        $prescription = Prescription::with([
            'patient.user',
            'doctor.user',
            'medicines',
            'appointment',
            'followUp'
        ])->findOrFail($id);

        return view('prescriptions.print', compact('prescription'));
    }

    public function destroy($id)
    {
        $prescription = Prescription::with(['patient', 'doctor.user'])->findOrFail($id);
        $code = $prescription->getPrescriptionCode();
        $patientName = $prescription->patient->full_name;
        $doctorName = $prescription->doctor->user->name;

        DB::beginTransaction();
        try {
            $prescription->delete();

            ActivityLog::record('Prescription Deleted', "Admin deleted prescription {$code} (Patient: {$patientName}, Doctor: Dr. {$doctorName})");

            DB::commit();

            return redirect()->route('admin.prescriptions.index')->with('success', "Prescription {$code} was successfully removed.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete prescription: ' . $e->getMessage());
        }
    }
}
