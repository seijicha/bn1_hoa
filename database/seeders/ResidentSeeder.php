<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ResidentSeeder extends Seeder
{
    /**
     * Run the database seeds for Barangay Bagong Nayon 1 residents.
     */
    public function run(): void
    {
        $residents = [
            [
                'name' => 'Juan Dela Cruz',
                'username' => 'resident',
                'email' => 'resident@bagongnayon1hoa.org',
                'mobile_number' => '09179876543',
                'house_no' => '124',
                'street_name' => 'Sampaguita St.',
                'residency_type' => 'homeowner',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Maria Santos',
                'username' => 'mariasantos',
                'email' => 'maria.santos@bagongnayon1hoa.org',
                'mobile_number' => '09181234567',
                'house_no' => '85',
                'street_name' => 'Ilang-Ilang St.',
                'residency_type' => 'tenant',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Ricardo Dalisay',
                'username' => 'ricardodalisay',
                'email' => 'ricardo.dalisay@bagongnayon1hoa.org',
                'mobile_number' => '09193456789',
                'house_no' => '52',
                'street_name' => 'Rosal St.',
                'residency_type' => 'homeowner',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Clarissa Reyes',
                'username' => 'clarissareyes',
                'email' => 'clarissa.reyes@bagongnayon1hoa.org',
                'mobile_number' => '09204567890',
                'house_no' => '124',
                'street_name' => 'Sampaguita St.',
                'residency_type' => 'dependent',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Emilio Martinez',
                'username' => 'emiliomartinez',
                'email' => 'emilio.martinez@bagongnayon1hoa.org',
                'mobile_number' => '09215678901',
                'house_no' => '199',
                'street_name' => 'Camia St.',
                'residency_type' => 'homeowner',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Antonio Luna (Pending Verification)',
                'username' => 'antonioluna',
                'email' => 'antonio.luna@bagongnayon1hoa.org',
                'mobile_number' => '09226789012',
                'house_no' => '31',
                'street_name' => 'Gumamela St.',
                'residency_type' => 'homeowner',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => false,
                'email_verified_at' => null,
            ],
            [
                'name' => 'Beatrice Fernandez (Pending Tenant)',
                'username' => 'beatricefernandez',
                'email' => 'beatrice.fernandez@bagongnayon1hoa.org',
                'mobile_number' => '09237890123',
                'house_no' => '142',
                'street_name' => 'Santan St.',
                'residency_type' => 'tenant',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => false,
                'email_verified_at' => null,
            ],
        ];

        foreach ($residents as $residentData) {
            User::updateOrCreate(
                ['email' => $residentData['email']],
                $residentData
            );
        }

        // Generate additional diverse resident accounts across BN1 phases
        User::factory()->count(10)->create([
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    }
}
