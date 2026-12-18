<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FollowUpController extends Controller
{
    public function index(Request $request)
    {
        $query = FollowUp::with([
            'patient.user',
            'doctor.user',
            'prescription.medicines'
        ]);

        $today = Carbon::today()->toDateString();

        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'completed') {
                $query->where('status', 'completed');
            } elseif ($status === 'due_today') {
                $query->where('status', '!=', 'completed')->whereDate('follow_up_date', $today);
            } elseif ($status === 'overdue') {
                $query->where('status', '!=', 'completed')->whereDate('follow_up_date', '<', $today);
            } elseif ($status === 'upcoming') {
                $query->where('status', '!=', 'completed')->whereDate('follow_up_date', '>', $today);
            }
        }

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('follow_up_date', $request->date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('patient', function ($pq) use ($search) {
                    $pq->where('full_name', 'like', "%{$search}%")
                       ->orWhere('patient_reference', 'like', "%{$search}%");
                })
                ->orWhereHas('doctor.user', function ($dq) use ($search) {
                    $dq->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('prescription.medicines', function ($mq) use ($search) {
                    $mq->where('medicine_name', 'like', "%{$search}%");
                });
            });
        }

        $followUps = $query->orderBy('follow_up_date', 'asc')->paginate(12)->withQueryString();

        // Status counts for cards
        $totalFollowUps = FollowUp::count();
        $dueTodayCount = FollowUp::where('status', '!=', 'completed')->whereDate('follow_up_date', $today)->count();
        $overdueCount = FollowUp::where('status', '!=', 'completed')->whereDate('follow_up_date', '<', $today)->count();
        $completedCount = FollowUp::where('status', 'completed')->count();
        $upcomingCount = FollowUp::where('status', '!=', 'completed')->whereDate('follow_up_date', '>', $today)->count();

        $doctors = Doctor::with('user')->where('approval_status', 'approved')->get();
        $patients = Patient::select('id', 'full_name', 'patient_reference')->get();

        return view('admin.follow-ups.index', compact(
            'followUps',
            'doctors',
            'patients',
            'totalFollowUps',
            'dueTodayCount',
            'overdueCount',
            'completedCount',
            'upcomingCount'
        ));
    }

    public function markCompleted($id)
    {
        $followUp = FollowUp::with(['patient', 'doctor.user'])->findOrFail($id);
        $followUp->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        ActivityLog::record('Follow-up Completed', "Admin marked follow-up #{$followUp->id} for {$followUp->patient->full_name} with Dr. {$followUp->doctor->user->name} as completed.");

        return back()->with('success', 'Follow-up consultation marked as completed.');
    }
}
