<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\FollowUp;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowUpController extends Controller
{
    public function index(Request $request)
    {
        $doctor = Auth::user()->doctor;
        $today = Carbon::today()->toDateString();

        $query = FollowUp::with(['patient.user', 'prescription.medicines'])
            ->where('doctor_id', $doctor->id);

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

        if ($request->filled('date')) {
            $query->whereDate('follow_up_date', $request->date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($pq) use ($search) {
                $pq->where('full_name', 'like', "%{$search}%")
                   ->orWhere('patient_reference', 'like', "%{$search}%");
            });
        }

        $followUps = $query->orderBy('follow_up_date', 'asc')->paginate(12)->withQueryString();

        // Doctor stats
        $totalCount = FollowUp::where('doctor_id', $doctor->id)->count();
        $dueTodayCount = FollowUp::where('doctor_id', $doctor->id)->where('status', '!=', 'completed')->whereDate('follow_up_date', $today)->count();
        $overdueCount = FollowUp::where('doctor_id', $doctor->id)->where('status', '!=', 'completed')->whereDate('follow_up_date', '<', $today)->count();
        $completedCount = FollowUp::where('doctor_id', $doctor->id)->where('status', 'completed')->count();

        return view('doctor.follow-ups.index', compact('followUps', 'totalCount', 'dueTodayCount', 'overdueCount', 'completedCount'));
    }

    public function markCompleted($id)
    {
        $doctor = Auth::user()->doctor;

        $followUp = FollowUp::with('patient')->where('doctor_id', $doctor->id)->findOrFail($id);
        $followUp->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        ActivityLog::record('Follow-up Completed', "Dr. {$doctor->user->name} marked follow-up for {$followUp->patient->full_name} as completed.");

        return back()->with('success', 'Follow-up consultation marked as completed.');
    }
}
