<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Doctor;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::with(['user', 'category', 'appointments', 'prescriptions']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('specialization', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('medical_registration_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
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

        if ($request->filled('approval_status')) {
            $query->where('approval_status', $request->approval_status);
        }

        $doctors = $query->latest()->get();

        $categories = Category::orderBy('name')->get();
        $specializations = Doctor::select('specialization')->distinct()->pluck('specialization');
        $departments = Doctor::select('department')->distinct()->pluck('department');

        return view('admin.doctors.index', compact('doctors', 'categories', 'specializations', 'departments'));
    }

    public function create(Request $request)
    {
        $categories = Category::active()->orderBy('name')->get();
        $selectedCategoryId = $request->get('category_id');

        return view('admin.doctors.create', compact('categories', 'selectedCategoryId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'qualification' => ['required', 'string', 'max:255'],
            'category_id' => ['required_without:specialization', 'nullable', 'exists:categories,id'],
            'specialization' => ['required_without:category_id', 'nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'medical_registration_number' => ['required', 'string', 'max:100', 'unique:doctors'],
            'years_of_experience' => ['required', 'integer', 'min:0', 'max:70'],
            'password' => ['required', 'string', 'min:6'],
            'approval_status' => ['required', 'string', 'in:approved,pending'],
        ]);

        $category = !empty($validated['category_id'])
            ? Category::findOrFail($validated['category_id'])
            : null;
        $specialization = $category ? $category->name : ($validated['specialization'] ?? 'General Medicine');
        $department = !empty($validated['department'])
            ? $validated['department']
            : ($category ? $category->department : 'General Medicine');

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'role' => 'doctor',
                'status' => $validated['approval_status'] === 'approved' ? 'active' : 'pending',
            ]);

            $doctor = Doctor::create([
                'user_id' => $user->id,
                'category_id' => $category?->id,
                'qualification' => $validated['qualification'],
                'specialization' => $specialization,
                'department' => $department,
                'medical_registration_number' => $validated['medical_registration_number'],
                'years_of_experience' => $validated['years_of_experience'],
                'approval_status' => $validated['approval_status'],
            ]);

            ActivityLog::record('Doctor Created', "Admin manually created doctor account: Dr. {$user->name} ({$doctor->specialization})");

            DB::commit();

            return redirect()->route('admin.doctors.index')->with('success', "Dr. {$user->name} added successfully!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error creating doctor: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $doctor = Doctor::with([
            'user',
            'appointments.patient.user',
            'prescriptions.patient.user',
            'prescriptions.medicines',
            'followUps.patient.user'
        ])->findOrFail($id);

        // Assigned unique patients
        $assignedPatientIds = $doctor->appointments()->pluck('patient_id')->merge($doctor->prescriptions()->pluck('patient_id'))->unique();
        $assignedPatients = \App\Models\Patient::with('user')->whereIn('id', $assignedPatientIds)->get();

        return view('admin.doctors.show', compact('doctor', 'assignedPatients'));
    }

    public function edit($id)
    {
        $doctor = Doctor::with(['user', 'category'])->findOrFail($id);
        $categories = Category::where('is_active', true)
            ->when($doctor->category_id, fn ($q) => $q->orWhere('id', $doctor->category_id))
            ->orderBy('name')
            ->get();

        return view('admin.doctors.edit', compact('doctor', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $doctor = Doctor::with('user')->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($doctor->user_id)],
            'phone' => ['required', 'string', 'max:20'],
            'qualification' => ['required', 'string', 'max:255'],
            'category_id' => ['required_without:specialization', 'nullable', 'exists:categories,id'],
            'specialization' => ['required_without:category_id', 'nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'medical_registration_number' => ['required', 'string', 'max:100', Rule::unique('doctors')->ignore($doctor->id)],
            'years_of_experience' => ['required', 'integer', 'min:0', 'max:70'],
            'approval_status' => ['required', 'string', 'in:pending,approved,rejected'],
            'status' => ['required', 'string', 'in:active,inactive,pending'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $category = !empty($validated['category_id'])
            ? Category::findOrFail($validated['category_id'])
            : null;
        $specialization = $category ? $category->name : ($validated['specialization'] ?? $doctor->specialization);
        $department = !empty($validated['department'])
            ? $validated['department']
            : ($category ? $category->department : $doctor->department);

        DB::beginTransaction();
        try {
            $doctor->update([
                'category_id' => $category ? $category->id : $doctor->category_id,
                'qualification' => $validated['qualification'],
                'specialization' => $specialization,
                'department' => $department,
                'medical_registration_number' => $validated['medical_registration_number'],
                'years_of_experience' => $validated['years_of_experience'],
                'approval_status' => $validated['approval_status'],
            ]);

            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'status' => $validated['status'],
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $doctor->user->update($userData);

            ActivityLog::record('Doctor Updated', "Admin updated details of Dr. {$doctor->user->name}");

            DB::commit();

            return redirect()->route('admin.doctors.show', $doctor->id)->with('success', 'Doctor record updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error updating doctor: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $doctor = Doctor::with('user')->findOrFail($id);
        $name = $doctor->user->name;

        DB::beginTransaction();
        try {
            $user = $doctor->user;
            $doctor->delete();
            if ($user) {
                $user->delete();
            }

            ActivityLog::record('Doctor Deleted', "Admin deleted doctor account: Dr. {$name}");

            DB::commit();

            return redirect()->route('admin.doctors.index')->with('success', "Doctor Dr. {$name} deleted successfully.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete doctor: ' . $e->getMessage());
        }
    }

    // Doctor Approvals Page
    public function approvals()
    {
        $pendingDoctors = Doctor::with('user')
            ->where('approval_status', 'pending')
            ->latest()
            ->get();

        $recentDecisions = Doctor::with('user')
            ->whereIn('approval_status', ['approved', 'rejected'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.doctors.approvals', compact('pendingDoctors', 'recentDecisions'));
    }

    // Approve Doctor Action
    public function approve($id)
    {
        $doctor = Doctor::with('user')->findOrFail($id);

        DB::beginTransaction();
        try {
            $doctor->update(['approval_status' => 'approved']);
            $doctor->user->update(['status' => 'active']);

            Notification::createNotification(
                $doctor->user_id,
                'Application Approved',
                'Congratulations! Your doctor registration has been verified and approved by the hospital administrator. You can now access your doctor dashboard and issue medical prescriptions.',
                route('doctor.dashboard')
            );

            ActivityLog::record('Doctor Approved', "Admin approved doctor registration for Dr. {$doctor->user->name} (Reg: {$doctor->medical_registration_number})");

            DB::commit();

            return back()->with('success', "Dr. {$doctor->user->name} has been approved and activated successfully!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to approve doctor: ' . $e->getMessage());
        }
    }

    // Reject Doctor Action
    public function reject(Request $request, $id)
    {
        $doctor = Doctor::with('user')->findOrFail($id);
        $reason = $request->input('reason', 'Application did not meet qualification requirements.');

        DB::beginTransaction();
        try {
            $doctor->update(['approval_status' => 'rejected']);
            $doctor->user->update(['status' => 'inactive']);

            Notification::createNotification(
                $doctor->user_id,
                'Doctor Application Status Update',
                "Your doctor registration application was rejected. Reason: {$reason}",
                null
            );

            ActivityLog::record('Doctor Rejected', "Admin rejected doctor registration for Dr. {$doctor->user->name}. Reason: {$reason}");

            DB::commit();

            return back()->with('success', "Doctor application for Dr. {$doctor->user->name} was rejected.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to reject doctor: ' . $e->getMessage());
        }
    }

    // Toggle Active / Inactive Status
    public function toggleStatus($id)
    {
        $doctor = Doctor::with('user')->findOrFail($id);
        $user = $doctor->user;

        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);

        ActivityLog::record('Doctor Status Changed', "Admin changed status of Dr. {$user->name} to {$newStatus}");

        return back()->with('success', "Dr. {$user->name}'s account status changed to {$newStatus}.");
    }
}
