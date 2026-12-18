<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Doctor;
use App\Models\Notification;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // Home / Landing redirect
    public function home()
    {
        if (Auth::check()) {
            return match (Auth::user()->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'doctor' => redirect()->route('doctor.dashboard'),
                'patient' => redirect()->route('patient.dashboard'),
                default => redirect()->route('patient.login'),
            };
        }
        return view('welcome');
    }

    // Patient Auth
    public function showPatientLogin()
    {
        if (Auth::check() && Auth::user()->role === 'patient') {
            return redirect()->route('patient.dashboard');
        }
        return view('auth.patient-login');
    }

    public function loginPatient(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => 'patient'], $remember)) {
            $user = Auth::user();

            if ($user->status !== 'active') {
                Auth::logout();
                return back()->with('error', 'Your account has been deactivated. Please contact support.');
            }

            $request->session()->regenerate();
            ActivityLog::record('Login', 'Patient logged in successfully.', $user->id);

            return redirect()->intended(route('patient.dashboard'))->with('success', 'Welcome back, ' . $user->name . '!');
        }

        return back()->withInput($request->only('email', 'remember'))->with('error', 'Invalid email or password for patient account.');
    }

    public function showPatientRegister()
    {
        if (Auth::check() && Auth::user()->role === 'patient') {
            return redirect()->route('patient.dashboard');
        }
        return view('auth.patient-register');
    }

    public function registerPatient(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'string', 'in:Male,Female,Other'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        DB::beginTransaction();
        try {
            // Automatically assign role = patient, status = active
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'role' => 'patient',
                'status' => 'active',
            ]);

            // Create patient profile
            $patient = Patient::create([
                'user_id' => $user->id,
                'patient_reference' => Patient::generateReference(),
                'full_name' => $validated['name'],
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'address' => $validated['address'] ?? null,
            ]);

            // Notify Admin about new patient registration
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                Notification::createNotification(
                    $admin->id,
                    'New Patient Registered',
                    "Patient {$patient->full_name} ({$patient->patient_reference}) has registered.",
                    route('admin.patients.show', $patient->id)
                );
            }

            // Welcome Notification for patient
            Notification::createNotification(
                $user->id,
                'Welcome to MedPrescribe',
                'Your account has been created successfully. You can now book appointments and view prescriptions.',
                route('patient.dashboard')
            );

            ActivityLog::record('Register', "New patient registered: {$patient->patient_reference}", $user->id);

            DB::commit();

            Auth::login($user);

            return redirect()->route('patient.dashboard')->with('success', 'Registration successful! Welcome to MedPrescribe, ' . $user->name);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Registration failed. Please try again: ' . $e->getMessage());
        }
    }

    // Doctor Auth
    public function showDoctorLogin()
    {
        if (Auth::check() && Auth::user()->role === 'doctor') {
            return redirect()->route('doctor.dashboard');
        }
        return view('auth.doctor-login');
    }

    public function loginDoctor(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => 'doctor'], $remember)) {
            $user = Auth::user();
            $doctor = $user->doctor;

            if (!$doctor || $doctor->approval_status !== 'approved') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $message = ($doctor && $doctor->approval_status === 'rejected')
                    ? 'Your doctor account application was rejected. Please contact hospital administration.'
                    : 'Your registration is currently pending administrator verification and approval. You will receive access once approved.';

                return back()->withInput($request->only('email'))->with('warning', $message);
            }

            if ($user->status !== 'active') {
                Auth::logout();
                return back()->with('error', 'Your doctor account is currently inactive. Please contact administration.');
            }

            $request->session()->regenerate();
            ActivityLog::record('Login', 'Doctor logged in successfully.', $user->id);

            return redirect()->intended(route('doctor.dashboard'))->with('success', 'Welcome, Dr. ' . $user->name . '!');
        }

        return back()->withInput($request->only('email', 'remember'))->with('error', 'Invalid doctor credentials.');
    }

    public function showDoctorRegister()
    {
        if (Auth::check() && Auth::user()->role === 'doctor') {
            return redirect()->route('doctor.dashboard');
        }
        return view('auth.doctor-register');
    }

    public function registerDoctor(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'qualification' => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:255'],
            'medical_registration_number' => ['required', 'string', 'max:100', 'unique:doctors'],
            'years_of_experience' => ['required', 'integer', 'min:0', 'max:70'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        DB::beginTransaction();
        try {
            // Automatically assign role = doctor, status = pending
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'role' => 'doctor',
                'status' => 'pending',
            ]);

            // Create Doctor profile with approval_status = pending
            $doctor = Doctor::create([
                'user_id' => $user->id,
                'qualification' => $validated['qualification'],
                'specialization' => $validated['specialization'],
                'department' => $validated['department'],
                'medical_registration_number' => $validated['medical_registration_number'],
                'years_of_experience' => $validated['years_of_experience'],
                'approval_status' => 'pending',
            ]);

            // Notify all admins about pending doctor approval
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                Notification::createNotification(
                    $admin->id,
                    'New Doctor Registration Pending Approval',
                    "Dr. {$user->name} ({$doctor->specialization}, Reg No: {$doctor->medical_registration_number}) registered and awaits approval.",
                    route('admin.doctors.approvals')
                );
            }

            ActivityLog::record('Register', "Doctor applied: Dr. {$user->name} (Reg: {$doctor->medical_registration_number})", $user->id);

            DB::commit();

            return redirect()->route('doctor.login')->with('success', 'Your registration was submitted successfully! Your account is currently pending administrator verification. You will be able to log in once approved.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Registration failed: ' . $e->getMessage());
        }
    }

    // Admin Auth
    public function showAdminLogin()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.admin-login');
    }

    public function loginAdmin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => 'admin'], $remember)) {
            $user = Auth::user();

            if ($user->status !== 'active') {
                Auth::logout();
                return back()->with('error', 'Admin account is inactive.');
            }

            $request->session()->regenerate();
            ActivityLog::record('Login', 'Administrator logged into Admin Portal.', $user->id);

            return redirect()->intended(route('admin.dashboard'))->with('success', 'Welcome to Admin Portal, ' . $user->name);
        }

        return back()->withInput($request->only('email', 'remember'))->with('error', 'Invalid administrator credentials.');
    }

    // Forgot Password Flow
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();

        if ($user) {
            // For demo college project: mock password reset token and give instant reset option
            return back()->with('success', 'Password reset instructions have been generated for ' . $request->email . '. (For demo testing, you can use the default demo credentials or contact admin).');
        }

        return back()->with('error', 'We could not find an account with that email address.');
    }

    // Logout
    public function logout(Request $request)
    {
        if (Auth::check()) {
            ActivityLog::record('Logout', 'User logged out.', Auth::id());
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out successfully.');
    }
}
