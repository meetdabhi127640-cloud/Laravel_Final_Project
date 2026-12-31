<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Category;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_is_idempotent_and_links_each_category_to_an_approved_doctor(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('categories', 10);
        $this->assertDatabaseCount('doctors', 12);
        $this->assertSame(10, Doctor::where('approval_status', 'approved')->count());

        $categories = Category::with('approvedDoctors')->get();
        $this->assertCount(10, $categories);

        foreach ($categories as $category) {
            $this->assertTrue($category->is_active);
            $this->assertCount(1, $category->approvedDoctors);
        }
    }

    public function test_admin_can_create_edit_toggle_and_delete_categories_and_sync_doctors(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@medprescribe.com')->firstOrFail();

        // 1. Admin creates an 11th category
        $createResponse = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Pulmonology',
            'department' => 'Respiratory Medicine',
            'description' => 'Lung and airway disorders.',
            'icon' => 'bi-lungs',
            'is_active' => '1',
        ]);

        $createResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseCount('categories', 11);

        $pulmonology = Category::where('name', 'Pulmonology')->firstOrFail();

        // 2. Deleting a seeded category with an assigned doctor is blocked
        $cardiology = Category::where('name', 'Cardiology')->firstOrFail();
        $blockedDelete = $this->actingAs($admin)->delete(route('admin.categories.destroy', $cardiology->id));
        $blockedDelete->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $cardiology->id]);

        // 3. Updating Cardiology updates linked doctors' specialization & department
        $updateResponse = $this->actingAs($admin)->put(route('admin.categories.update', $cardiology->id), [
            'name' => 'Clinical Cardiology',
            'department' => 'Heart & Vascular Institute',
            'description' => 'Updated cardiology description.',
            'icon' => 'bi-heart-pulse',
            'is_active' => '1',
        ]);

        $updateResponse->assertRedirect(route('admin.categories.show', $cardiology->id));
        $this->assertDatabaseHas('doctors', [
            'category_id' => $cardiology->id,
            'specialization' => 'Clinical Cardiology',
            'department' => 'Heart & Vascular Institute',
        ]);

        // 4. Toggle category active status
        $toggleResponse = $this->actingAs($admin)->post(route('admin.categories.toggleStatus', $pulmonology->id));
        $toggleResponse->assertSessionHas('success');
        $this->assertFalse($pulmonology->fresh()->is_active);

        // 5. Delete unused category
        $deleteResponse = $this->actingAs($admin)->delete(route('admin.categories.destroy', $pulmonology->id));
        $deleteResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $pulmonology->id]);
    }

    public function test_admin_can_create_and_filter_doctors_using_categories(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@medprescribe.com')->firstOrFail();

        $neurology = Category::where('name', 'Neurology')->firstOrFail();

        $storeDoctor = $this->actingAs($admin)->post(route('admin.doctors.store'), [
            'name' => 'Kiran Mehta',
            'email' => 'kiran.mehta@medprescribe.com',
            'phone' => '555-0199',
            'qualification' => 'MBBS, DM (Neurology)',
            'category_id' => $neurology->id,
            'department' => '',
            'medical_registration_number' => 'MED-REG-99001',
            'years_of_experience' => 7,
            'password' => 'password123',
            'approval_status' => 'approved',
        ]);

        $storeDoctor->assertRedirect(route('admin.doctors.index'));
        $this->assertDatabaseHas('doctors', [
            'category_id' => $neurology->id,
            'specialization' => 'Neurology',
            'department' => $neurology->department,
            'medical_registration_number' => 'MED-REG-99001',
        ]);

        $indexPage = $this->actingAs($admin)->get(route('admin.doctors.index', ['category_id' => $neurology->id]));
        $indexPage->assertStatus(200);
        $indexPage->assertSee('Dr. Kiran Mehta');
        $indexPage->assertSee('Dr. Marcus Chen');
    }

    public function test_doctor_portal_displays_categories_and_uses_category_on_registration_and_profile(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@medprescribe.com')->firstOrFail();

        // Admin adds an extra category and verify it appears on doctor registration
        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Endocrinology',
            'department' => 'Diabetes & Endocrine Care',
            'icon' => 'bi-clipboard2-pulse',
            'is_active' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $endo = Category::where('name', 'Endocrinology')->firstOrFail();

        Auth::logout();

        $registerPage = $this->get(route('doctor.register'));
        $registerPage->assertStatus(200);
        $registerPage->assertSee('Endocrinology');

        $registerResponse = $this->post(route('doctor.register.post'), [
            'name' => 'Rohan Shah',
            'email' => 'rohan.shah@example.com',
            'phone' => '555-8821',
            'qualification' => 'MBBS, DM (Endocrinology)',
            'category_id' => $endo->id,
            'medical_registration_number' => 'MED-REG-77889',
            'years_of_experience' => 5,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $registerResponse->assertRedirect(route('login'));
        $this->assertDatabaseHas('doctors', [
            'category_id' => $endo->id,
            'specialization' => 'Endocrinology',
            'department' => 'Diabetes & Endocrine Care',
            'medical_registration_number' => 'MED-REG-77889',
        ]);

        // Seeded approved doctor can view dashboard, categories directory, and update profile category
        $doctorUser = User::where('email', 'doctor@medprescribe.com')->firstOrFail();

        $this->actingAs($doctorUser)->get(route('doctor.dashboard'))
            ->assertStatus(200)
            ->assertSee('Hospital Medical Categories');

        $this->actingAs($doctorUser)->get(route('doctor.categories.index'))
            ->assertStatus(200)
            ->assertSee('Cardiology')
            ->assertSee('Your Category');

        $updateProfile = $this->actingAs($doctorUser)->post(route('doctor.profile.update'), [
            'name' => $doctorUser->name,
            'email' => $doctorUser->email,
            'phone' => $doctorUser->phone,
            'qualification' => 'MBBS, MD',
            'category_id' => $endo->id,
            'years_of_experience' => 12,
        ]);

        $updateProfile->assertSessionHas('success');
        $this->assertDatabaseHas('doctors', [
            'user_id' => $doctorUser->id,
            'category_id' => $endo->id,
            'specialization' => 'Endocrinology',
        ]);
    }

    public function test_patient_portal_shows_ten_categories_and_approved_doctors_in_book_appointment(): void
    {
        $this->seed(DatabaseSeeder::class);

        $patientUser = User::create([
            'name' => 'Meet Dabhi',
            'email' => 'meet.dabhi@example.com',
            'phone' => '555-7777',
            'password' => Hash::make('secret123'),
            'role' => 'patient',
            'status' => 'active',
        ]);

        $patient = Patient::create([
            'user_id' => $patientUser->id,
            'patient_reference' => 'PAT-2026-9001',
            'full_name' => 'Meet Dabhi',
        ]);

        $this->actingAs($patientUser)->get(route('patient.dashboard'))
            ->assertStatus(200)
            ->assertSee('Medical Categories (10)');

        $this->actingAs($patientUser)->get(route('patient.categories.index'))
            ->assertStatus(200)
            ->assertSee('Cardiology')
            ->assertSee('General Medicine');

        $cardiology = Category::where('name', 'Cardiology')->firstOrFail();

        $this->actingAs($patientUser)->get(route('patient.doctors.index', ['category_id' => $cardiology->id]))
            ->assertStatus(200)
            ->assertSee('Dr. Sarah Jenkins')
            ->assertDontSee('Dr. Marcus Chen');

        $bookPage = $this->actingAs($patientUser)->get(route('patient.appointments.create'));
        $bookPage->assertStatus(200);
        $bookPage->assertSee('Select Medical Category');
        $bookPage->assertSee('Dr. Sarah Jenkins');
        $bookPage->assertSee('Dr. Meera Nair');

        $cardiologyDoctor = $cardiology->approvedDoctors()->firstOrFail();

        $bookPost = $this->actingAs($patientUser)->post(route('patient.appointments.store'), [
            'category_id' => $cardiology->id,
            'doctor_id' => $cardiologyDoctor->id,
            'appointment_date' => now()->addDay()->toDateString(),
            'appointment_time' => '10:00 AM',
            'reason' => 'Routine heart checkup',
        ]);

        $bookPost->assertRedirect(route('patient.appointments.index'));
        $this->assertDatabaseHas('appointments', [
            'patient_id' => $patient->id,
            'doctor_id' => $cardiologyDoctor->id,
            'category_id' => $cardiology->id,
            'reason' => 'Routine heart checkup',
        ]);
    }

    public function test_non_admin_users_cannot_access_admin_category_management(): void
    {
        $this->seed(DatabaseSeeder::class);

        $doctorUser = User::where('email', 'doctor@medprescribe.com')->firstOrFail();
        $patientUser = User::create([
            'name' => 'Patient User',
            'email' => 'patient.block@example.com',
            'phone' => '555-3333',
            'password' => Hash::make('secret123'),
            'role' => 'patient',
            'status' => 'active',
        ]);

        Patient::create([
            'user_id' => $patientUser->id,
            'patient_reference' => 'PAT-2026-9002',
            'full_name' => 'Patient User',
        ]);

        $this->actingAs($doctorUser)->get(route('admin.categories.index'))
            ->assertRedirect(route('doctor.dashboard'))
            ->assertSessionHas('error');

        $this->actingAs($patientUser)->get(route('admin.categories.index'))
            ->assertRedirect(route('patient.dashboard'))
            ->assertSessionHas('error');

        $this->actingAs($patientUser)->post(route('admin.categories.store'), [
            'name' => 'Unauthorized',
            'department' => 'None',
        ])->assertRedirect(route('patient.dashboard'))
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('categories', ['name' => 'Unauthorized']);
    }

    public function test_admin_and_patient_category_and_booking_pages_render_without_errors(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@medprescribe.com')->firstOrFail();
        $cardiology = Category::where('name', 'Cardiology')->firstOrFail();
        $doctor = Doctor::where('category_id', $cardiology->id)->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200)->assertSee('Medical Categories Directory');
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertStatus(200)->assertSee('Cardiology');
        $this->actingAs($admin)->get(route('admin.categories.create'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.categories.show', $cardiology->id))->assertStatus(200)->assertSee('Dr. Sarah Jenkins');
        $this->actingAs($admin)->get(route('admin.categories.edit', $cardiology->id))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.doctors.create'))->assertStatus(200)->assertSee('Cardiology');
        $this->actingAs($admin)->get(route('admin.doctors.edit', $doctor->id))->assertStatus(200)->assertSee('Cardiology');
        $this->actingAs($admin)->get(route('admin.appointments.index', ['category_id' => $cardiology->id]))->assertStatus(200);
    }
}
