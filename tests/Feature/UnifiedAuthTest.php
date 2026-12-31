<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UnifiedAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_unified_login_with_default_accounts_for_admin_doctor_and_patient(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Unified Portal Login');
        $response->assertSee('Default Admin Account');
        $response->assertSee('admin@medprescribe.com');
        $response->assertSee('Default Doctor Account');
        $response->assertSee('doctor@medprescribe.com');
        $response->assertSee('Default Patient Account');
        $response->assertSee('patient@medprescribe.com');
        $response->assertSee('Use Default');
        $response->assertSee('Patient Register');
        $response->assertSee('Doctor Register');
    }

    public function test_legacy_login_routes_render_unified_login(): void
    {
        foreach (['/login', '/patient/login', '/doctor/login', '/admin/login'] as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $response->assertSee('Unified Portal Login');
        }
    }

    public function test_seeder_creates_default_accounts_categories_and_demo_clinical_records(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@medprescribe.com',
            'role' => 'admin',
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'doctor@medprescribe.com',
            'role' => 'doctor',
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'patient@medprescribe.com',
            'role' => 'patient',
            'status' => 'active',
        ]);

        $this->assertDatabaseCount('categories', 10);
        $this->assertSame(10, Doctor::where('approval_status', 'approved')->count());
        $this->assertSame(2, Doctor::where('approval_status', 'pending')->count());
        $this->assertDatabaseCount('patients', 5);
        $this->assertGreaterThanOrEqual(10, \App\Models\Appointment::count());
        $this->assertGreaterThanOrEqual(5, \App\Models\Prescription::count());
        $this->assertGreaterThanOrEqual(5, \App\Models\FollowUp::count());
    }

    public function test_admin_doctor_and_patient_defaults_can_login_via_unified_endpoint(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/login', [
            'email' => 'admin@medprescribe.com',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertStatus(200);
        $this->post(route('logout'));

        $this->post('/login', [
            'email' => 'doctor@medprescribe.com',
            'password' => 'password123',
        ])->assertRedirect(route('doctor.dashboard'));
        $this->get(route('doctor.dashboard'))->assertStatus(200);
        $this->post(route('logout'));

        $this->post('/login', [
            'email' => 'patient@medprescribe.com',
            'password' => 'password123',
        ])->assertRedirect(route('patient.dashboard'));
        $this->get(route('patient.dashboard'))->assertStatus(200);
    }

    public function test_all_seeded_portal_pages_render_populated_demo_data_for_admin_doctor_and_patient(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@medprescribe.com')->firstOrFail();
        $doctor = User::where('email', 'doctor@medprescribe.com')->firstOrFail();
        $patient = User::where('email', 'patient@medprescribe.com')->firstOrFail();

        // Admin pages
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200)->assertSee('Aarav Patel')->assertSee('Alan Walker');
        $this->actingAs($admin)->get(route('admin.patients.index'))->assertStatus(200)->assertSee('PAT-2026-0001');
        $this->actingAs($admin)->get(route('admin.doctors.index'))->assertStatus(200)->assertSee('Dr. Sarah Jenkins')->assertSee('Dr. Meera Nair')->assertDontSee('Pagination Navigation');
        $this->actingAs($admin)->get(route('admin.doctors.approvals'))->assertStatus(200)->assertSee('Dr. Alan Walker')->assertSee('Dr. Kavita Iyer');
        $this->actingAs($admin)->get(route('admin.appointments.index'))->assertStatus(200)->assertSee('Chest discomfort')->assertSee('Showing all 16 appointments')->assertDontSee('Pagination Navigation');
        $this->actingAs($admin)->get(route('admin.prescriptions.index'))->assertStatus(200)->assertSee('Aarav Patel');
        $this->actingAs($admin)->get(route('admin.follow-ups.index'))->assertStatus(200)->assertSee('Aarav Patel');
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertStatus(200)->assertSee('Paracetamol');
        $this->actingAs($admin)->get(route('admin.users.index'))->assertStatus(200)->assertSee('patient@medprescribe.com');
        $this->actingAs($admin)->get(route('admin.settings.index'))->assertStatus(200);

        // Doctor pages
        $this->actingAs($doctor)->get(route('doctor.dashboard'))->assertStatus(200)->assertSee('Aarav Patel')->assertSee('Kabir Mehta');
        $this->actingAs($doctor)->get(route('doctor.appointments.requests'))->assertStatus(200)->assertSee('Kabir Mehta');
        $this->actingAs($doctor)->get(route('doctor.appointments.my'))->assertStatus(200)->assertSee('Riya Deshmukh');
        $this->actingAs($doctor)->get(route('doctor.patients.index'))->assertStatus(200)->assertSee('Aarav Patel');
        $this->actingAs($doctor)->get(route('doctor.prescriptions.index'))->assertStatus(200)->assertSee('Hypertension');
        $this->actingAs($doctor)->get(route('doctor.follow-ups.index'))->assertStatus(200)->assertSee('Aarav Patel');
        $this->actingAs($doctor)->get(route('doctor.profile.index'))->assertStatus(200)->assertSee('MED-REG-10492');

        // Patient pages
        $this->actingAs($patient)->get(route('patient.dashboard'))->assertStatus(200)->assertSee('PAT-2026-0001')->assertSee('Dr. Sarah Jenkins');
        $this->actingAs($patient)->get(route('patient.doctors.index'))->assertStatus(200)->assertSee('Dr. Sarah Jenkins')->assertSee('Dr. Meera Nair')->assertSee('Showing all 10 verified doctors')->assertDontSee('Pagination Navigation');
        $this->actingAs($patient)->get(route('patient.appointments.index'))->assertStatus(200)->assertSee('Chest discomfort');
        $this->actingAs($patient)->get(route('patient.appointments.create'))->assertStatus(200)->assertSee('Dr. Sarah Jenkins');
        $this->actingAs($patient)->get(route('patient.prescriptions.index', ['search' => 'Cardiology']))->assertStatus(200)->assertSee('Dr. Sarah Jenkins');
        $this->actingAs($patient)->get(route('patient.prescriptions.history'))->assertStatus(200)->assertSee('Amlodipine');
        $this->actingAs($patient)->get(route('patient.follow-ups.index'))->assertStatus(200)->assertSee('Dr. Sarah Jenkins');
        $this->actingAs($patient)->get(route('patient.profile.index'))->assertStatus(200)->assertSee('PAT-2026-0001');
        $this->actingAs($patient)->get(route('notifications.index'))->assertStatus(200)->assertDontSee('Pagination Navigation');
    }

    public function test_patient_can_login_via_unified_endpoint(): void
    {
        $user = User::create([
            'name' => 'Test Patient',
            'email' => 'patient.user@example.com',
            'phone' => '555-0101',
            'password' => Hash::make('secret123'),
            'role' => 'patient',
            'status' => 'active',
        ]);

        Patient::create([
            'user_id' => $user->id,
            'patient_reference' => 'PAT-2026-9999',
            'full_name' => 'Test Patient',
        ]);

        $response = $this->post('/login', [
            'email' => 'patient.user@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('patient.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_pending_doctor_is_blocked_and_approved_doctor_can_login(): void
    {
        $user = User::create([
            'name' => 'Dr. Pending',
            'email' => 'doc.user@example.com',
            'phone' => '555-0102',
            'password' => Hash::make('secret123'),
            'role' => 'doctor',
            'status' => 'pending',
        ]);

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'qualification' => 'MBBS',
            'specialization' => 'General Medicine',
            'department' => 'General',
            'medical_registration_number' => 'REG-001',
            'years_of_experience' => 4,
            'approval_status' => 'pending',
        ]);

        $pendingAttempt = $this->from('/')->post('/login', [
            'email' => 'doc.user@example.com',
            'password' => 'secret123',
        ]);

        $pendingAttempt->assertRedirect('/');
        $pendingAttempt->assertSessionHas('warning');
        $this->assertGuest();

        $user->update(['status' => 'active']);
        $doctor->update(['approval_status' => 'approved']);

        $approvedAttempt = $this->post('/login', [
            'email' => 'doc.user@example.com',
            'password' => 'secret123',
        ]);

        $approvedAttempt->assertRedirect(route('doctor.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_return_error_and_keep_email(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->from('/')->post('/login', [
            'email' => 'admin@medprescribe.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_registration_and_forgot_password_pages_render_and_link_to_unified_login(): void
    {
        $patientReg = $this->get(route('patient.register'));
        $patientReg->assertStatus(200);
        $patientReg->assertSee('Create Patient Account');
        $patientReg->assertSee(route('login'));

        $doctorReg = $this->get(route('doctor.register'));
        $doctorReg->assertStatus(200);
        $doctorReg->assertSee('Doctor Practitioner Registration');
        $doctorReg->assertSee(route('login'));

        $forgot = $this->get(route('password.request'));
        $forgot->assertStatus(200);
        $forgot->assertSee('Recover Your Password');
        $forgot->assertSee(route('login'));
    }
}
