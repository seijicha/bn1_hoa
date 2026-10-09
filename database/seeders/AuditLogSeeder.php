<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AuditLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $staff = User::where('role', User::ROLE_STAFF)->first();
        $resident = User::where('role', User::ROLE_RESIDENT)->first();

        $adminId = $admin?->id;
        $adminName = $admin?->name ?? 'HOA Administrator';

        $staffId = $staff?->id;
        $staffName = $staff?->name ?? 'Michelle Cabaltera (HOA Staff)';

        $residentId = $resident?->id;
        $residentName = $resident?->name ?? 'Juan Dela Cruz';

        $events = [
            [
                'user_id' => $adminId,
                'user_name' => $adminName,
                'user_role' => 'admin',
                'action' => 'auth.admin_login',
                'module' => 'Authentication',
                'description' => "Administrator '{$adminName}' (Administrator) successfully logged in.",
                'auditable_type' => User::class,
                'auditable_id' => $adminId,
                'old_values' => null,
                'new_values' => ['session_id' => 'sess_init_01', 'login_mode' => 'web_console'],
                'ip_address' => '192.168.1.10',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36',
                'created_at' => now()->subMinutes(15),
            ],
            [
                'user_id' => $adminId,
                'user_name' => $adminName,
                'user_role' => 'admin',
                'action' => 'user.create',
                'module' => 'Administration',
                'description' => "Created new user account 'Antonio Luna' with role 'HOA Staff'.",
                'auditable_type' => User::class,
                'auditable_id' => 10,
                'old_values' => null,
                'new_values' => [
                    'name' => 'Antonio Luna',
                    'username' => 'antonio_luna',
                    'email' => 'antonio.luna@bagongnayon1hoa.org',
                    'role' => 'staff',
                    'mobile_number' => '09181234567',
                    'is_active' => true,
                    'residency_type' => null,
                ],
                'ip_address' => '192.168.1.10',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/130.0.0.0 Safari/537.36',
                'created_at' => now()->subHours(1),
            ],
            [
                'user_id' => $adminId,
                'user_name' => $adminName,
                'user_role' => 'admin',
                'action' => 'role.permissions_sync',
                'module' => 'Administration',
                'description' => "Synchronized permissions for role 'HOA Staff' (18 permissions assigned).",
                'auditable_type' => Role::class,
                'auditable_id' => 2,
                'old_values' => [
                    'permissions' => ['finance.cashier', 'finance.receipts', 'residents.directory'],
                ],
                'new_values' => [
                    'permissions' => [
                        'finance.cashier', 'finance.receipts', 'finance.ledger', 'finance.reports',
                        'residents.directory', 'residents.verifications', 'residents.households',
                        'facilities.calendar', 'facilities.court', 'facilities.hall_park',
                        'security.gate_passes', 'security.blotter', 'maintenance.tickets',
                        'maintenance.assets', 'governance.advisories', 'governance.resolutions',
                        'administration.users', 'administration.roles',
                    ],
                ],
                'ip_address' => '192.168.1.10',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/130.0.0.0 Safari/537.36',
                'created_at' => now()->subHours(3),
            ],
            [
                'user_id' => $staffId,
                'user_name' => $staffName,
                'user_role' => 'staff',
                'action' => 'user.status_toggle',
                'module' => 'Administration',
                'description' => "Changed status of user 'Roberto Garcia' from Suspended to Active.",
                'auditable_type' => User::class,
                'auditable_id' => 5,
                'old_values' => ['is_active' => false],
                'new_values' => ['is_active' => true],
                'ip_address' => '192.168.1.25',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Firefox/131.0',
                'created_at' => now()->subHours(5),
            ],
            [
                'user_id' => $residentId,
                'user_name' => $residentName,
                'user_role' => 'resident',
                'action' => 'auth.resident_login',
                'module' => 'Authentication',
                'description' => "Resident '{$residentName}' logged in to resident portal.",
                'auditable_type' => User::class,
                'auditable_id' => $residentId,
                'old_values' => null,
                'new_values' => ['portal' => 'resident_self_service', 'auth_type' => 'password'],
                'ip_address' => '112.198.102.45',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Safari/604.1',
                'created_at' => now()->subDay()->subHours(2),
            ],
            [
                'user_id' => null,
                'user_name' => 'Corazon Aquino (Resident)',
                'user_role' => 'resident',
                'action' => 'resident.registered',
                'module' => 'Authentication',
                'description' => "New resident 'Corazon Aquino' submitted account registration (pending verification).",
                'auditable_type' => User::class,
                'auditable_id' => 12,
                'old_values' => null,
                'new_values' => [
                    'name' => 'Corazon Aquino',
                    'username' => 'cory_aquino',
                    'email' => 'cory@example.ph',
                    'mobile_number' => '09178881234',
                    'house_no' => 'Blk 5 Lot 12',
                    'street_name' => 'Maharlika Blvd',
                    'residency_type' => 'homeowner',
                ],
                'ip_address' => '112.198.115.89',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Edg/130.0.0.0',
                'created_at' => now()->subDays(2)->subHours(4),
            ],
            [
                'user_id' => $adminId,
                'user_name' => $adminName,
                'user_role' => 'admin',
                'action' => 'user.password_reset',
                'module' => 'Administration',
                'description' => "Reset security password for user 'Juan Dela Cruz'.",
                'auditable_type' => User::class,
                'auditable_id' => $residentId,
                'old_values' => null,
                'new_values' => ['reset_method' => 'admin_temporary_pin'],
                'ip_address' => '192.168.1.10',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/130.0.0.0 Safari/537.36',
                'created_at' => now()->subDays(3)->subHours(1),
            ],
            [
                'user_id' => $adminId,
                'user_name' => $adminName,
                'user_role' => 'admin',
                'action' => 'user.update',
                'module' => 'Administration',
                'description' => "Updated user account details for 'Michelle Cabaltera (HOA Staff)'.",
                'auditable_type' => User::class,
                'auditable_id' => $staffId,
                'old_values' => [
                    'name' => 'Michelle Cabaltera',
                    'mobile_number' => '09172345600',
                ],
                'new_values' => [
                    'name' => 'Michelle Cabaltera (HOA Staff)',
                    'mobile_number' => '09172345678',
                ],
                'ip_address' => '192.168.1.10',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/130.0.0.0 Safari/537.36',
                'created_at' => now()->subDays(4),
            ],
            [
                'user_id' => $adminId,
                'user_name' => $adminName,
                'user_role' => 'admin',
                'action' => 'role.update',
                'module' => 'Administration',
                'description' => "Updated security role 'Security Guard'.",
                'auditable_type' => Role::class,
                'auditable_id' => 3,
                'old_values' => [
                    'description' => 'Gate access verification and logs.',
                ],
                'new_values' => [
                    'description' => 'Gate access verification, visitor log monitoring, and community security checks.',
                ],
                'ip_address' => '192.168.1.10',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/130.0.0.0 Safari/537.36',
                'created_at' => now()->subDays(5),
            ],
            [
                'user_id' => $staffId,
                'user_name' => $staffName,
                'user_role' => 'staff',
                'action' => 'auth.admin_logout',
                'module' => 'Authentication',
                'description' => "Administrator '{$staffName}' signed out of the administrative console.",
                'auditable_type' => User::class,
                'auditable_id' => $staffId,
                'old_values' => null,
                'new_values' => ['session_ended' => true],
                'ip_address' => '192.168.1.25',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Firefox/131.0',
                'created_at' => now()->subDays(6),
            ],
        ];

        foreach ($events as $event) {
            AuditLog::create($event);
        }
    }
}
