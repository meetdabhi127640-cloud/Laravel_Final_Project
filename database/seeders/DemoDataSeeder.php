<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\Category;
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

class DemoDataSeeder extends Seeder
{
    /**
     * Seed realistic demonstration data across Admin, Doctor, and Patient portals.
     */
    public function run(): void
    {
        $password = Hash::make('password123');
        $admin = User::where('role', 'admin')->first();

        $orthopedics = Category::where('slug', 'orthopedics')->first();
        $pediatrics = Category::where('slug', 'pediatrics')->first();

        // 1. Seed 2 Pending Doctor Applications (for Admin Approvals Demo)
        $pendingDoctorsData = [
            [
                'name' => 'Alan Walker',
                'email' => 'pending.doctor@medprescribe.com',
                'phone' => '+1 (555) 612-8840',
                'category' => $orthopedics,
                'qualification' => 'MBBS, MS (Orthopedics)',
                'reg_no' => 'MED-REG-88321',
                'experience' => 5,
            ],
            [
                'name' => 'Kavita Iyer',
                'email' => 'kavita.pending@medprescribe.com',
                'phone' => '+1 (555) 612-8895',
                'category' => $pediatrics,
                'qualification' => 'MBBS, MD (Pediatrics)',
                'reg_no' => 'MED-REG-88450',
                'experience' => 7,
            ],
        ];

        foreach ($pendingDoctorsData as $pd) {
            $pendingUser = User::firstOrCreate(
                ['email' => $pd['email']],
                [
                    'name' => $pd['name'],
                    'phone' => $pd['phone'],
                    'password' => $password,
                    'role' => 'doctor',
                    'status' => 'pending',
                ]
            );

            $pendingDoctor = Doctor::updateOrCreate(
                ['user_id' => $pendingUser->id],
                [
                    'category_id' => $pd['category']?->id,
                    'qualification' => $pd['qualification'],
                    'specialization' => $pd['category']?->name ?? 'General Medicine',
                    'department' => $pd['category']?->department ?? 'Internal & General Medicine',
                    'medical_registration_number' => $pd['reg_no'],
                    'years_of_experience' => $pd['experience'],
                    'approval_status' => 'pending',
                ]
            );

            if ($pendingDoctor->wasRecentlyCreated && $admin) {
                Notification::createNotification(
                    $admin->id,
                    'New Doctor Registration Pending Approval',
                    "Dr. {$pendingUser->name} ({$pendingDoctor->specialization}, Reg No: {$pendingDoctor->medical_registration_number}) awaits verification.",
                    route('admin.doctors.approvals')
                );
            }
        }

        // 2. Seed 5 Patients (including Default Patient: patient@medprescribe.com)
        $patientsSeed = [
            [
                'name' => 'Aarav Patel',
                'email' => 'patient@medprescribe.com',
                'phone' => '+91 98250 11201',
                'reference' => 'PAT-2026-0001',
                'dob' => '1996-05-14',
                'gender' => 'Male',
                'address' => '12 Satellite Road, Ahmedabad, Gujarat',
            ],
            [
                'name' => 'Riya Deshmukh',
                'email' => 'riya.deshmukh@medprescribe.com',
                'phone' => '+91 98250 22302',
                'reference' => 'PAT-2026-0002',
                'dob' => '1999-08-22',
                'gender' => 'Female',
                'address' => '45 Koregaon Park, Pune, Maharashtra',
            ],
            [
                'name' => 'Kabir Mehta',
                'email' => 'kabir.mehta@medprescribe.com',
                'phone' => '+91 98250 33403',
                'reference' => 'PAT-2026-0003',
                'dob' => '1984-11-03',
                'gender' => 'Male',
                'address' => '88 Kalawad Road, Rajkot, Gujarat',
            ],
            [
                'name' => 'Ananya Joshi',
                'email' => 'ananya.joshi@medprescribe.com',
                'phone' => '+91 98250 44504',
                'reference' => 'PAT-2026-0004',
                'dob' => '1992-02-19',
                'gender' => 'Female',
                'address' => '19 Alkapuri Society, Vadodara, Gujarat',
            ],
            [
                'name' => 'Suresh Verma',
                'email' => 'suresh.verma@medprescribe.com',
                'phone' => '+91 98250 55605',
                'reference' => 'PAT-2026-0005',
                'dob' => '1968-07-09',
                'gender' => 'Male',
                'address' => '7 Race Course Road, Surat, Gujarat',
            ],
        ];

        $patients = [];
        foreach ($patientsSeed as $pData) {
            $pUser = User::firstOrCreate(
                ['email' => $pData['email']],
                [
                    'name' => $pData['name'],
                    'phone' => $pData['phone'],
                    'password' => $password,
                    'role' => 'patient',
                    'status' => 'active',
                ]
            );

            $patients[$pData['email']] = Patient::firstOrCreate(
                ['user_id' => $pUser->id],
                [
                    'patient_reference' => $pData['reference'],
                    'full_name' => $pData['name'],
                    'date_of_birth' => $pData['dob'],
                    'gender' => $pData['gender'],
                    'address' => $pData['address'],
                ]
            );
        }

        // Only populate demo clinical records once so re-seeding stays idempotent
        if (Appointment::count() > 0 || Prescription::count() > 0) {
            return;
        }

        $defaultPatient = $patients['patient@medprescribe.com'];
        $riya = $patients['riya.deshmukh@medprescribe.com'];
        $kabir = $patients['kabir.mehta@medprescribe.com'];
        $ananya = $patients['ananya.joshi@medprescribe.com'];
        $suresh = $patients['suresh.verma@medprescribe.com'];

        $defaultDoctor = Doctor::whereHas('user', fn ($q) => $q->where('email', 'doctor@medprescribe.com'))->first();
        $neuroDoctor = Doctor::whereHas('user', fn ($q) => $q->where('email', 'marcus.chen@medprescribe.com'))->first();
        $pediatricDoctor = Doctor::whereHas('user', fn ($q) => $q->where('email', 'emily.davis@medprescribe.com'))->first();
        $dermDoctor = Doctor::whereHas('user', fn ($q) => $q->where('email', 'robert.wilson@medprescribe.com'))->first();
        $orthoDoctor = Doctor::whereHas('user', fn ($q) => $q->where('email', 'vikram.patel@medprescribe.com'))->first();
        $eyeDoctor = Doctor::whereHas('user', fn ($q) => $q->where('email', 'daniel.brooks@medprescribe.com'))->first();
        $entDoctor = Doctor::whereHas('user', fn ($q) => $q->where('email', 'ayesha.khan@medprescribe.com'))->first();
        $generalDoctor = Doctor::whereHas('user', fn ($q) => $q->where('email', 'meera.nair@medprescribe.com'))->first();

        if (!$defaultDoctor || !$generalDoctor) {
            return;
        }

        $today = Carbon::today();

        // 3. Today's Confirmed Appointments & Upcoming / Pending Appointments
        Appointment::create([
            'patient_id' => $defaultPatient->id,
            'doctor_id' => $defaultDoctor->id,
            'category_id' => $defaultDoctor->category_id,
            'appointment_date' => $today->toDateString(),
            'appointment_time' => '10:00 AM',
            'reason' => 'Chest discomfort and blood pressure review',
            'notes' => 'Morning BP reading was 138/88 mmHg.',
            'status' => 'accepted',
        ]);

        Appointment::create([
            'patient_id' => $riya->id,
            'doctor_id' => $defaultDoctor->id,
            'category_id' => $defaultDoctor->category_id,
            'appointment_date' => $today->toDateString(),
            'appointment_time' => '11:30 AM',
            'reason' => 'ECG and mild palpitations evaluation',
            'notes' => 'Bringing previous lab lipid profile.',
            'status' => 'accepted',
        ]);

        // Pending Requests
        Appointment::create([
            'patient_id' => $defaultPatient->id,
            'doctor_id' => $generalDoctor->id,
            'category_id' => $generalDoctor->category_id,
            'appointment_date' => $today->copy()->addDay()->toDateString(),
            'appointment_time' => '09:30 AM',
            'reason' => 'Seasonal fever and general weakness',
            'notes' => 'Low-grade fever for the past 2 days.',
            'status' => 'pending',
        ]);

        if ($dermDoctor) {
            Appointment::create([
                'patient_id' => $defaultPatient->id,
                'doctor_id' => $dermDoctor->id,
                'category_id' => $dermDoctor->category_id,
                'appointment_date' => $today->copy()->addDays(2)->toDateString(),
                'appointment_time' => '03:30 PM',
                'reason' => 'Dry skin and scalp sensitivity consultation',
                'notes' => 'Persisting for one week.',
                'status' => 'pending',
            ]);
        }

        if ($entDoctor) {
            Appointment::create([
                'patient_id' => $suresh->id,
                'doctor_id' => $defaultDoctor->id,
                'category_id' => $defaultDoctor->category_id,
                'appointment_date' => $today->copy()->subDays(2)->toDateString(),
                'appointment_time' => '04:00 PM',
                'reason' => 'Routine cardiac checkup',
                'rejection_reason' => 'Doctor attending emergency cardiac procedure during requested slot.',
                'status' => 'rejected',
            ]);
        }

        Appointment::create([
            'patient_id' => $kabir->id,
            'doctor_id' => $defaultDoctor->id,
            'category_id' => $defaultDoctor->category_id,
            'appointment_date' => $today->copy()->addDays(2)->toDateString(),
            'appointment_time' => '02:00 PM',
            'reason' => 'Hypertension medication dosage review',
            'notes' => 'Need refill assessment.',
            'status' => 'pending',
        ]);

        Appointment::create([
            'patient_id' => $ananya->id,
            'doctor_id' => $defaultDoctor->id,
            'category_id' => $defaultDoctor->category_id,
            'appointment_date' => $today->copy()->addDays(3)->toDateString(),
            'appointment_time' => '03:00 PM',
            'reason' => 'Preventive cardiac health screening',
            'notes' => null,
            'status' => 'pending',
        ]);

        // Future Confirmed Appointments
        if ($neuroDoctor) {
            Appointment::create([
                'patient_id' => $defaultPatient->id,
                'doctor_id' => $neuroDoctor->id,
                'category_id' => $neuroDoctor->category_id,
                'appointment_date' => $today->copy()->addDays(4)->toDateString(),
                'appointment_time' => '10:30 AM',
                'reason' => 'Recurring migraine headache consultation',
                'notes' => 'Triggered after long screen hours.',
                'status' => 'accepted',
            ]);
        }

        if ($orthoDoctor) {
            Appointment::create([
                'patient_id' => $suresh->id,
                'doctor_id' => $orthoDoctor->id,
                'category_id' => $orthoDoctor->category_id,
                'appointment_date' => $today->copy()->addDays(2)->toDateString(),
                'appointment_time' => '04:00 PM',
                'reason' => 'Right knee joint pain and stiffness',
                'notes' => 'Discomfort while climbing stairs.',
                'status' => 'accepted',
            ]);
        }

        if ($entDoctor) {
            Appointment::create([
                'patient_id' => $kabir->id,
                'doctor_id' => $entDoctor->id,
                'category_id' => $entDoctor->category_id,
                'appointment_date' => $today->copy()->subDays(3)->toDateString(),
                'appointment_time' => '04:30 PM',
                'reason' => 'Sinus congestion checkup',
                'rejection_reason' => 'Cancelled by patient.',
                'status' => 'cancelled',
            ]);
        }

        // 4. Completed Consultations + Prescriptions + Medicines + Follow-ups (last 4 months for rich charts)
        $completedConsultations = [
            [
                'patient' => $defaultPatient,
                'doctor' => $defaultDoctor,
                'date' => $today->copy()->subDays(12),
                'time' => '09:00 AM',
                'reason' => 'Initial blood pressure and cardiac checkup',
                'diagnosis' => 'Stage 1 Essential Hypertension with mild dyslipidemia. Advised low-sodium diet and 30 min daily brisk walk.',
                'follow_up_date' => $today->copy(),
                'follow_up_status' => 'due_today',
                'medicines' => [
                    ['Amlodipine', '5mg', '0-0-1', '30 days', 'Take once daily at night after dinner'],
                    ['Atorvastatin', '10mg', '0-0-1', '30 days', 'Take at bedtime'],
                    ['Pantoprazole', '40mg', '1-0-0', '15 days', 'Take 30 minutes before breakfast'],
                ],
            ],
            [
                'patient' => $defaultPatient,
                'doctor' => $generalDoctor,
                'date' => $today->copy()->subMonth(),
                'time' => '11:00 AM',
                'reason' => 'Annual health and fasting glucose review',
                'diagnosis' => 'Mild Vitamin D deficiency and borderline fasting glucose. Advised balanced diet and hydration.',
                'follow_up_date' => $today->copy()->addDays(5),
                'follow_up_status' => 'upcoming',
                'medicines' => [
                    ['Metformin', '500mg', '1-0-0', '30 days', 'Take after breakfast'],
                    ['Vitamin D3', '60000 IU', 'Once weekly', '8 weeks', 'Take after lunch with milk'],
                    ['Paracetamol', '650mg', 'SOS', '5 days', 'Only if fever or body ache occurs'],
                ],
            ],
            [
                'patient' => $kabir,
                'doctor' => $defaultDoctor,
                'date' => $today->copy()->subDays(4),
                'time' => '10:00 AM',
                'reason' => 'Cholesterol and ECG evaluation',
                'diagnosis' => 'Normal sinus rhythm on ECG. Mildly elevated LDL cholesterol managed with statin therapy.',
                'follow_up_date' => $today->copy()->addDays(4),
                'follow_up_status' => 'upcoming',
                'medicines' => [
                    ['Atorvastatin', '10mg', '0-0-1', '30 days', 'Take daily after dinner'],
                    ['Aspirin', '75mg', '0-1-0', '30 days', 'Take after lunch'],
                ],
            ],
            [
                'patient' => $riya,
                'doctor' => $dermDoctor ?? $defaultDoctor,
                'date' => $today->copy()->subMonths(1)->subDays(10),
                'time' => '02:30 PM',
                'reason' => 'Allergic skin rash and itching',
                'diagnosis' => 'Acute contact dermatitis on forearms. Advised avoiding scented soaps.',
                'follow_up_date' => $today->copy()->subDays(3),
                'follow_up_status' => 'overdue',
                'medicines' => [
                    ['Cetirizine', '10mg', '0-0-1', '10 days', 'Take at bedtime'],
                    ['Hydrocortisone Cream 1%', 'Topical', '1-0-1', '7 days', 'Apply thin layer on affected area'],
                ],
            ],
            [
                'patient' => $ananya,
                'doctor' => $pediatricDoctor ?? $generalDoctor,
                'date' => $today->copy()->subMonths(3),
                'time' => '03:30 PM',
                'reason' => 'Upper respiratory infection checkup',
                'diagnosis' => 'Acute viral pharyngitis with mild throat congestion. Steam inhalation advised.',
                'follow_up_date' => $today->copy()->subMonths(2),
                'follow_up_status' => 'completed',
                'medicines' => [
                    ['Azithromycin', '500mg', '1-0-0', '5 days', 'Take 1 hour after breakfast'],
                    ['Paracetamol', '650mg', '1-0-1', '5 days', 'Take after meals'],
                    ['Pantoprazole', '40mg', '1-0-0', '5 days', 'Take before breakfast'],
                ],
            ],
            [
                'patient' => $suresh,
                'doctor' => $eyeDoctor ?? $generalDoctor,
                'date' => $today->copy()->subDays(5),
                'time' => '09:30 AM',
                'reason' => 'Eye dryness and blurred near vision',
                'diagnosis' => 'Dry eye syndrome with mild presbyopia. Prescribed lubricating eye drops and eye rest.',
                'follow_up_date' => $today->copy()->addDays(7),
                'follow_up_status' => 'upcoming',
                'medicines' => [
                    ['Carboxymethylcellulose Eye Drops', '1 drop', '1-1-1', '30 days', 'Instill 1 drop in both eyes'],
                    ['Multivitamin & Lutein', '1 tablet', '0-1-0', '30 days', 'Take after lunch'],
                ],
            ],
        ];

        foreach ($completedConsultations as $item) {
            $appt = Appointment::create([
                'patient_id' => $item['patient']->id,
                'doctor_id' => $item['doctor']->id,
                'category_id' => $item['doctor']->category_id,
                'appointment_date' => $item['date']->toDateString(),
                'appointment_time' => $item['time'],
                'reason' => $item['reason'],
                'status' => 'completed',
            ]);

            $rx = Prescription::create([
                'patient_id' => $item['patient']->id,
                'doctor_id' => $item['doctor']->id,
                'appointment_id' => $appt->id,
                'prescription_date' => $item['date']->toDateString(),
                'diagnosis_notes' => $item['diagnosis'],
                'follow_up_date' => $item['follow_up_date']->toDateString(),
            ]);

            foreach ($item['medicines'] as [$medName, $dosage, $freq, $duration, $instr]) {
                PrescriptionMedicine::create([
                    'prescription_id' => $rx->id,
                    'medicine_name' => $medName,
                    'dosage' => $dosage,
                    'frequency' => $freq,
                    'duration' => $duration,
                    'instructions' => $instr,
                ]);
            }

            FollowUp::create([
                'prescription_id' => $rx->id,
                'patient_id' => $item['patient']->id,
                'doctor_id' => $item['doctor']->id,
                'follow_up_date' => $item['follow_up_date']->toDateString(),
                'status' => $item['follow_up_status'],
                'completed_at' => $item['follow_up_status'] === 'completed' ? $item['follow_up_date']->copy()->setHour(11) : null,
            ]);
        }

        // 5. Notifications & Audit Logs for Demo Accounts
        Notification::createNotification(
            $defaultDoctor->user_id,
            'New Appointment Requests Waiting',
            'You have 2 pending consultation requests from Kabir Mehta and Ananya Joshi.',
            route('doctor.appointments.requests')
        );

        Notification::createNotification(
            $defaultPatient->user_id,
            'Appointment Confirmed',
            "Dr. {$defaultDoctor->user->name} confirmed your Cardiology consultation for today at 10:00 AM.",
            route('patient.appointments.index')
        );

        Notification::createNotification(
            $defaultPatient->user_id,
            'Follow-up Reminder Due Today',
            "Your Cardiology follow-up with Dr. {$defaultDoctor->user->name} is due today.",
            route('patient.follow-ups.index')
        );

        ActivityLog::record('Demo Data Seeded', 'Initialized demo patients, appointments, prescriptions, medicines, and follow-ups.', $admin?->id);
    }
}
