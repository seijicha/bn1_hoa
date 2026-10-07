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
                    'finance.cashier',
                    'finance.receipts',
                    'finance.ledger',
                    'finance.reports',
                    'residents.directory',
                    'residents.verifications',
                    'residents.households',
                    'facilities.calendar',
                    'facilities.court',
                    'facilities.hall_park',
                    'security.gate_passes',
                    'security.blotter',
                    'maintenance.tickets',
                    'maintenance.assets',
                    'governance.advisories',
                    'governance.resolutions',
                    'administration.users',
                    'administration.roles',
                ],
            ],
            [
                'name' => 'guard',
                'display_name' => 'Security Guard',
                'description' => 'Gate access verification, visitor log monitoring, and community security checks.',
                'permissions' => [
                    'security.gate_passes',
                    'security.blotter',
                    'governance.advisories',
                ],
            ],
            [
                'name' => 'resident',
                'display_name' => 'Resident',
                'description' => 'Community homeowner, tenant, or dependent with access to personal dues, requests, and announcements.',
                'permissions' => [
                    'finance.ledger',
                    'facilities.calendar',
                    'security.gate_passes',
                    'governance.advisories',
                    'governance.resolutions',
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
