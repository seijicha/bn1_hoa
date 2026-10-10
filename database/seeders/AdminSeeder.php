<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'HOA Administrator',
                'username' => 'admin',
                'email' => 'admin@bagongnayon1hoa.org',
                'mobile_number' => '09171234567',
                'house_no' => 'HOA Main Office',
                'street_name' => 'Sampaguita St.',
                'residency_type' => 'homeowner',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Michelle Cabaltera (HOA Staff)',
                'username' => 'staff',
                'email' => 'staff@bagongnayon1hoa.org',
                'mobile_number' => '09172345678',
                'house_no' => 'HOA Admin Office',
                'street_name' => 'Sampaguita St.',
                'residency_type' => 'homeowner',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_STAFF,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Gate 1 Security Officer',
                'username' => 'guard',
                'email' => 'guard@bagongnayon1hoa.org',
                'mobile_number' => '09173456789',
                'house_no' => 'Gate 1 Guardhouse',
                'street_name' => 'Sampaguita St.',
                'residency_type' => 'homeowner',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_GUARD,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
