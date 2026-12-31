<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\Doctor;
use App\Models\Notification;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['patient.user', 'doctor.user', 'category']);

        if ($request->filled('category_id')) {
            $categoryId = $request->category_id;
            $query->where(function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId)
                  ->orWhereHas('doctor', fn ($dq) => $dq->where('category_id', $categoryId));
            });
        }

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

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
                  })
                  ->orWhereHas('doctor.user', function ($dq) use ($search) {
                      $dq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $appointments = $query->latest('appointment_date')->latest('appointment_time')->get();

        $categories = Category::orderBy('name')->get();
        $doctors = Doctor::with('user')->where('approval_status', 'approved')->get();
        $patients = Patient::select('id', 'full_name', 'patient_reference')->get();

        return view('admin.appointments.index', compact('appointments', 'categories', 'doctors', 'patients'));
    }

    public function show($id)
    {
        $appointment = Appointment::with([
            'patient.user',
            'doctor.user',
            'prescription.medicines'
        ])->findOrFail($id);

        return view('admin.appointments.show', compact('appointment'));
    }

    public function cancel(Request $request, $id)
    {
        $appointment = Appointment::with(['patient.user', 'doctor.user'])->findOrFail($id);
        $reason = $request->input('reason', 'Cancelled by administrator.');

        $appointment->update([
            'status' => 'cancelled',
            'rejection_reason' => $reason,
        ]);

        // Notify patient and doctor
        Notification::createNotification(
            $appointment->patient->user_id,
            'Appointment Cancelled by Admin',
            "Your appointment scheduled for {$appointment->appointment_date->format('M d, Y')} at {$appointment->appointment_time} with Dr. {$appointment->doctor->user->name} was cancelled. Reason: {$reason}",
            route('patient.appointments.index')
        );

        Notification::createNotification(
            $appointment->doctor->user_id,
            'Appointment Cancelled by Admin',
            "Appointment with {$appointment->patient->full_name} for {$appointment->appointment_date->format('M d, Y')} at {$appointment->appointment_time} was cancelled by administrator.",
            route('doctor.appointments.my')
        );

        ActivityLog::record('Appointment Cancelled', "Admin cancelled appointment #{$appointment->id} between {$appointment->patient->full_name} and Dr. {$appointment->doctor->user->name}");

        return back()->with('success', 'Appointment cancelled successfully.');
    }

    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $idNum = $appointment->id;
        $appointment->delete();

        ActivityLog::record('Appointment Deleted', "Admin deleted appointment record #{$idNum}");

        return redirect()->route('admin.appointments.index')->with('success', "Appointment #{$idNum} record deleted.");
    }
}
