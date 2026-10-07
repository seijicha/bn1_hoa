<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // 1. Finance
            [
                'name' => 'finance.cashier',
                'display_name' => 'Counter Cashier & POS',
                'module' => 'Finance',
                'description' => 'Process over-the-counter payments and collections at the HOA office.',
            ],
            [
                'name' => 'finance.receipts',
                'display_name' => 'Official Receipts (OR) Issuance',
                'module' => 'Finance',
                'description' => 'Generate, print, and void official HOA payment receipts.',
            ],
            [
                'name' => 'finance.ledger',
                'display_name' => 'Dues & Arrears Ledger',
                'module' => 'Finance',
                'description' => 'Review homeowner monthly assessments, penalty calculations, and ledger histories.',
            ],
            [
                'name' => 'finance.reports',
                'display_name' => 'Financial & Collection Reports',
                'module' => 'Finance',
                'description' => 'Generate monthly collection breakdowns, income statements, and arrears spreadsheets.',
            ],

            // 2. Residents
            [
                'name' => 'residents.directory',
                'display_name' => 'Homeowners & Tenants Directory',
                'module' => 'Residents',
                'description' => 'Browse and search resident profiles, contact details, and tenancy records.',
            ],
            [
                'name' => 'residents.verifications',
                'display_name' => 'Account Verifications',
                'module' => 'Residents',
                'description' => 'Review submitted proofs of residency and approve pending resident registrations.',
            ],
            [
                'name' => 'residents.households',
                'display_name' => 'Households & Blocks Management',
                'module' => 'Residents',
                'description' => 'Manage lot allocations, household dependents, and street assignments.',
            ],

            // 3. Facilities
            [
                'name' => 'facilities.calendar',
                'display_name' => 'Reservation Calendar',
                'module' => 'Facilities',
                'description' => 'View amenity booking schedules and check date availability.',
            ],
            [
                'name' => 'facilities.court',
                'display_name' => 'Covered Court Bookings',
                'module' => 'Facilities',
                'description' => 'Manage basketball court reservations, tournament schedules, and lighting fees.',
            ],
            [
                'name' => 'facilities.hall_park',
                'display_name' => 'Multi-Purpose Hall & Park Rentals',
                'module' => 'Facilities',
                'description' => 'Process clubhouse rentals, event permits, and park usage requests.',
            ],

            // 4. Security
            [
                'name' => 'security.gate_passes',
                'display_name' => 'Visitor Gate Passes & QR Scans',
                'module' => 'Security',
                'description' => 'Issue, verify, and monitor guest gate passes, delivery couriers, and contractor entry.',
            ],
            [
                'name' => 'security.blotter',
                'display_name' => 'Incident Blotter & Complaints',
                'module' => 'Security',
                'description' => 'Record neighborhood disputes, security incidents, noise complaints, and patrol logs.',
            ],

            // 5. Maintenance
            [
                'name' => 'maintenance.tickets',
                'display_name' => 'Service & Repair Tickets',
                'module' => 'Maintenance',
                'description' => 'Track streetlight fixes, drainage clearing, and communal repair work orders.',
            ],
            [
                'name' => 'maintenance.assets',
                'display_name' => 'HOA Asset & Equipment Inventory',
                'module' => 'Maintenance',
                'description' => 'Maintain logs for HOA mowers, generators, pumps, tools, and clubhouse furniture.',
            ],

            // 6. Governance
            [
                'name' => 'governance.advisories',
                'display_name' => 'Public Advisories & Notices',
                'module' => 'Governance',
                'description' => 'Draft and broadcast community advisories, water outage memos, and news announcements.',
            ],
            [
                'name' => 'governance.resolutions',
                'display_name' => 'Board Resolutions & Minutes',
                'module' => 'Governance',
                'description' => 'Publish official HOA board resolutions, assembly meeting minutes, and bylaws.',
            ],

            // 7. Administration
            [
                'name' => 'administration.users',
                'display_name' => 'User Accounts Management',
                'module' => 'Administration',
                'description' => 'Create user credentials, update access tiers, and suspend portal accounts.',
            ],
            [
                'name' => 'administration.roles',
                'display_name' => 'Roles & Permissions Matrix',
                'module' => 'Administration',
                'description' => 'Configure security roles and fine-tune operational access matrix.',
            ],
            [
                'name' => 'administration.audit',
                'display_name' => 'System Audit Trail',
                'module' => 'Administration',
                'description' => 'Inspect authentication logs, system activity trails, and security audit events.',
            ],
        ];

        // Truncate/refresh permissions to ensure exact matching
        Permission::query()->delete();

        foreach ($permissions as $perm) {
            Permission::create([
                'name' => $perm['name'],
                'display_name' => $perm['display_name'],
                'module' => $perm['module'],
                'description' => $perm['description'],
            ]);
        }
    }
}
