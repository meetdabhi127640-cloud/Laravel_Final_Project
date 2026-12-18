<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    // View Pending Appointment Requests
    public function requests(Request $request)
    {
        $doctor = Auth::user()->doctor;

        $requests = Appointment::with(['patient.user'])
            ->where('doctor_id', $doctor->id)
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('doctor.appointments.requests', compact('requests'));
    }

    // View Accepted & Past Appointments
    public function myAppointments(Request $request)
    {
        $doctor = Auth::user()->doctor;
        $today = Carbon::today()->toDateString();

        $query = Appointment::with(['patient.user', 'prescription'])
            ->where('doctor_id', $doctor->id)
            ->where('status', '!=', 'pending');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "%{$search}%")
                  ->orWhereHas('patient', function ($pq) use ($search) {
                      $pq->where('full_name', 'like', "%{$search}%")
                         ->orWhere('patient_reference', 'like', "%{$search}%");
                  });
            });
        }

        $appointments = $query->latest('appointment_date')->latest('appointment_time')->paginate(12)->withQueryString();

        return view('doctor.appointments.my', compact('appointments'));
    }

    // Accept Appointment
    public function accept($id)
    {
        $doctor = Auth::user()->doctor;
        $appointment = Appointment::with('patient.user')
            ->where('doctor_id', $doctor->id)
            ->findOrFail($id);

        $appointment->update(['status' => 'accepted']);

        // Notify patient
        Notification::createNotification(
            $appointment->patient->user_id,
            'Appointment Confirmed!',
            "Dr. {$doctor->user->name} has confirmed your appointment for {$appointment->appointment_date->format('M d, Y')} at {$appointment->appointment_time}.",
            route('patient.appointments.index')
        );

        ActivityLog::record('Appointment Accepted', "Dr. {$doctor->user->name} accepted appointment #{$appointment->id} for {$appointment->patient->full_name}");

        return back()->with('success', "Appointment with {$appointment->patient->full_name} accepted.");
    }

    // Reject Appointment
    public function reject(Request $request, $id)
    {
        $doctor = Auth::user()->doctor;
        $appointment = Appointment::with('patient.user')
            ->where('doctor_id', $doctor->id)
            ->findOrFail($id);

        $reason = $request->input('reason', 'Doctor unavailable at requested time.');

        $appointment->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
        ]);

        // Notify patient
        Notification::createNotification(
            $appointment->patient->user_id,
            'Appointment Request Declined',
            "Your appointment request for {$appointment->appointment_date->format('M d, Y')} at {$appointment->appointment_time} was declined by Dr. {$doctor->user->name}. Reason: {$reason}",
            route('patient.appointments.index')
        );

        ActivityLog::record('Appointment Rejected', "Dr. {$doctor->user->name} declined appointment #{$appointment->id}. Reason: {$reason}");

        return back()->with('success', "Appointment request has been declined.");
    }

    // Mark as Completed
    public function complete($id)
    {
        $doctor = Auth::user()->doctor;
        $appointment = Appointment::where('doctor_id', $doctor->id)->findOrFail($id);

        $appointment->update(['status' => 'completed']);

        ActivityLog::record('Appointment Completed', "Dr. {$doctor->user->name} marked consultation #{$appointment->id} as completed.");

        return back()->with('success', 'Consultation marked as completed. You can now issue a prescription.');
    }
}
