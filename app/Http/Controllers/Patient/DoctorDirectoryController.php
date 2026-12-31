<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorDirectoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::with(['user', 'category'])
            ->where('approval_status', 'approved')
            ->whereHas('user', function ($q) {
                $q->where('status', 'active');
            });

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('specialization', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('specialization')) {
            $query->where('specialization', $request->specialization);
        }

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        $doctors = $query->orderBy('specialization')->get();

        $categories = Category::active()->withCount('approvedDoctors')->orderBy('name')->get();
        $specializations = Doctor::where('approval_status', 'approved')->distinct()->pluck('specialization');
        $departments = Doctor::where('approval_status', 'approved')->distinct()->pluck('department');

        return view('patient.doctors.index', compact('doctors', 'categories', 'specializations', 'departments'));
    }

    public function show($id)
    {
        $doctor = Doctor::with('user')
            ->where('approval_status', 'approved')
            ->whereHas('user', fn($q) => $q->where('status', 'active'))
            ->findOrFail($id);

        $totalConsultations = $doctor->prescriptions()->count();

        return view('patient.doctors.show', compact('doctor', 'totalConsultations'));
    }
}
