<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CategorySeeder extends Seeder
{
    /**
     * Seed 10 pre-configured medical categories and one approved specialist doctor per category.
     */
    public function run(): void
    {
        $password = Hash::make('password123');

        $categoriesWithDoctors = [
            [
                'category' => [
                    'name' => 'Cardiology',
                    'slug' => 'cardiology',
                    'department' => 'Cardiovascular Medicine',
                    'description' => 'Heart, hypertension, arrhythmia, and cardiovascular care.',
                    'icon' => 'bi-heart-pulse',
                    'is_active' => true,
                ],
                'doctor' => [
                    'name' => 'Sarah Jenkins',
                    'email' => 'doctor@medprescribe.com',
                    'phone' => '+1 (555) 234-5678',
                    'qualification' => 'MBBS, MD (Cardiology), FACC',
                    'medical_registration_number' => 'MED-REG-10492',
                    'years_of_experience' => 12,
                ],
            ],
            [
                'category' => [
                    'name' => 'Neurology',
                    'slug' => 'neurology',
                    'department' => 'Neurosciences',
                    'description' => 'Brain, spinal cord, migraine, epilepsy, and nerve disorders.',
                    'icon' => 'bi-activity',
                    'is_active' => true,
                ],
                'doctor' => [
                    'name' => 'Marcus Chen',
                    'email' => 'marcus.chen@medprescribe.com',
                    'phone' => '+1 (555) 345-6789',
                    'qualification' => 'MBBS, DM (Neurology)',
                    'medical_registration_number' => 'MED-REG-23091',
                    'years_of_experience' => 8,
                ],
            ],
            [
                'category' => [
                    'name' => 'Pediatrics',
                    'slug' => 'pediatrics',
                    'department' => 'Pediatric Medicine',
                    'description' => 'Infant, child, and adolescent preventive and acute care.',
                    'icon' => 'bi-emoji-smile',
                    'is_active' => true,
                ],
                'doctor' => [
                    'name' => 'Emily Davis',
                    'email' => 'emily.davis@medprescribe.com',
                    'phone' => '+1 (555) 456-7890',
                    'qualification' => 'MBBS, DCH, FAAP',
                    'medical_registration_number' => 'MED-REG-39482',
                    'years_of_experience' => 6,
                ],
            ],
            [
                'category' => [
                    'name' => 'Dermatology',
                    'slug' => 'dermatology',
                    'department' => 'Dermatology & Skin Care',
                    'description' => 'Skin, hair, nail conditions, allergies, and dermatologic care.',
                    'icon' => 'bi-bandaid',
                    'is_active' => true,
                ],
                'doctor' => [
                    'name' => 'Robert Wilson',
                    'email' => 'robert.wilson@medprescribe.com',
                    'phone' => '+1 (555) 567-8901',
                    'qualification' => 'MBBS, MD (Dermatology)',
                    'medical_registration_number' => 'MED-REG-48201',
                    'years_of_experience' => 10,
                ],
            ],
            [
                'category' => [
                    'name' => 'Orthopedics',
                    'slug' => 'orthopedics',
                    'department' => 'Orthopedics & Trauma',
                    'description' => 'Bones, joints, fractures, spine care, and sports injuries.',
                    'icon' => 'bi-universal-access',
                    'is_active' => true,
                ],
                'doctor' => [
                    'name' => 'Vikram Patel',
                    'email' => 'vikram.patel@medprescribe.com',
                    'phone' => '+1 (555) 678-9012',
                    'qualification' => 'MBBS, MS (Orthopedics)',
                    'medical_registration_number' => 'MED-REG-51904',
                    'years_of_experience' => 11,
                ],
            ],
            [
                'category' => [
                    'name' => 'Gynecology & Obstetrics',
                    'slug' => 'gynecology-obstetrics',
                    'department' => 'Women & Maternal Health',
                    'description' => 'Women health, antenatal checkups, and reproductive care.',
                    'icon' => 'bi-gender-female',
                    'is_active' => true,
                ],
                'doctor' => [
                    'name' => 'Priya Sharma',
                    'email' => 'priya.sharma@medprescribe.com',
                    'phone' => '+1 (555) 789-0123',
                    'qualification' => 'MBBS, MD (OB-GYN)',
                    'medical_registration_number' => 'MED-REG-60318',
                    'years_of_experience' => 9,
                ],
            ],
            [
                'category' => [
                    'name' => 'Ophthalmology',
                    'slug' => 'ophthalmology',
                    'department' => 'Eye Care & Vision',
                    'description' => 'Comprehensive vision testing, cataract, and eye disorders.',
                    'icon' => 'bi-eye',
                    'is_active' => true,
                ],
                'doctor' => [
                    'name' => 'Daniel Brooks',
                    'email' => 'daniel.brooks@medprescribe.com',
                    'phone' => '+1 (555) 890-1234',
                    'qualification' => 'MBBS, MS (Ophthalmology)',
                    'medical_registration_number' => 'MED-REG-72450',
                    'years_of_experience' => 7,
                ],
            ],
            [
                'category' => [
                    'name' => 'ENT (Ear, Nose & Throat)',
                    'slug' => 'ent-ear-nose-throat',
                    'department' => 'Otolaryngology (ENT)',
                    'description' => 'Ear, sinus, throat infections, voice, and hearing care.',
                    'icon' => 'bi-ear',
                    'is_active' => true,
                ],
                'doctor' => [
                    'name' => 'Ayesha Khan',
                    'email' => 'ayesha.khan@medprescribe.com',
                    'phone' => '+1 (555) 901-2345',
                    'qualification' => 'MBBS, MS (ENT)',
                    'medical_registration_number' => 'MED-REG-83129',
                    'years_of_experience' => 8,
                ],
            ],
            [
                'category' => [
                    'name' => 'Psychiatry',
                    'slug' => 'psychiatry',
                    'department' => 'Mental Health & Behavioral Sciences',
                    'description' => 'Anxiety, depression, sleep disorders, and behavioral therapy.',
                    'icon' => 'bi-peace',
                    'is_active' => true,
                ],
                'doctor' => [
                    'name' => 'Nathan Foster',
                    'email' => 'nathan.foster@medprescribe.com',
                    'phone' => '+1 (555) 210-3456',
                    'qualification' => 'MBBS, MD (Psychiatry)',
                    'medical_registration_number' => 'MED-REG-91247',
                    'years_of_experience' => 10,
                ],
            ],
            [
                'category' => [
                    'name' => 'General Medicine',
                    'slug' => 'general-medicine',
                    'department' => 'Internal & General Medicine',
                    'description' => 'Primary care, diabetes, fever, infections, and routine health checks.',
                    'icon' => 'bi-hospital',
                    'is_active' => true,
                ],
                'doctor' => [
                    'name' => 'Meera Nair',
                    'email' => 'meera.nair@medprescribe.com',
                    'phone' => '+1 (555) 321-4567',
                    'qualification' => 'MBBS, MD (Internal Medicine)',
                    'medical_registration_number' => 'MED-REG-95803',
                    'years_of_experience' => 14,
                ],
            ],
        ];

        $createdCount = 0;

        foreach ($categoriesWithDoctors as $entry) {
            $categoryData = $entry['category'];
            $doctorData = $entry['doctor'];

            $category = Category::updateOrCreate(
                ['slug' => $categoryData['slug']],
                [
                    'name' => $categoryData['name'],
                    'department' => $categoryData['department'],
                    'description' => $categoryData['description'],
                    'icon' => $categoryData['icon'],
                    'is_active' => $categoryData['is_active'],
                ]
            );

            $user = User::firstOrCreate(
                ['email' => $doctorData['email']],
                [
                    'name' => $doctorData['name'],
                    'phone' => $doctorData['phone'],
                    'password' => $password,
                    'role' => 'doctor',
                    'status' => 'active',
                ]
            );

            $doctor = Doctor::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'category_id' => $category->id,
                    'qualification' => $doctorData['qualification'],
                    'specialization' => $category->name,
                    'department' => $category->department,
                    'medical_registration_number' => $doctorData['medical_registration_number'],
                    'years_of_experience' => $doctorData['years_of_experience'],
                    'approval_status' => 'approved',
                ]
            );

            if ($doctor->wasRecentlyCreated) {
                $createdCount++;
            }
        }

        if ($createdCount > 0) {
            ActivityLog::record(
                'Categories & Doctors Seeded',
                "Initialized 10 medical categories and {$createdCount} approved specialist doctors."
            );
        }
    }
}
