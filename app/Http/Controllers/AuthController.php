<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Doctor;
use App\Models\Notification;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Render the unified login page or redirect authenticated users to their dashboard.
     */
    public function home(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToRoleDashboard(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Display the unified login page.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToRoleDashboard(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Authenticate any role (Admin, Doctor, or Patient) from the unified login form.
     */
    public function loginUnified(Request $request): RedirectResponse
    {
        return $this->attemptRoleLogin($request);
    }

    /**
     * Display the patient login view (unified login).
     */
    public function showPatientLogin(): View|RedirectResponse
    {
        return $this->showLogin();
    }

    /**
     * Authenticate a patient login request.
     */
    public function loginPatient(Request $request): RedirectResponse
    {
        return $this->attemptRoleLogin($request, 'patient');
    }

    /**
     * Display the patient registration form.
     */
    public function showPatientRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToRoleDashboard(Auth::user());
        }

        return view('auth.patient-register');
    }

    /**
     * Register a new patient account and sign them in.
     */
    public function registerPatient(Request $request): RedirectResponse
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

            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                Notification::createNotification(
                    $admin->id,
                    'New Patient Registered',
                    "Patient {$patient->full_name} ({$patient->patient_reference}) has registered.",
                    route('admin.patients.show', $patient->id)
                );
            }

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

    /**
     * Display the doctor login view (unified login).
     */
    public function showDoctorLogin(): View|RedirectResponse
    {
        return $this->showLogin();
    }

    /**
     * Authenticate a doctor login request.
     */
    public function loginDoctor(Request $request): RedirectResponse
    {
        return $this->attemptRoleLogin($request, 'doctor');
    }

    /**
     * Display the doctor registration form.
     */
    public function showDoctorRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectToRoleDashboard(Auth::user());
        }

        $categories = Category::active()->orderBy('name')->get();

        return view('auth.doctor-register', compact('categories'));
    }

    /**
     * Register a new doctor account pending administrator verification.
     */
    public function registerDoctor(Request $request): RedirectResponse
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
            'password' => ['required', 'confirmed', Password::min(6)],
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
                'status' => 'pending',
            ]);

            $doctor = Doctor::create([
                'user_id' => $user->id,
                'category_id' => $category?->id,
                'qualification' => $validated['qualification'],
                'specialization' => $specialization,
                'department' => $department,
                'medical_registration_number' => $validated['medical_registration_number'],
                'years_of_experience' => $validated['years_of_experience'],
                'approval_status' => 'pending',
            ]);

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

            return redirect()->route('login')->with('success', 'Your registration was submitted successfully! Your account is currently pending administrator verification. You will be able to log in once approved.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Registration failed: ' . $e->getMessage());
        }
    }

    /**
     * Display the admin login view (unified login).
     */
    public function showAdminLogin(): View|RedirectResponse
    {
        return $this->showLogin();
    }

    /**
     * Authenticate an administrator login request.
     */
    public function loginAdmin(Request $request): RedirectResponse
    {
        return $this->attemptRoleLogin($request, 'admin');
    }

    /**
     * Display the password recovery view.
     */
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle password recovery requests.
     */
    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();

        if ($user) {
            return back()->with('success', 'Password recovery request has been logged for ' . $request->email . '. Please contact the hospital administrator for reset assistance.');
        }

        return back()->with('error', 'We could not find an account with that email address.');
    }

    /**
     * Log the authenticated user out and redirect to the unified login page.
     */
    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            ActivityLog::record('Logout', 'User logged out.', Auth::id());
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out successfully.');
    }

    /**
     * Validate credentials and enforce role, approval, and active-status checks.
     */
    private function attemptRoleLogin(Request $request, ?string $requiredRole = null): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');
        $attemptData = [
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ];

        if ($requiredRole !== null) {
            $attemptData['role'] = $requiredRole;
        }

        if (!Auth::attempt($attemptData, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', 'Invalid email or password.');
        }

        $user = Auth::user();

        if ($user->isDoctor()) {
            $doctor = $user->doctor;

            if (!$doctor || $doctor->approval_status !== 'approved') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $message = ($doctor && $doctor->approval_status === 'rejected')
                    ? 'Your doctor account application was rejected. Please contact hospital administration.'
                    : 'Your registration is currently pending administrator verification and approval. You will receive access once approved.';

                return back()
                    ->withInput($request->only('email', 'remember'))
                    ->with('warning', $message);
            }
        }

        if ($user->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', 'Your account is currently inactive or deactivated. Please contact the administrator.');
        }

        $request->session()->regenerate();

        $logDescription = match ($user->role) {
            'admin' => 'Administrator logged into Admin Portal.',
            'doctor' => 'Doctor logged in successfully.',
            'patient' => 'Patient logged in successfully.',
            default => 'User logged in.',
        };
        ActivityLog::record('Login', $logDescription, $user->id);

        $welcomeMessage = match ($user->role) {
            'admin' => 'Welcome to Admin Portal, ' . $user->name,
            'doctor' => 'Welcome, Dr. ' . $user->name . '!',
            default => 'Welcome back, ' . $user->name . '!',
        };

        return $this->redirectToRoleDashboard($user, $welcomeMessage, true);
    }

    /**
     * Redirect an authenticated user to their role-appropriate dashboard.
     */
    private function redirectToRoleDashboard(User $user, ?string $successMessage = null, bool $useIntended = false): RedirectResponse
    {
        $targetRoute = match ($user->role) {
            'admin' => route('admin.dashboard'),
            'doctor' => route('doctor.dashboard'),
            'patient' => route('patient.dashboard'),
            default => route('login'),
        };

        $redirect = $useIntended ? redirect()->intended($targetRoute) : redirect()->to($targetRoute);

        if ($successMessage !== null) {
            $redirect->with('success', $successMessage);
        }

        return $redirect;
    }
}
