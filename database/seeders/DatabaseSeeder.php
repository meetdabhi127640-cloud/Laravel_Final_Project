<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the default Admin, 10 medical categories + approved doctors, and demo clinical records.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@medprescribe.com'],
            [
                'name' => 'Hospital Administrator',
                'phone' => '+1 (800) 555-0100',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        if ($admin->wasRecentlyCreated) {
            ActivityLog::record('System Setup', 'Default administrator account initialized via seeder.', $admin->id);
        }

        $this->call([
            CategorySeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
