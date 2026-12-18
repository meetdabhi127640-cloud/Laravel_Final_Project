<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::with(['user', 'appointments', 'prescriptions']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('patient_reference', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('email', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('status')) {
            $status = $request->status;
            $query->whereHas('user', function ($uq) use ($status) {
                $uq->where('status', $status);
            });
        }

        $patients = $query->latest()->paginate(10)->withQueryString();

        return view('admin.patients.index', compact('patients'));
    }

    public function create()
    {
        return view('admin.patients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'string', 'in:Male,Female,Other'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'role' => 'patient',
                'status' => 'active',
            ]);

            $patient = Patient::create([
                'user_id' => $user->id,
                'patient_reference' => Patient::generateReference(),
                'full_name' => $validated['name'],
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'address' => $validated['address'] ?? null,
            ]);

            ActivityLog::record('Patient Created', "Admin manually registered patient: {$patient->full_name} ({$patient->patient_reference})");

            DB::commit();

            return redirect()->route('admin.patients.index')->with('success', "Patient {$patient->full_name} registered successfully!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error adding patient: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $patient = Patient::with([
            'user',
            'appointments.doctor.user',
            'prescriptions.doctor.user',
            'prescriptions.medicines',
            'followUps.doctor.user'
        ])->findOrFail($id);

        return view('admin.patients.show', compact('patient'));
    }

    public function edit($id)
    {
        $patient = Patient::with('user')->findOrFail($id);
        return view('admin.patients.edit', compact('patient'));
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::with('user')->findOrFail($id);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($patient->user_id)],
            'phone' => ['required', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'string', 'in:Male,Female,Other'],
            'address' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'string', 'in:active,inactive'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        DB::beginTransaction();
        try {
            $patient->update([
                'full_name' => $validated['full_name'],
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'address' => $validated['address'] ?? null,
            ]);

            $userData = [
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'status' => $validated['status'],
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $patient->user->update($userData);

            ActivityLog::record('Patient Updated', "Admin updated details of patient {$patient->full_name} ({$patient->patient_reference})");

            DB::commit();

            return redirect()->route('admin.patients.show', $patient->id)->with('success', 'Patient record updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error updating patient: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $patient = Patient::with('user')->findOrFail($id);
        $name = $patient->full_name;
        $ref = $patient->patient_reference;

        DB::beginTransaction();
        try {
            $user = $patient->user;
            $patient->delete();
            if ($user) {
                $user->delete();
            }

            ActivityLog::record('Patient Deleted', "Admin deleted patient record: {$name} ({$ref})");

            DB::commit();

            return redirect()->route('admin.patients.index')->with('success', "Patient {$name} deleted successfully.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete patient: ' . $e->getMessage());
        }
    }
}
