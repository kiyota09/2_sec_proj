<?php

// ============================================
// FILE LOCATION: database/seeders/DatabaseSeeder.php
// PURPOSE: Application seed entrypoint. Seeds the HR users needed for
// interviewing/review, then the organization structure (departments,
// positions, job postings, applicants) and the onboarding templates.
// ============================================

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->seedUsers();

        $this->call([
            OrganizationSeeder::class,
            OnboardingTemplateSeeder::class,
        ]);
    }

    protected function seedUsers(): void
    {
        $roles = ['HRM', 'SCM', 'FIN', 'MAN', 'INV', 'ORD', 'WAR', 'CRM', 'ECO'];
        $positions = ['manager', 'staff'];

        foreach ($roles as $role) {
            foreach ($positions as $position) {
                $email = strtolower($role . '.' . $position . '@montierp.com');

                $user = User::firstOrNew(['email' => $email]);
                $user->password = Hash::make('password123');
                $user->role = $role;
                $user->position = $position;
                $user->email_verified_at = now();
                $user->is_active = true;
                $user->save();
            }
        }
    }
}