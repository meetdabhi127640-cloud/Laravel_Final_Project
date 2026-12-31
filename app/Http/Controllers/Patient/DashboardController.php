<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Prescription;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $patient = Auth::user()->patient;

        if (!$patient) {
            abort(403, 'Patient profile record not found.');
        }

        $today = Carbon::today()->toDateString();

        // Cards data
        $totalAppointments = Appointment::where('patient_id', $patient->id)->count();
        $pendingAppointments = Appointment::where('patient_id', $patient->id)->where('status', 'pending')->count();
        $upcomingAppointments = Appointment::where('patient_id', $patient->id)
            ->where('status', 'accepted')
            ->whereDate('appointment_date', '>=', $today)
            ->count();
        $totalPrescriptions = Prescription::where('patient_id', $patient->id)->count();
        $upcomingFollowUps = FollowUp::where('patient_id', $patient->id)
            ->where('status', '!=', 'completed')
            ->whereDate('follow_up_date', '>=', $today)
            ->count();

        // Sections data
        $pendingRequests = Appointment::with('doctor.user')
            ->where('patient_id', $patient->id)
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $upcomingAppointmentsList = Appointment::with('doctor.user')
            ->where('patient_id', $patient->id)
            ->where('status', 'accepted')
            ->whereDate('appointment_date', '>=', $today)
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->take(5)
            ->get();

        $recentPrescriptions = Prescription::with(['doctor.user', 'medicines'])
            ->where('patient_id', $patient->id)
            ->latest('prescription_date')
            ->take(5)
            ->get();

        $followUpSchedule = FollowUp::with('doctor.user')
            ->where('patient_id', $patient->id)
            ->orderBy('follow_up_date', 'asc')
            ->take(5)
            ->get();

        $recentNotifications = Auth::user()->notifications()->take(5)->get();

        $topDoctors = Doctor::with(['user', 'category'])
            ->where('approval_status', 'approved')
            ->whereHas('user', fn ($q) => $q->where('status', 'active'))
            ->take(4)
            ->get();

        $categories = Category::active()
            ->withCount('approvedDoctors')
            ->orderBy('name')
            ->get();

        return view('patient.dashboard', compact(
            'patient',
            'totalAppointments',
            'pendingAppointments',
            'upcomingAppointments',
            'totalPrescriptions',
            'upcomingFollowUps',
            'pendingRequests',
            'upcomingAppointmentsList',
            'recentPrescriptions',
            'followUpSchedule',
            'recentNotifications',
            'topDoctors',
            'categories'
        ));
    }
}
