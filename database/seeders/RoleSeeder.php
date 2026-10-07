<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Full administrative access to manage portal accounts, settings, finances, and community operations.',
            ],
            [
                'name' => 'staff',
                'display_name' => 'HOA Staff',
                'description' => 'Day-to-day administrative support, resident record maintenance, and operational management.',
            ],
            [
                'name' => 'guard',
                'display_name' => 'Security Guard',
                'description' => 'Gate access verification, visitor log monitoring, and community security checks.',
            ],
            [
                'name' => 'resident',
                'display_name' => 'Resident',
                'description' => 'Community homeowner, tenant, or dependent with access to personal dues, requests, and announcements.',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role['name']],
                [
                    'display_name' => $role['display_name'],
                    'description' => $role['description'],
                ]
            );
        }
    }
}
