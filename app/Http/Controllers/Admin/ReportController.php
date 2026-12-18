<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionMedicine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : Carbon::now()->subMonths(6)->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfDay();

        // Summary metrics
        $totalPatients = Patient::whereBetween('created_at', [$startDate, $endDate])->count();
        $totalDoctors = Doctor::where('approval_status', 'approved')->count();
        $totalAppointments = Appointment::whereBetween('appointment_date', [$startDate->toDateString(), $endDate->toDateString()])->count();
        $totalPrescriptions = Prescription::whereBetween('prescription_date', [$startDate->toDateString(), $endDate->toDateString()])->count();

        // 1. Monthly Trends (Appointments & Prescriptions)
        $months = [];
        $monthlyAppointments = [];
        $monthlyPrescriptions = [];

        $periodCursor = clone $startDate;
        while ($periodCursor->lte($endDate)) {
            $mLabel = $periodCursor->format('M Y');
            $year = $periodCursor->year;
            $month = $periodCursor->month;

            $months[] = $mLabel;

            $monthlyAppointments[] = Appointment::whereYear('appointment_date', $year)
                ->whereMonth('appointment_date', $month)
                ->count();

            $monthlyPrescriptions[] = Prescription::whereYear('prescription_date', $year)
                ->whereMonth('prescription_date', $month)
                ->count();

            $periodCursor->addMonth();
        }

        // 2. Appointments by Doctor
        $appointmentsByDoctor = Doctor::with('user')
            ->where('approval_status', 'approved')
            ->withCount(['appointments' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('appointment_date', [$startDate->toDateString(), $endDate->toDateString()]);
            }])
            ->get();

        $doctorNames = $appointmentsByDoctor->pluck('user.name')->map(fn($n) => 'Dr. ' . $n)->toArray();
        $doctorApptCounts = $appointmentsByDoctor->pluck('appointments_count')->toArray();

        // 3. Follow-up Status distribution
        $today = Carbon::today()->toDateString();
        $followUpStats = [
            'Upcoming' => FollowUp::where('status', '!=', 'completed')->whereDate('follow_up_date', '>', $today)->count(),
            'Due Today' => FollowUp::where('status', '!=', 'completed')->whereDate('follow_up_date', $today)->count(),
            'Overdue' => FollowUp::where('status', '!=', 'completed')->whereDate('follow_up_date', '<', $today)->count(),
            'Completed' => FollowUp::where('status', 'completed')->count(),
        ];

        // 4. Frequently Prescribed Medicines
        $topMedicines = PrescriptionMedicine::select('medicine_name', DB::raw('count(*) as count'))
            ->groupBy('medicine_name')
            ->orderByDesc('count')
            ->take(8)
            ->get();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'totalPatients',
            'totalDoctors',
            'totalAppointments',
            'totalPrescriptions',
            'months',
            'monthlyAppointments',
            'monthlyPrescriptions',
            'doctorNames',
            'doctorApptCounts',
            'followUpStats',
            'topMedicines'
        ));
    }

    public function exportCsv(Request $request)
    {
        $type = $request->get('type', 'prescriptions'); // 'prescriptions' or 'appointments'
        $filename = "medprescribe_{$type}_report_" . date('Y-m-d') . ".csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$filename}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($type) {
            $handle = fopen('php://output', 'w');

            if ($type === 'appointments') {
                fputcsv($handle, ['ID', 'Date', 'Time', 'Patient Reference', 'Patient Name', 'Doctor Name', 'Department', 'Reason', 'Status']);

                $appointments = Appointment::with(['patient', 'doctor.user'])->latest()->get();
                foreach ($appointments as $item) {
                    fputcsv($handle, [
                        $item->id,
                        $item->appointment_date->format('Y-m-d'),
                        $item->appointment_time,
                        $item->patient->patient_reference,
                        $item->patient->full_name,
                        'Dr. ' . $item->doctor->user->name,
                        $item->doctor->department,
                        $item->reason,
                        ucfirst($item->status),
                    ]);
                }
            } else {
                fputcsv($handle, ['Prescription Code', 'Date', 'Patient Reference', 'Patient Name', 'Doctor Name', 'Diagnosis Notes', 'Medicines Count', 'Follow-up Date']);

                $prescriptions = Prescription::with(['patient', 'doctor.user', 'medicines'])->latest()->get();
                foreach ($prescriptions as $rx) {
                    fputcsv($handle, [
                        $rx->getPrescriptionCode(),
                        $rx->prescription_date->format('Y-m-d'),
                        $rx->patient->patient_reference,
                        $rx->patient->full_name,
                        'Dr. ' . $rx->doctor->user->name,
                        $rx->diagnosis_notes,
                        $rx->medicines->count(),
                        $rx->follow_up_date ? $rx->follow_up_date->format('Y-m-d') : 'None',
                    ]);
                }
            }

            fclose($handle);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}
