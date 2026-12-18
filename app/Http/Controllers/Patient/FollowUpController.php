<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\FollowUp;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowUpController extends Controller
{
    public function index(Request $request)
    {
        $patient = Auth::user()->patient;
        $today = Carbon::today()->toDateString();

        $query = FollowUp::with(['doctor.user', 'prescription.medicines'])
            ->where('patient_id', $patient->id);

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

        $followUps = $query->orderBy('follow_up_date', 'asc')->paginate(10)->withQueryString();

        $totalFollowUps = FollowUp::where('patient_id', $patient->id)->count();
        $upcomingCount = FollowUp::where('patient_id', $patient->id)->where('status', '!=', 'completed')->whereDate('follow_up_date', '>=', $today)->count();
        $completedCount = FollowUp::where('patient_id', $patient->id)->where('status', 'completed')->count();

        return view('patient.follow-ups.index', compact('followUps', 'totalFollowUps', 'upcomingCount', 'completedCount'));
    }
}
