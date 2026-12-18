<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Notification;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionMedicine;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // ==========================================
        // 1. ADMIN ACCOUNT (registration disabled)
        // ==========================================
        $admin = User::create([
            'name' => 'Hospital Administrator',
            'email' => 'admin@medprescribe.com',
            'phone' => '+1 (800) 555-0100',
            'password' => $password,
            'role' => 'admin',
            'status' => 'active',
        ]);

        ActivityLog::record('System Setup', 'System administrator initialized via seeder.', $admin->id);

        // ==========================================
        // 2. DOCTORS (Approved & Pending)
        // ==========================================
        // Doctor 1: Dr. Sarah Jenkins (Cardiology - Approved)
        $docUser1 = User::create([
            'name' => 'Sarah Jenkins',
            'email' => 'doctor@medprescribe.com',
            'phone' => '+1 (555) 234-5678',
            'password' => $password,
            'role' => 'doctor',
            'status' => 'active',
        ]);
        $doctor1 = Doctor::create([
            'user_id' => $docUser1->id,
            'qualification' => 'MBBS, MD (Cardiology), FACC',
            'specialization' => 'Cardiology',
            'department' => 'Cardiovascular Medicine',
            'medical_registration_number' => 'MED-REG-10492',
            'years_of_experience' => 12,
            'approval_status' => 'approved',
        ]);

        // Doctor 2: Dr. Marcus Chen (Neurology - Approved)
        $docUser2 = User::create([
            'name' => 'Marcus Chen',
            'email' => 'marcus.chen@medprescribe.com',
            'phone' => '+1 (555) 345-6789',
            'password' => $password,
            'role' => 'doctor',
            'status' => 'active',
        ]);
        $doctor2 = Doctor::create([
            'user_id' => $docUser2->id,
            'qualification' => 'MBBS, DM (Neurology)',
            'specialization' => 'Neurology',
            'department' => 'Neurosciences',
            'medical_registration_number' => 'MED-REG-23091',
            'years_of_experience' => 8,
            'approval_status' => 'approved',
        ]);

        // Doctor 3: Dr. Emily Davis (Pediatrics - Approved)
        $docUser3 = User::create([
            'name' => 'Emily Davis',
            'email' => 'emily.davis@medprescribe.com',
            'phone' => '+1 (555) 456-7890',
            'password' => $password,
            'role' => 'doctor',
            'status' => 'active',
        ]);
        $doctor3 = Doctor::create([
            'user_id' => $docUser3->id,
            'qualification' => 'MBBS, DCH, FAAP',
            'specialization' => 'Pediatrics',
            'department' => 'Pediatric Medicine',
            'medical_registration_number' => 'MED-REG-39482',
            'years_of_experience' => 6,
            'approval_status' => 'approved',
        ]);

        // Doctor 4: Dr. Robert Wilson (Dermatology - Approved)
        $docUser4 = User::create([
            'name' => 'Robert Wilson',
            'email' => 'robert.wilson@medprescribe.com',
            'phone' => '+1 (555) 567-8901',
            'password' => $password,
            'role' => 'doctor',
            'status' => 'active',
        ]);
        $doctor4 = Doctor::create([
            'user_id' => $docUser4->id,
            'qualification' => 'MBBS, MD (Dermatology)',
            'specialization' => 'Dermatology',
            'department' => 'Dermatology & Skin Care',
            'medical_registration_number' => 'MED-REG-48201',
            'years_of_experience' => 10,
            'approval_status' => 'approved',
        ]);

        // Doctor 5: Dr. Alan Walker (Pending Approval - blocked until Admin approves)
        $docUser5 = User::create([
            'name' => 'Alan Walker',
            'email' => 'pending.doctor@medprescribe.com',
            'phone' => '+1 (555) 678-9012',
            'password' => $password,
            'role' => 'doctor',
            'status' => 'pending',
        ]);
        $doctor5 = Doctor::create([
            'user_id' => $docUser5->id,
            'qualification' => 'MBBS, MS (General Surgery)',
            'specialization' => 'General Surgery',
            'department' => 'Department of Surgery',
            'medical_registration_number' => 'MED-REG-59281',
            'years_of_experience' => 4,
            'approval_status' => 'pending',
        ]);

        // ==========================================
        // 3. PATIENTS
        // ==========================================
        // Patient 1: John Doe (Demo Patient)
        $patientUser1 = User::create([
            'name' => 'John Doe',
            'email' => 'patient@medprescribe.com',
            'phone' => '+1 (555) 111-2233',
            'password' => $password,
            'role' => 'patient',
            'status' => 'active',
        ]);
        $patient1 = Patient::create([
            'user_id' => $patientUser1->id,
            'patient_reference' => 'PAT-2026-0001',
            'full_name' => 'John Doe',
            'date_of_birth' => '1988-05-14',
            'gender' => 'Male',
            'address' => '742 Evergreen Terrace, Springfield',
        ]);

        // Patient 2: Alice Johnson
        $patientUser2 = User::create([
            'name' => 'Alice Johnson',
            'email' => 'alice.johnson@example.com',
            'phone' => '+1 (555) 222-3344',
            'password' => $password,
            'role' => 'patient',
            'status' => 'active',
        ]);
        $patient2 = Patient::create([
            'user_id' => $patientUser2->id,
            'patient_reference' => 'PAT-2026-0002',
            'full_name' => 'Alice Johnson',
            'date_of_birth' => '1992-09-21',
            'gender' => 'Female',
            'address' => '104 Oakwood Avenue, Metro City',
        ]);

        // Patient 3: Michael Brown
        $patientUser3 = User::create([
            'name' => 'Michael Brown',
            'email' => 'michael.brown@example.com',
            'phone' => '+1 (555) 333-4455',
            'password' => $password,
            'role' => 'patient',
            'status' => 'active',
        ]);
        $patient3 = Patient::create([
            'user_id' => $patientUser3->id,
            'patient_reference' => 'PAT-2026-0003',
            'full_name' => 'Michael Brown',
            'date_of_birth' => '1975-11-03',
            'gender' => 'Male',
            'address' => '420 Pine Creek Road, Riverdale',
        ]);

        // Patient 4: Sophia Martinez
        $patientUser4 = User::create([
            'name' => 'Sophia Martinez',
            'email' => 'sophia.martinez@example.com',
            'phone' => '+1 (555) 444-5566',
            'password' => $password,
            'role' => 'patient',
            'status' => 'active',
        ]);
        $patient4 = Patient::create([
            'user_id' => $patientUser4->id,
            'patient_reference' => 'PAT-2026-0004',
            'full_name' => 'Sophia Martinez',
            'date_of_birth' => '1996-03-30',
            'gender' => 'Female',
            'address' => '88 Sunset Boulevard, Westview',
        ]);

        // Patient 5: David Lee
        $patientUser5 = User::create([
            'name' => 'David Lee',
            'email' => 'david.lee@example.com',
            'phone' => '+1 (555) 555-6677',
            'password' => $password,
            'role' => 'patient',
            'status' => 'active',
        ]);
        $patient5 = Patient::create([
            'user_id' => $patientUser5->id,
            'patient_reference' => 'PAT-2026-0005',
            'full_name' => 'David Lee',
            'date_of_birth' => '2001-08-19',
            'gender' => 'Male',
            'address' => '15 Maple Street, Greenfield',
        ]);

        // ==========================================
        // 4. APPOINTMENTS (Multiple across statuses)
        // ==========================================
        $today = Carbon::today();

        // 1. Completed appointment (John Doe with Dr. Sarah Jenkins)
        $appt1 = Appointment::create([
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor1->id,
            'appointment_date' => $today->copy()->subDays(5)->toDateString(),
            'appointment_time' => '10:00 AM',
            'reason' => 'Mild hypertension checkup and recurrent palpitation episodes.',
            'notes' => 'Patient has family history of cardiovascular complications.',
            'status' => 'completed',
        ]);

        // 2. Accepted appointment today (John Doe with Dr. Marcus Chen)
        $appt2 = Appointment::create([
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor2->id,
            'appointment_date' => $today->toDateString(),
            'appointment_time' => '02:30 PM',
            'reason' => 'Chronic migraine assessment and tension headache relief.',
            'notes' => 'Headache frequency increased during computer work.',
            'status' => 'accepted',
        ]);

        // 3. Pending request (John Doe with Dr. Emily Davis)
        $appt3 = Appointment::create([
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor3->id,
            'appointment_date' => $today->copy()->addDays(2)->toDateString(),
            'appointment_time' => '11:00 AM',
            'reason' => 'Pediatric wellness consultation for family member.',
            'notes' => 'Vaccination record review.',
            'status' => 'pending',
        ]);

        // 4. Accepted future appointment (Alice Johnson with Dr. Sarah Jenkins)
        $appt4 = Appointment::create([
            'patient_id' => $patient2->id,
            'doctor_id' => $doctor1->id,
            'appointment_date' => $today->copy()->addDays(3)->toDateString(),
            'appointment_time' => '09:30 AM',
            'reason' => 'Quarterly cholesterol and lipid panel evaluation.',
            'status' => 'accepted',
        ]);

        // 5. Completed appointment (Michael Brown with Dr. Robert Wilson)
        $appt5 = Appointment::create([
            'patient_id' => $patient3->id,
            'doctor_id' => $doctor4->id,
            'appointment_date' => $today->copy()->subDays(10)->toDateString(),
            'appointment_time' => '03:00 PM',
            'reason' => 'Eczema flare-up on forearms and persistent dry skin.',
            'status' => 'completed',
        ]);

        // 6. Rejected appointment (Sophia Martinez with Dr. Sarah Jenkins)
        $appt6 = Appointment::create([
            'patient_id' => $patient4->id,
            'doctor_id' => $doctor1->id,
            'appointment_date' => $today->copy()->subDays(2)->toDateString(),
            'appointment_time' => '04:00 PM',
            'reason' => 'Emergency ECG consultation.',
            'rejection_reason' => 'Doctor scheduled in surgical ICU emergency. Advised immediate ER visit.',
            'status' => 'rejected',
        ]);

        // 7. Pending request (David Lee with Dr. Sarah Jenkins)
        $appt7 = Appointment::create([
            'patient_id' => $patient5->id,
            'doctor_id' => $doctor1->id,
            'appointment_date' => $today->copy()->addDays(1)->toDateString(),
            'appointment_time' => '10:30 AM',
            'reason' => 'Sports fitness cardiovascular clearance check.',
            'status' => 'pending',
        ]);

        // ==========================================
        // 5. PRESCRIPTIONS & MEDICINES
        // ==========================================
        // Prescription 1: For John Doe by Dr. Sarah Jenkins (Hypertension)
        $rx1 = Prescription::create([
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor1->id,
            'appointment_id' => $appt1->id,
            'prescription_date' => $today->copy()->subDays(5)->toDateString(),
            'diagnosis_notes' => 'Stage 1 Essential Hypertension. Resting BP 142/92 mmHg. Low-sodium diet advised along with 30 minutes daily aerobic exercise.',
            'follow_up_date' => $today->copy()->addDays(9)->toDateString(), // Upcoming
        ]);

        PrescriptionMedicine::create([
            'prescription_id' => $rx1->id,
            'medicine_name' => 'Amlodipine Besylate',
            'dosage' => '5mg',
            'frequency' => 'Once daily in morning (1-0-0)',
            'duration' => '30 days',
            'instructions' => 'Take before breakfast with water.',
        ]);

        PrescriptionMedicine::create([
            'prescription_id' => $rx1->id,
            'medicine_name' => 'Telmisartan Tablets',
            'dosage' => '40mg',
            'frequency' => 'Once daily at night (0-0-1)',
            'duration' => '30 days',
            'instructions' => 'Take after dinner.',
        ]);

        PrescriptionMedicine::create([
            'prescription_id' => $rx1->id,
            'medicine_name' => 'Fish Oil / Omega-3 Supplements',
            'dosage' => '1000mg',
            'frequency' => 'Twice daily after food (1-0-1)',
            'duration' => '60 days',
            'instructions' => 'Take with main meals.',
        ]);

        // Prescription 2: For Michael Brown by Dr. Robert Wilson (Dermatology)
        $rx2 = Prescription::create([
            'patient_id' => $patient3->id,
            'doctor_id' => $doctor4->id,
            'appointment_id' => $appt5->id,
            'prescription_date' => $today->copy()->subDays(10)->toDateString(),
            'diagnosis_notes' => 'Subacute Atopic Dermatitis with cutaneous xerosis. Advised non-soap gentle cleansers and avoidance of hot showers.',
            'follow_up_date' => $today->toDateString(), // Due Today!
        ]);

        PrescriptionMedicine::create([
            'prescription_id' => $rx2->id,
            'medicine_name' => 'Hydrocortisone 1% Cream',
            'dosage' => 'Thin film',
            'frequency' => 'Twice daily topically',
            'duration' => '7 days',
            'instructions' => 'Apply gently over affected patches.',
        ]);

        PrescriptionMedicine::create([
            'prescription_id' => $rx2->id,
            'medicine_name' => 'Cetirizine Hydrochloride',
            'dosage' => '10mg',
            'frequency' => 'Once at bedtime (0-0-1)',
            'duration' => '10 days',
            'instructions' => 'For pruritus and nocturnal itch relief.',
        ]);

        // Prescription 3: Historical Prescription for John Doe (Past Antibiotic)
        $rx3 = Prescription::create([
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor1->id,
            'appointment_id' => null,
            'prescription_date' => $today->copy()->subMonths(2)->toDateString(),
            'diagnosis_notes' => 'Acute bacterial pharyngitis and throat discomfort. Vitals normal.',
            'follow_up_date' => $today->copy()->subMonths(2)->addDays(7)->toDateString(), // Completed
        ]);

        PrescriptionMedicine::create([
            'prescription_id' => $rx3->id,
            'medicine_name' => 'Amoxicillin-Clavulanate 625mg',
            'dosage' => '625mg',
            'frequency' => 'Twice daily after meals (1-0-1)',
            'duration' => '5 days',
            'instructions' => 'Complete full 5-day antibiotic course.',
        ]);

        PrescriptionMedicine::create([
            'prescription_id' => $rx3->id,
            'medicine_name' => 'Paracetamol 650mg',
            'dosage' => '650mg',
            'frequency' => 'SOS / As needed for fever > 100°F',
            'duration' => '3 days',
            'instructions' => 'Maintain 6-hour gap between doses.',
        ]);

        // Prescription 4: For Alice Johnson by Dr. Marcus Chen (Overdue follow-up)
        $rx4 = Prescription::create([
            'patient_id' => $patient2->id,
            'doctor_id' => $doctor2->id,
            'appointment_id' => null,
            'prescription_date' => $today->copy()->subDays(20)->toDateString(),
            'diagnosis_notes' => 'Cervical radiculopathy and postural muscular spasm.',
            'follow_up_date' => $today->copy()->subDays(3)->toDateString(), // Overdue!
        ]);

        PrescriptionMedicine::create([
            'prescription_id' => $rx4->id,
            'medicine_name' => 'Pregabalin 75mg',
            'dosage' => '75mg',
            'frequency' => 'Once daily at night (0-0-1)',
            'duration' => '14 days',
            'instructions' => 'May cause mild drowsiness.',
        ]);

        // ==========================================
        // 6. FOLLOW-UPS (Syncing statuses)
        // ==========================================
        // 1. Upcoming for John Doe (Rx1)
        FollowUp::create([
            'prescription_id' => $rx1->id,
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor1->id,
            'follow_up_date' => $rx1->follow_up_date,
            'status' => 'upcoming',
        ]);

        // 2. Due Today for Michael Brown (Rx2)
        FollowUp::create([
            'prescription_id' => $rx2->id,
            'patient_id' => $patient3->id,
            'doctor_id' => $doctor4->id,
            'follow_up_date' => $rx2->follow_up_date,
            'status' => 'due_today',
        ]);

        // 3. Completed for John Doe (Rx3)
        FollowUp::create([
            'prescription_id' => $rx3->id,
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor1->id,
            'follow_up_date' => $rx3->follow_up_date,
            'status' => 'completed',
            'completed_at' => $today->copy()->subMonths(2)->addDays(7),
        ]);

        // 4. Overdue for Alice Johnson (Rx4)
        FollowUp::create([
            'prescription_id' => $rx4->id,
            'patient_id' => $patient2->id,
            'doctor_id' => $doctor2->id,
            'follow_up_date' => $rx4->follow_up_date,
            'status' => 'overdue',
        ]);

        // ==========================================
        // 7. NOTIFICATIONS
        // ==========================================
        // Admin Notifications
        Notification::createNotification(
            $admin->id,
            'New Doctor Registration Pending',
            'Dr. Alan Walker (General Surgery, Reg No: MED-REG-59281) has registered and requires license verification.',
            route('admin.doctors.approvals')
        );

        Notification::createNotification(
            $admin->id,
            'New Patient Registration',
            'Patient John Doe (PAT-2026-0001) has completed electronic registration.',
            route('admin.patients.show', $patient1->id)
        );

        // Doctor Notifications
        Notification::createNotification(
            $docUser1->id,
            'New Appointment Request',
            'Patient David Lee requested a consultation on ' . $appt7->appointment_date->format('M d, Y') . ' at 10:30 AM.',
            route('doctor.appointments.requests')
        );

        Notification::createNotification(
            $docUser1->id,
            'Appointment Cancelled by Patient',
            'Patient Sophia Martinez cancelled the scheduled consultation.',
            route('doctor.appointments.my')
        );

        // Patient Notifications
        Notification::createNotification(
            $patientUser1->id,
            'Appointment Confirmed',
            'Dr. Marcus Chen has confirmed your appointment for today at 02:30 PM.',
            route('patient.appointments.index')
        );

        Notification::createNotification(
            $patientUser1->id,
            'New Prescription Issued',
            'Dr. Sarah Jenkins has issued prescription ' . $rx1->getPrescriptionCode() . ' with follow-up scheduled.',
            route('patient.prescriptions.show', $rx1->id)
        );

        Notification::createNotification(
            $patientUser1->id,
            'Upcoming Follow-up Reminder',
            'You have a scheduled cardiology follow-up with Dr. Sarah Jenkins on ' . Carbon::parse($rx1->follow_up_date)->format('M d, Y') . '.',
            route('patient.follow-ups.index')
        );

        // ==========================================
        // 8. ACTIVITY LOGS
        // ==========================================
        ActivityLog::record('Doctor Approved', 'Admin approved Dr. Sarah Jenkins (Cardiology).', $admin->id);
        ActivityLog::record('Appointment Booked', 'John Doe scheduled consultation with Dr. Sarah Jenkins.', $patientUser1->id);
        ActivityLog::record('Prescription Created', 'Dr. Sarah Jenkins issued prescription RX-2026-00001 to John Doe.', $docUser1->id);
        ActivityLog::record('Doctor Applied', 'Dr. Alan Walker submitted practitioner credentials for review.', $docUser5->id);
    }
}
