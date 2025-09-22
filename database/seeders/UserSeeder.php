<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles first
        $roles = [
            ['name' => 'admin', 'display_name' => 'Administrator', 'description' => 'Full system access'],
            ['name' => 'investor', 'display_name' => 'Investor', 'description' => 'Individual investor'],
            ['name' => 'broker', 'display_name' => 'Broker', 'description' => 'Licensed broker'],
            ['name' => 'moderator', 'display_name' => 'Moderator', 'description' => 'Content moderator'],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
        }

        // Create sample users
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => Hash::make('password'),
                'user_type' => 'investor',
                'kyc_status' => 'verified',
                'kyc_verified_at' => now(),
                'is_active' => true,
            ],
            [
                'name' => 'Sarah Miller',
                'email' => 'sarah@example.com',
                'password' => Hash::make('password'),
                'user_type' => 'investor',
                'kyc_status' => 'pending',
                'kyc_submitted_at' => now()->subDays(2),
                'is_active' => true,
            ],
            [
                'name' => 'Mike Johnson',
                'email' => 'mike@example.com',
                'password' => Hash::make('password'),
                'user_type' => 'investor',
                'kyc_status' => 'under_review',
                'kyc_submitted_at' => now()->subDays(1),
                'is_active' => true,
            ],
            [
                'name' => 'Continental Capital',
                'email' => 'broker@continental.com',
                'password' => Hash::make('password'),
                'user_type' => 'broker',
                'kyc_status' => 'verified',
                'kyc_verified_at' => now()->subDays(30),
                'company_name' => 'Continental Capital',
                'is_active' => true,
            ],
            [
                'name' => 'Global Finance',
                'email' => 'broker@globalfinance.com',
                'password' => Hash::make('password'),
                'user_type' => 'broker',
                'kyc_status' => 'verified',
                'kyc_verified_at' => now()->subDays(15),
                'company_name' => 'Global Finance',
                'is_active' => true,
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@stockbee.com',
                'password' => Hash::make('password'),
                'user_type' => 'admin',
                'kyc_status' => 'verified',
                'kyc_verified_at' => now()->subDays(60),
                'is_active' => true,
            ],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );

            // Assign roles based on user type
            if ($userData['user_type'] === 'admin') {
                $user->assignRole('admin');
            } elseif ($userData['user_type'] === 'broker') {
                $user->assignRole('broker');
            } else {
                $user->assignRole('investor');
            }
        }

        $this->command->info('Users and roles seeded successfully!');
        $this->command->info('Sample login credentials:');
        $this->command->info('Investor (Verified): john@example.com / password');
        $this->command->info('Investor (Pending): sarah@example.com / password');
        $this->command->info('Investor (Under Review): mike@example.com / password');
        $this->command->info('Broker: broker@continental.com / password');
        $this->command->info('Admin: admin@stockbee.com / password');
    }
}
