<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\FollowUp;
use App\Models\Notification;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionMedicine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $doctor = Auth::user()->doctor;

        $query = Prescription::with(['patient.user', 'medicines', 'followUp'])
            ->where('doctor_id', $doctor->id);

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
                  ->orWhereHas('medicines', function ($mq) use ($search) {
                      $mq->where('medicine_name', 'like', "%{$search}%");
                  });
            });
        }

        $prescriptions = $query->latest('prescription_date')->paginate(10)->withQueryString();

        return view('doctor.prescriptions.index', compact('prescriptions'));
    }

    public function create(Request $request)
    {
        $doctor = Auth::user()->doctor;

        // Optional preselection from appointment or patient
        $selectedAppointment = null;
        $selectedPatient = null;

        if ($request->filled('appointment_id')) {
            $selectedAppointment = Appointment::with('patient')->where('doctor_id', $doctor->id)->find($request->appointment_id);
            if ($selectedAppointment) {
                $selectedPatient = $selectedAppointment->patient;
            }
        } elseif ($request->filled('patient_id')) {
            $selectedPatient = Patient::find($request->patient_id);
        }

        // List of all active patients for selection
        $patients = Patient::select('id', 'full_name', 'patient_reference')->get();

        // Doctor's completed or accepted appointments for linking
        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->whereIn('status', ['accepted', 'completed'])
            ->latest('appointment_date')
            ->get();

        return view('doctor.prescriptions.create', compact('doctor', 'patients', 'appointments', 'selectedAppointment', 'selectedPatient'));
    }

    public function store(Request $request)
    {
        $doctor = Auth::user()->doctor;

        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'appointment_id' => ['nullable', 'exists:appointments,id'],
            'prescription_date' => ['required', 'date'],
            'diagnosis_notes' => ['required', 'string', 'min:3'],
            'follow_up_date' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value && $request->prescription_date && Carbon::parse($value)->lt(Carbon::parse($request->prescription_date))) {
                        $fail('The follow-up date must not be earlier than the prescription date.');
                    }
                },
            ],
            // Medicines Repeater Array
            'medicines' => ['required', 'array', 'min:1'],
            'medicines.*.medicine_name' => ['required', 'string', 'max:255'],
            'medicines.*.dosage' => ['required', 'string', 'max:100'],
            'medicines.*.frequency' => ['required', 'string', 'max:100'],
            'medicines.*.duration' => ['required', 'string', 'max:100'],
            'medicines.*.instructions' => ['nullable', 'string', 'max:500'],
        ], [
            'medicines.required' => 'Please add at least one medication to the prescription.',
            'medicines.*.medicine_name.required' => 'Each medication must have a name.',
            'medicines.*.dosage.required' => 'Dosage is required for all medications.',
            'medicines.*.frequency.required' => 'Frequency is required (e.g. 1-0-1).',
            'medicines.*.duration.required' => 'Duration is required (e.g. 5 days).',
        ]);

        DB::beginTransaction();
        try {
            // 1. Create Prescription
            $prescription = Prescription::create([
                'patient_id' => $validated['patient_id'],
                'doctor_id' => $doctor->id,
                'appointment_id' => $validated['appointment_id'] ?? null,
                'prescription_date' => $validated['prescription_date'],
                'diagnosis_notes' => $validated['diagnosis_notes'],
                'follow_up_date' => $validated['follow_up_date'] ?? null,
            ]);

            // 2. Insert Prescription Medicines
            foreach ($validated['medicines'] as $med) {
                PrescriptionMedicine::create([
                    'prescription_id' => $prescription->id,
                    'medicine_name' => $med['medicine_name'],
                    'dosage' => $med['dosage'],
                    'frequency' => $med['frequency'],
                    'duration' => $med['duration'],
                    'instructions' => $med['instructions'] ?? null,
                ]);
            }

            // 3. Create FollowUp record if follow_up_date is set
            if (!empty($validated['follow_up_date'])) {
                $status = Carbon::parse($validated['follow_up_date'])->isToday() ? 'due_today' : 'upcoming';

                FollowUp::create([
                    'prescription_id' => $prescription->id,
                    'patient_id' => $validated['patient_id'],
                    'doctor_id' => $doctor->id,
                    'follow_up_date' => $validated['follow_up_date'],
                    'status' => $status,
                ]);
            }

            // 4. If linked appointment exists, mark as completed
            if (!empty($validated['appointment_id'])) {
                Appointment::where('id', $validated['appointment_id'])->update(['status' => 'completed']);
            }

            // 5. Notify patient
            $patient = Patient::findOrFail($validated['patient_id']);
            Notification::createNotification(
                $patient->user_id,
                'New Prescription Issued',
                "Dr. {$doctor->user->name} has created a new medical prescription for you (Date: {$prescription->prescription_date->format('M d, Y')}).",
                route('patient.prescriptions.show', $prescription->id)
            );

            ActivityLog::record('Prescription Created', "Dr. {$doctor->user->name} issued prescription {$prescription->getPrescriptionCode()} to patient {$patient->full_name}");

            DB::commit();

            return redirect()->route('doctor.prescriptions.show', $prescription->id)->with('success', "Prescription {$prescription->getPrescriptionCode()} generated successfully!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error generating prescription: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $doctor = Auth::user()->doctor;

        $prescription = Prescription::with([
            'patient.user',
            'doctor.user',
            'medicines',
            'appointment',
            'followUp'
        ])->where('doctor_id', $doctor->id)->findOrFail($id);

        return view('doctor.prescriptions.show', compact('prescription'));
    }

    public function print($id)
    {
        $doctor = Auth::user()->doctor;

        $prescription = Prescription::with([
            'patient.user',
            'doctor.user',
            'medicines',
            'appointment',
            'followUp'
        ])->where('doctor_id', $doctor->id)->findOrFail($id);

        return view('prescriptions.print', compact('prescription'));
    }

    public function edit($id)
    {
        $doctor = Auth::user()->doctor;

        $prescription = Prescription::with(['patient', 'medicines', 'followUp'])
            ->where('doctor_id', $doctor->id)
            ->findOrFail($id);

        $patients = Patient::select('id', 'full_name', 'patient_reference')->get();

        return view('doctor.prescriptions.edit', compact('prescription', 'patients'));
    }

    public function update(Request $request, $id)
    {
        $doctor = Auth::user()->doctor;

        $prescription = Prescription::where('doctor_id', $doctor->id)->findOrFail($id);

        $validated = $request->validate([
            'prescription_date' => ['required', 'date'],
            'diagnosis_notes' => ['required', 'string', 'min:3'],
            'follow_up_date' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value && $request->prescription_date && Carbon::parse($value)->lt(Carbon::parse($request->prescription_date))) {
                        $fail('The follow-up date must not be earlier than the prescription date.');
                    }
                },
            ],
            'medicines' => ['required', 'array', 'min:1'],
            'medicines.*.medicine_name' => ['required', 'string', 'max:255'],
            'medicines.*.dosage' => ['required', 'string', 'max:100'],
            'medicines.*.frequency' => ['required', 'string', 'max:100'],
            'medicines.*.duration' => ['required', 'string', 'max:100'],
            'medicines.*.instructions' => ['nullable', 'string', 'max:500'],
        ]);

        DB::beginTransaction();
        try {
            $prescription->update([
                'prescription_date' => $validated['prescription_date'],
                'diagnosis_notes' => $validated['diagnosis_notes'],
                'follow_up_date' => $validated['follow_up_date'] ?? null,
            ]);

            // Replace medicines
            $prescription->medicines()->delete();
            foreach ($validated['medicines'] as $med) {
                PrescriptionMedicine::create([
                    'prescription_id' => $prescription->id,
                    'medicine_name' => $med['medicine_name'],
                    'dosage' => $med['dosage'],
                    'frequency' => $med['frequency'],
                    'duration' => $med['duration'],
                    'instructions' => $med['instructions'] ?? null,
                ]);
            }

            // Sync follow-up record
            if (!empty($validated['follow_up_date'])) {
                $status = Carbon::parse($validated['follow_up_date'])->isToday() ? 'due_today' : 'upcoming';
                FollowUp::updateOrCreate(
                    ['prescription_id' => $prescription->id],
                    [
                        'patient_id' => $prescription->patient_id,
                        'doctor_id' => $doctor->id,
                        'follow_up_date' => $validated['follow_up_date'],
                        'status' => $status,
                    ]
                );
            } else {
                FollowUp::where('prescription_id', $prescription->id)->delete();
            }

            ActivityLog::record('Prescription Updated', "Dr. {$doctor->user->name} modified prescription {$prescription->getPrescriptionCode()}");

            DB::commit();

            return redirect()->route('doctor.prescriptions.show', $prescription->id)->with('success', 'Prescription updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error updating prescription: ' . $e->getMessage());
        }
    }
}
