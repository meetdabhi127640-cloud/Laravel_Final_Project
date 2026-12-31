<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\FollowUp;
use App\Models\Patient;
use App\Models\Prescription;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            abort(403, 'Doctor profile not found.');
        }

        $today = Carbon::today()->toDateString();

        // Unique assigned patients count
        $patientIds = Appointment::where('doctor_id', $doctor->id)
            ->pluck('patient_id')
            ->merge(Prescription::where('doctor_id', $doctor->id)->pluck('patient_id'))
            ->unique();
        $totalAssignedPatients = $patientIds->count();

        // Cards data
        $todayAppointmentsCount = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $today)
            ->whereIn('status', ['accepted', 'completed'])
            ->count();

        $pendingRequestsCount = Appointment::where('doctor_id', $doctor->id)
            ->where('status', 'pending')
            ->count();

        $acceptedAppointmentsCount = Appointment::where('doctor_id', $doctor->id)
            ->where('status', 'accepted')
            ->count();

        $totalPrescriptionsCount = Prescription::where('doctor_id', $doctor->id)->count();

        $upcomingFollowUpsCount = FollowUp::where('doctor_id', $doctor->id)
            ->where('status', '!=', 'completed')
            ->whereDate('follow_up_date', '>=', $today)
            ->count();

        // Lists
        $todayAppointments = Appointment::with(['patient.user'])
            ->where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $today)
            ->orderBy('appointment_time', 'asc')
            ->get();

        $pendingRequests = Appointment::with(['patient.user'])
            ->where('doctor_id', $doctor->id)
            ->where('status', 'pending')
            ->latest()
            ->take(6)
            ->get();

        $recentPatients = Patient::with('user')
            ->whereIn('id', $patientIds)
            ->latest()
            ->take(6)
            ->get();

        $recentPrescriptions = Prescription::with(['patient', 'medicines'])
            ->where('doctor_id', $doctor->id)
            ->latest('prescription_date')
            ->take(6)
            ->get();

        $upcomingFollowUps = FollowUp::with('patient')
            ->where('doctor_id', $doctor->id)
            ->where('status', '!=', 'completed')
            ->whereDate('follow_up_date', '>=', $today)
            ->orderBy('follow_up_date', 'asc')
            ->take(6)
            ->get();

        // Monthly Prescription Chart (Past 6 Months)
        $months = [];
        $monthlyPrescriptionCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = Carbon::now()->subMonths($i);
            $months[] = $monthDate->format('M Y');
            $year = $monthDate->year;
            $month = $monthDate->month;

            $monthlyPrescriptionCounts[] = Prescription::where('doctor_id', $doctor->id)
                ->whereYear('prescription_date', $year)
                ->whereMonth('prescription_date', $month)
                ->count();
        }

        $categories = Category::active()
            ->withCount('approvedDoctors')
            ->orderBy('name')
            ->get();

        return view('doctor.dashboard', compact(
            'doctor',
            'totalAssignedPatients',
            'todayAppointmentsCount',
            'pendingRequestsCount',
            'acceptedAppointmentsCount',
            'totalPrescriptionsCount',
            'upcomingFollowUpsCount',
            'todayAppointments',
            'pendingRequests',
            'recentPatients',
            'recentPrescriptions',
            'upcomingFollowUps',
            'months',
            'monthlyPrescriptionCounts',
            'categories'
        ));
    }
}
