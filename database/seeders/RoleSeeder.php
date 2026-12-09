<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Permission;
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
                'permissions' => '*', // All permissions
            ],
            [
                'name' => 'staff',
                'display_name' => 'HOA Staff',
                'description' => 'Day-to-day administrative support, resident record maintenance, and operational management.',
                'permissions' => [
                    'finance.receipts',
                    'finance.reports',
                    'residents.directory',
                    'residents.verifications',
                    'facilities.manage',
                    'facilities.calendar',
                    'governance.advisories',
                    'administration.users',
                    'administration.roles',
                ],
            ],
            [
                'name' => 'resident',
                'display_name' => 'Resident',
                'description' => 'Community homeowner, tenant, or dependent with access to personal dues, requests, and announcements.',
                'permissions' => [
                    'facilities.calendar',
                    'governance.advisories',
                ],
            ],
        ];

        $allPermissions = Permission::all();

        foreach ($roles as $roleData) {
            $role = Role::updateOrCreate(
                ['name' => $roleData['name']],
                [
                    'display_name' => $roleData['display_name'],
                    'description' => $roleData['description'],
                ]
            );

            if ($roleData['permissions'] === '*') {
                $role->permissions()->sync($allPermissions->pluck('id'));
            } else {
                $permissionIds = $allPermissions->whereIn('name', $roleData['permissions'])->pluck('id');
                $role->permissions()->sync($permissionIds);
            }
        }
    }
}
