<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\FacilityReservation;
use App\Models\OfficialReceipt;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OfficialReceiptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staffUser = User::where('role', User::ROLE_STAFF)->first()
            ?? User::where('role', User::ROLE_ADMIN)->first();

        $residents = User::where('role', User::ROLE_RESIDENT)->get();
        $juan = $residents->firstWhere('username', 'juan_delacruz');
        $maria = $residents->firstWhere('username', 'maria_santos');
        $antonio = $residents->firstWhere('username', 'antonio_luna');

        // Match facility reservations if present
        $res1041 = FacilityReservation::where('or_number', 'OR-2026-1041')->first();
        $res1048 = FacilityReservation::where('or_number', 'OR-2026-1048')->first();
        $res1052 = FacilityReservation::where('or_number', 'OR-2026-1052')->first();
        $res1019 = FacilityReservation::where('or_number', 'OR-2026-1019')->first();

        $today = Carbon::today();

        $receipts = [
            // 1. Facility Reservation OR-2026-1041
            [
                'or_number' => 'OR-2026-1041',
                'payor_name' => $res1041 ? $res1041->booked_by_name : 'Juan Dela Cruz',
                'user_id' => $res1041?->user_id ?? $juan?->id,
                'house_no' => $res1041?->house_no ?? 'Blk 12 Lot 4',
                'street_name' => $res1041?->street_name ?? 'Maharlika Blvd',
                'category' => OfficialReceipt::CATEGORY_FACILITY_RENTAL,
                'facility_reservation_id' => $res1041?->id,
                'amount' => $res1041?->total_amount ?? 950.00,
                'payment_method' => OfficialReceipt::METHOD_GCASH,
                'reference_number' => 'GC-9021884712',
                'check_bank_name' => null,
                'payment_date' => $today->copy()->subDays(2)->toDateString(),
                'status' => OfficialReceipt::STATUS_ISSUED,
                'notes' => 'Full rental fee for Covered Basketball Court reservation.',
                'issued_by' => $staffUser->id,
            ],

            // 2. Facility Reservation OR-2026-1048
            [
                'or_number' => 'OR-2026-1048',
                'payor_name' => $res1048 ? $res1048->booked_by_name : 'Maria Santos',
                'user_id' => $res1048?->user_id ?? $maria?->id,
                'house_no' => $res1048?->house_no ?? 'Blk 3 Lot 18',
                'street_name' => $res1048?->street_name ?? 'Sampaguita St.',
                'category' => OfficialReceipt::CATEGORY_FACILITY_RENTAL,
                'facility_reservation_id' => $res1048?->id,
                'amount' => $res1048?->total_amount ?? 3500.00,
                'payment_method' => OfficialReceipt::METHOD_BANK_TRANSFER,
                'reference_number' => 'BDO-TRX-5510928',
                'check_bank_name' => null,
                'payment_date' => $today->copy()->subDays(4)->toDateString(),
                'status' => OfficialReceipt::STATUS_ISSUED,
                'notes' => 'Clubhouse Main Function Hall booking fee.',
                'issued_by' => $staffUser->id,
            ],

            // 3. Facility Reservation OR-2026-1052
            [
                'or_number' => 'OR-2026-1052',
                'payor_name' => $res1052 ? $res1052->booked_by_name : 'Antonio Luna',
                'user_id' => $res1052?->user_id ?? $antonio?->id,
                'house_no' => $res1052?->house_no ?? 'Blk 8 Lot 2',
                'street_name' => $res1052?->street_name ?? 'Narra Ave',
                'category' => OfficialReceipt::CATEGORY_FACILITY_RENTAL,
                'facility_reservation_id' => $res1052?->id,
                'amount' => 1500.00,
                'payment_method' => OfficialReceipt::METHOD_MAYA,
                'reference_number' => 'MAYA-440192831',
                'check_bank_name' => null,
                'payment_date' => $today->copy()->subDay()->toDateString(),
                'status' => OfficialReceipt::STATUS_ISSUED,
                'notes' => '50% reservation downpayment for Multi-Purpose Hall.',
                'issued_by' => $staffUser->id,
            ],

            // 4. Completed Facility Reservation OR-2026-1019
            [
                'or_number' => 'OR-2026-1019',
                'payor_name' => $res1019 ? $res1019->booked_by_name : 'Vicente Lim',
                'user_id' => $res1019?->user_id,
                'house_no' => $res1019?->house_no ?? 'Blk 15 Lot 9',
                'street_name' => $res1019?->street_name ?? 'Ipil-Ipil St.',
                'category' => OfficialReceipt::CATEGORY_FACILITY_RENTAL,
                'facility_reservation_id' => $res1019?->id,
                'amount' => $res1019?->total_amount ?? 800.00,
                'payment_method' => OfficialReceipt::METHOD_CASH,
                'reference_number' => null,
                'check_bank_name' => null,
                'payment_date' => $today->copy()->subDays(12)->toDateString(),
                'status' => OfficialReceipt::STATUS_ISSUED,
                'notes' => 'Covered court youth tournament booking.',
                'issued_by' => $staffUser->id,
            ],
        ];

        foreach ($receipts as $data) {
            OfficialReceipt::updateOrCreate(
                ['or_number' => $data['or_number']],
                $data
            );
        }
    }
}
