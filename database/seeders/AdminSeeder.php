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
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ],
            [
                'name' => 'Michelle Cabaltera (HOA Staff)',
                'username' => 'staff',
                'email' => 'staff@bagongnayon1hoa.org',
                'mobile_number' => '09172345678',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_STAFF,
                'is_active' => true,
            ],
            [
                'name' => 'Gate 1 Security Officer',
                'username' => 'guard',
                'email' => 'guard@bagongnayon1hoa.org',
                'mobile_number' => '09173456789',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_GUARD,
                'is_active' => true,
            ],
            [
                'name' => 'Juan Dela Cruz (Resident)',
                'username' => 'resident',
                'email' => 'resident@bagongnayon1hoa.org',
                'mobile_number' => '09179876543',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => true,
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
