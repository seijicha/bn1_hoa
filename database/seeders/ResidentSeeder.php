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
                'house_no' => 'Blk 12 Lot 4',
                'street_name' => 'Sampaguita St.',
                'residency_type' => 'homeowner',
                'emergency_contact_name' => 'Luzviminda Dela Cruz',
                'emergency_contact_phone' => '09171112233',
                'move_in_date' => '2018-03-15',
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
                'house_no' => 'Blk 8 Lot 15',
                'street_name' => 'Ilang-Ilang St.',
                'residency_type' => 'tenant',
                'emergency_contact_name' => 'Roberto Santos',
                'emergency_contact_phone' => '09182223344',
                'move_in_date' => '2023-08-01',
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
                'house_no' => 'Blk 5 Lot 22',
                'street_name' => 'Rosal St.',
                'residency_type' => 'homeowner',
                'emergency_contact_name' => 'Alyana Dalisay',
                'emergency_contact_phone' => '09193334455',
                'move_in_date' => '2015-11-20',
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
                'house_no' => 'Blk 12 Lot 4',
                'street_name' => 'Sampaguita St.',
                'residency_type' => 'dependent',
                'emergency_contact_name' => 'Juan Dela Cruz',
                'emergency_contact_phone' => '09179876543',
                'move_in_date' => '2019-06-10',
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
                'house_no' => 'Blk 19 Lot 9',
                'street_name' => 'Camia St.',
                'residency_type' => 'homeowner',
                'emergency_contact_name' => 'Teresa Martinez',
                'emergency_contact_phone' => '09214445566',
                'move_in_date' => '2012-04-18',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Antonio Luna',
                'username' => 'antonioluna',
                'email' => 'antonio.luna@bagongnayon1hoa.org',
                'mobile_number' => '09226789012',
                'house_no' => 'Blk 3 Lot 11',
                'street_name' => 'Gumamela St.',
                'residency_type' => 'homeowner',
                'emergency_contact_name' => 'Joaquin Luna',
                'emergency_contact_phone' => '09225556677',
                'move_in_date' => '2024-01-15',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => false,
                'email_verified_at' => null,
            ],
            [
                'name' => 'Beatrice Fernandez',
                'username' => 'beatricefernandez',
                'email' => 'beatrice.fernandez@bagongnayon1hoa.org',
                'mobile_number' => '09237890123',
                'house_no' => 'Blk 14 Lot 2',
                'street_name' => 'Santan St.',
                'residency_type' => 'tenant',
                'emergency_contact_name' => 'Carmela Fernandez',
                'emergency_contact_phone' => '09236667788',
                'move_in_date' => '2024-05-01',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => false,
                'email_verified_at' => null,
            ],
            [
                'name' => 'Danilo Ramos',
                'username' => 'daniloramos',
                'email' => 'danilo.ramos@bagongnayon1hoa.org',
                'mobile_number' => '09248901234',
                'house_no' => 'Blk 7 Lot 18',
                'street_name' => 'Jasmine St.',
                'residency_type' => 'homeowner',
                'emergency_contact_name' => 'Corazon Ramos',
                'emergency_contact_phone' => '09247778899',
                'move_in_date' => '2016-09-22',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Grace Alcantara',
                'username' => 'gracealcantara',
                'email' => 'grace.alcantara@bagongnayon1hoa.org',
                'mobile_number' => '09259012345',
                'house_no' => 'Blk 11 Lot 5',
                'street_name' => 'Dahlia St.',
                'residency_type' => 'tenant',
                'emergency_contact_name' => 'Ferdinand Alcantara',
                'emergency_contact_phone' => '09258889900',
                'move_in_date' => '2023-11-10',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => true,
                'email_verified_at' => now(),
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
