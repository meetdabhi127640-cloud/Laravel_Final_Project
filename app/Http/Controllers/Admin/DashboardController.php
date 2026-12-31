<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();

        // Dashboard Metric Cards from real MySQL queries
        $totalPatients = Patient::count();
        $totalDoctors = Doctor::where('approval_status', 'approved')->count();
        $totalCategories = Category::where('is_active', true)->count();
        $pendingDoctorApprovals = Doctor::where('approval_status', 'pending')->count();
        $totalAppointments = Appointment::count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $totalPrescriptions = Prescription::count();
        $todayAppointments = Appointment::whereDate('appointment_date', $today)->count();
        $upcomingFollowUps = FollowUp::where('status', '!=', 'completed')
            ->whereDate('follow_up_date', '>=', $today)
            ->count();

        // Recent Data Lists
        $recentAppointments = Appointment::with(['patient', 'doctor.user'])
            ->latest()
            ->take(6)
            ->get();

        $recentPrescriptions = Prescription::with(['patient', 'doctor.user', 'medicines'])
            ->latest()
            ->take(6)
            ->get();

        $pendingDoctors = Doctor::with('user')
            ->where('approval_status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(8)
            ->get();

        // Chart 1: Monthly Appointments (Last 6 Months)
        $months = [];
        $appointmentMonthlyData = [];
        $prescriptionMonthlyData = [];
        $patientMonthlyData = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthDate = Carbon::now()->subMonths($i);
            $monthKey = $monthDate->format('M Y');
            $year = $monthDate->year;
            $month = $monthDate->month;

            $months[] = $monthKey;

            $appointmentMonthlyData[] = Appointment::whereYear('appointment_date', $year)
                ->whereMonth('appointment_date', $month)
                ->count();

            $prescriptionMonthlyData[] = Prescription::whereYear('prescription_date', $year)
                ->whereMonth('prescription_date', $month)
                ->count();

            $patientMonthlyData[] = Patient::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count();
        }

        // Chart 2: Doctor Department Distribution
        $doctorDepartments = Doctor::where('approval_status', 'approved')
            ->select('department', DB::raw('count(*) as total'))
            ->groupBy('department')
            ->get();

        // Chart 3: Appointment Status Distribution
        $appointmentStatusCounts = Appointment::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $categoriesOverview = Category::withCount('approvedDoctors')
            ->orderBy('name')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalPatients',
            'totalDoctors',
            'totalCategories',
            'pendingDoctorApprovals',
            'totalAppointments',
            'pendingAppointments',
            'totalPrescriptions',
            'todayAppointments',
            'upcomingFollowUps',
            'recentAppointments',
            'recentPrescriptions',
            'pendingDoctors',
            'recentActivities',
            'months',
            'appointmentMonthlyData',
            'prescriptionMonthlyData',
            'patientMonthlyData',
            'doctorDepartments',
            'appointmentStatusCounts',
            'categoriesOverview'
        ));
    }
}
