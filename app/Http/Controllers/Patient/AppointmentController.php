<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\Doctor;
use App\Models\Notification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $patient = Auth::user()->patient;

        $query = Appointment::with(['doctor.user', 'prescription'])
            ->where('patient_id', $patient->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        }

        $appointments = $query->latest('appointment_date')->latest('appointment_time')->get();

        return view('patient.appointments.index', compact('appointments'));
    }

    public function create(Request $request)
    {
        $categories = Category::active()
            ->withCount('approvedDoctors')
            ->orderBy('name')
            ->get();

        $doctors = Doctor::with(['user', 'category'])
            ->where('approval_status', 'approved')
            ->whereHas('user', fn ($q) => $q->where('status', 'active'))
            ->orderBy('specialization')
            ->get();

        $selectedDoctorId = $request->get('doctor_id');
        $selectedCategoryId = $request->get('category_id');

        if (!$selectedCategoryId && $selectedDoctorId) {
            $selectedCategoryId = $doctors->firstWhere('id', (int) $selectedDoctorId)?->category_id;
        }

        return view('patient.appointments.create', compact('categories', 'doctors', 'selectedCategoryId', 'selectedDoctorId'));
    }

    public function store(Request $request)
    {
        $patient = Auth::user()->patient;

        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'string'],
            'reason' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'appointment_date.after_or_equal' => 'Appointments cannot be scheduled on past dates.',
        ]);

        $doctor = Doctor::with('user')
            ->where('approval_status', 'approved')
            ->whereHas('user', fn ($q) => $q->where('status', 'active'))
            ->findOrFail($validated['doctor_id']);

        // Prevent duplicate appointment for same doctor at same date and time
        $existing = Appointment::where('doctor_id', $validated['doctor_id'])
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->whereIn('status', ['pending', 'accepted'])
            ->exists();

        if ($existing) {
            return back()->withInput()->with('error', 'Dr. is already booked for ' . $validated['appointment_time'] . ' on ' . $validated['appointment_date'] . '. Please choose another time slot.');
        }

        DB::beginTransaction();
        try {
            $appointment = Appointment::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'category_id' => $validated['category_id'] ?? $doctor->category_id,
                'appointment_date' => $validated['appointment_date'],
                'appointment_time' => $validated['appointment_time'],
                'reason' => $validated['reason'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
            ]);

            // Notify Doctor
            Notification::createNotification(
                $doctor->user_id,
                'New Appointment Request',
                "Patient {$patient->full_name} ({$patient->patient_reference}) requested an appointment on {$appointment->appointment_date->format('M d, Y')} at {$appointment->appointment_time}.",
                route('doctor.appointments.requests')
            );

            // Notify Admin
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                Notification::createNotification(
                    $admin->id,
                    'New Appointment Booking',
                    "Patient {$patient->full_name} booked with Dr. {$doctor->user->name} for {$appointment->appointment_date->format('M d, Y')}.",
                    route('admin.appointments.show', $appointment->id)
                );
            }

            ActivityLog::record('Appointment Booked', "Patient {$patient->full_name} booked appointment #{$appointment->id} with Dr. {$doctor->user->name}");

            DB::commit();

            return redirect()->route('patient.appointments.index')->with('success', 'Your appointment request has been submitted to Dr. ' . $doctor->user->name . '. You will receive a notification once accepted.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to submit appointment request: ' . $e->getMessage());
        }
    }

    public function cancel($id)
    {
        $patient = Auth::user()->patient;

        $appointment = Appointment::with(['doctor.user'])
            ->where('patient_id', $patient->id)
            ->findOrFail($id);

        if (!in_array($appointment->status, ['pending', 'accepted'])) {
            return back()->with('error', 'This appointment cannot be cancelled.');
        }

        $appointment->update([
            'status' => 'cancelled',
            'rejection_reason' => 'Cancelled by patient.',
        ]);

        // Notify Doctor
        Notification::createNotification(
            $appointment->doctor->user_id,
            'Appointment Cancelled by Patient',
            "Patient {$patient->full_name} has cancelled their appointment scheduled for {$appointment->appointment_date->format('M d, Y')} at {$appointment->appointment_time}.",
            route('doctor.appointments.my')
        );

        ActivityLog::record('Appointment Cancelled', "Patient {$patient->full_name} cancelled appointment #{$appointment->id}");

        return back()->with('success', 'Your appointment has been cancelled.');
    }
}
