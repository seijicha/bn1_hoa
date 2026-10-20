<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AccountVerification;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AccountVerificationSeeder extends Seeder
{
    /**
     * Run the database seeds for Account Verifications.
     */
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $staff = User::where('role', User::ROLE_STAFF)->first();

        // 1. Existing verified residents with approved verifications
        $juan = User::where('email', 'resident@bagongnayon1hoa.org')->first();
        if ($juan) {
            AccountVerification::updateOrCreate(
                ['user_id' => $juan->id],
                [
                    'status' => AccountVerification::STATUS_APPROVED,
                    'document_type' => 'land_title',
                    'document_path' => 'proofs_of_residency/juan_delacruz_deed_of_sale.pdf',
                    'admin_notes' => 'Verified against BN1 Phase 1 Lot Registry. Title deed validated with Antipolo Registry of Deeds.',
                    'reviewed_by' => $admin?->id,
                    'reviewed_at' => now()->subMonths(6),
                    'submitted_at' => now()->subMonths(6)->subDays(2),
                ]
            );
        }

        $maria = User::where('email', 'maria.santos@bagongnayon1hoa.org')->first();
        if ($maria) {
            AccountVerification::updateOrCreate(
                ['user_id' => $maria->id],
                [
                    'status' => AccountVerification::STATUS_APPROVED,
                    'document_type' => 'lease_contract',
                    'document_path' => 'proofs_of_residency/maria_santos_tenancy_contract.pdf',
                    'admin_notes' => 'Notarized tenancy contract confirmed with homeowner (Ricardo Dalisay). Active until August 2027.',
                    'reviewed_by' => $staff?->id,
                    'reviewed_at' => now()->subMonths(3),
                    'submitted_at' => now()->subMonths(3)->subDays(1),
                ]
            );
        }

        $ricardo = User::where('email', 'ricardo.dalisay@bagongnayon1hoa.org')->first();
        if ($ricardo) {
            AccountVerification::updateOrCreate(
                ['user_id' => $ricardo->id],
                [
                    'status' => AccountVerification::STATUS_APPROVED,
                    'document_type' => 'utility_bill',
                    'document_path' => 'proofs_of_residency/ricardo_dalisay_meralco.jpg',
                    'admin_notes' => 'Meralco bill for Blk 5 Lot 22 Rosal St. verified in good standing.',
                    'reviewed_by' => $admin?->id,
                    'reviewed_at' => now()->subMonths(10),
                    'submitted_at' => now()->subMonths(10)->subDays(3),
                ]
            );
        }

        // 2. Pending verifications (Antonio Luna & Beatrice Fernandez from ResidentSeeder)
        $antonio = User::where('email', 'antonio.luna@bagongnayon1hoa.org')->first();
        if ($antonio) {
            AccountVerification::updateOrCreate(
                ['user_id' => $antonio->id],
                [
                    'status' => AccountVerification::STATUS_PENDING,
                    'document_type' => 'government_id',
                    'document_path' => 'proofs_of_residency/antonio_luna_philsys_id.jpg',
                    'admin_notes' => null,
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                    'submitted_at' => now()->subHours(8),
                ]
            );
        }

        $beatrice = User::where('email', 'beatrice.fernandez@bagongnayon1hoa.org')->first();
        if ($beatrice) {
            AccountVerification::updateOrCreate(
                ['user_id' => $beatrice->id],
                [
                    'status' => AccountVerification::STATUS_PENDING,
                    'document_type' => 'lease_contract',
                    'document_path' => 'proofs_of_residency/beatrice_fernandez_lease_agreement.pdf',
                    'admin_notes' => null,
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                    'submitted_at' => now()->subDay(),
                ]
            );
        }

        // 3. Additional Pending resident: Corazon Aquino
        $corazon = User::updateOrCreate(
            ['email' => 'corazon.aquino@bagongnayon1hoa.org'],
            [
                'name' => 'Corazon Aquino',
                'username' => 'corazonaquino',
                'mobile_number' => '09261234567',
                'house_no' => 'Blk 16 Lot 8',
                'street_name' => 'Camia St.',
                'residency_type' => 'homeowner',
                'emergency_contact_name' => 'Ninoy Aquino',
                'emergency_contact_phone' => '09267778899',
                'move_in_date' => '2026-09-01',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => false,
                'email_verified_at' => null,
                'proof_of_residency_path' => 'proofs_of_residency/corazon_aquino_barangay_clearance.pdf',
            ]
        );

        AccountVerification::updateOrCreate(
            ['user_id' => $corazon->id],
            [
                'status' => AccountVerification::STATUS_PENDING,
                'document_type' => 'barangay_cert',
                'document_path' => 'proofs_of_residency/corazon_aquino_barangay_clearance.pdf',
                'admin_notes' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'submitted_at' => now()->subHours(3),
            ]
        );

        // 4. Rejected resident verification: Fernando Poe Jr.
        $fpj = User::updateOrCreate(
            ['email' => 'fpj.resident@bagongnayon1hoa.org'],
            [
                'name' => 'Fernando Poe Jr.',
                'username' => 'fpj_resident',
                'mobile_number' => '09278901234',
                'house_no' => 'Blk 4 Lot 19',
                'street_name' => 'Gumamela St.',
                'residency_type' => 'tenant',
                'emergency_contact_name' => 'Susan Roces',
                'emergency_contact_phone' => '09276665544',
                'move_in_date' => '2026-08-15',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => false,
                'email_verified_at' => null,
                'proof_of_residency_path' => 'proofs_of_residency/fpj_expired_lease.pdf',
            ]
        );

        AccountVerification::updateOrCreate(
            ['user_id' => $fpj->id],
            [
                'status' => AccountVerification::STATUS_REJECTED,
                'document_type' => 'lease_contract',
                'document_path' => 'proofs_of_residency/fpj_expired_lease.pdf',
                'rejection_reason' => 'Submitted lease contract expired on December 31, 2025. Please upload a notarized contract extension or written authorization from the registered homeowner.',
                'admin_notes' => 'Contacted applicant via SMS requesting updated notarized contract.',
                'reviewed_by' => $admin?->id,
                'reviewed_at' => now()->subDays(2),
                'submitted_at' => now()->subDays(4),
            ]
        );

        // 5. Rejected resident verification: Gloria Macapagal
        $gloria = User::updateOrCreate(
            ['email' => 'gloria.macapagal@bagongnayon1hoa.org'],
            [
                'name' => 'Gloria Macapagal',
                'username' => 'gloriamacapagal',
                'mobile_number' => '09289012345',
                'house_no' => 'Blk 21 Lot 3',
                'street_name' => 'Dahlia St.',
                'residency_type' => 'dependent',
                'emergency_contact_name' => 'Jose Miguel Arroyo',
                'emergency_contact_phone' => '09285554433',
                'move_in_date' => '2026-07-20',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_RESIDENT,
                'is_active' => false,
                'email_verified_at' => null,
                'proof_of_residency_path' => 'proofs_of_residency/gloria_blurry_id.jpg',
            ]
        );

        AccountVerification::updateOrCreate(
            ['user_id' => $gloria->id],
            [
                'status' => AccountVerification::STATUS_REJECTED,
                'document_type' => 'government_id',
                'document_path' => 'proofs_of_residency/gloria_blurry_id.jpg',
                'rejection_reason' => 'Uploaded government ID photo is blurred and the address text is completely illegible. Please take a clear, well-lit photo of the ID or submit a Barangay Clearance.',
                'admin_notes' => 'Unable to read ID number or address fields.',
                'reviewed_by' => $staff?->id,
                'reviewed_at' => now()->subDays(1),
                'submitted_at' => now()->subDays(2),
            ]
        );
    }
}
