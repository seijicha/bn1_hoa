<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\FacilityReservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class FacilityReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first() ?? User::first();
        $residents = User::where('role', User::ROLE_RESIDENT)->orderBy('id')->get();
        $facilities = Facility::orderBy('id')->get()->keyBy('code');

        if ($facilities->isEmpty()) {
            return;
        }

        $today = Carbon::now('Asia/Manila')->startOfDay();
        $year = $today->format('Y');

        $coveredCourt = $facilities->get('FAC-001') ?? $facilities->first();
        $clubhouse = $facilities->get('FAC-002') ?? $coveredCourt;
        $functionHall = $facilities->get('FAC-003') ?? $coveredCourt;
        $outdoorCourt = $facilities->get('FAC-004') ?? $coveredCourt;
        $pool = $facilities->get('FAC-006') ?? $coveredCourt;

        $r1 = $residents->get(0);
        $r2 = $residents->get(1) ?? $r1;
        $r3 = $residents->get(2) ?? $r1;
        $r4 = $residents->get(3) ?? $r1;

        $records = [
            [
                'reference_code' => "RES-{$year}-001",
                'facility_id' => $coveredCourt->id,
                'user_id' => $r1?->id,
                'booker_type' => FacilityReservation::BOOKER_RESIDENT,
                'booked_by_name' => $r1?->name ?? 'Ricardo Dalisay',
                'booked_by_phone' => $r1?->mobile_number ?? '09171234567',
                'house_no' => $r1?->house_no ?? 'Blk 3 Lot 14',
                'street_name' => $r1?->street_name ?? 'Sampaguita St.',
                'event_title' => 'Phase 1 Inter-Street Basketball Friendly',
                'purpose' => FacilityReservation::PURPOSE_SPORTS,
                'reservation_date' => $today->copy()->addDays(2)->toDateString(),
                'start_time' => '16:00',
                'end_time' => '20:00',
                'duration_hours' => 4.00,
                'attendees_count' => 45,
                'with_lighting' => true,
                'base_fee' => 2500.00,
                'lighting_fee' => 300.00,
                'security_deposit' => 1000.00,
                'total_amount' => 3800.00,
                'payment_status' => FacilityReservation::PAYMENT_PAID,
                'or_number' => 'OR-2026-1041',
                'status' => FacilityReservation::STATUS_APPROVED,
                'notes' => 'Includes scoreboard and 2 hours of perimeter LED floodlights.',
                'reviewed_by' => $admin?->id,
                'reviewed_at' => $today->copy()->subDay(),
                'created_by' => $admin?->id,
            ],
            [
                'reference_code' => "RES-{$year}-002",
                'facility_id' => $clubhouse->id,
                'user_id' => $r2?->id,
                'booker_type' => FacilityReservation::BOOKER_RESIDENT,
                'booked_by_name' => $r2?->name ?? 'Elena Santos-Reyes',
                'booked_by_phone' => $r2?->mobile_number ?? '09182345678',
                'house_no' => $r2?->house_no ?? 'Blk 7 Lot 8',
                'street_name' => $r2?->street_name ?? 'Narra Ave.',
                'event_title' => '7th Birthday & Family Reception',
                'purpose' => FacilityReservation::PURPOSE_PRIVATE_EVENT,
                'reservation_date' => $today->copy()->addDays(4)->toDateString(),
                'start_time' => '13:00',
                'end_time' => '17:00',
                'duration_hours' => 4.00,
                'attendees_count' => 85,
                'with_lighting' => false,
                'base_fee' => 3500.00,
                'lighting_fee' => 0.00,
                'security_deposit' => 2000.00,
                'total_amount' => 5500.00,
                'payment_status' => FacilityReservation::PAYMENT_PAID,
                'or_number' => 'OR-2026-1048',
                'status' => FacilityReservation::STATUS_APPROVED,
                'notes' => 'Catering ingress approved starting at 11:30 AM.',
                'reviewed_by' => $admin?->id,
                'reviewed_at' => $today->copy()->subHours(12),
                'created_by' => $admin?->id,
            ],
            [
                'reference_code' => "RES-{$year}-003",
                'facility_id' => $functionHall->id,
                'user_id' => null,
                'booker_type' => FacilityReservation::BOOKER_HOA_OFFICIAL,
                'booked_by_name' => 'HOA Grievance & Peace Committee',
                'booked_by_phone' => '09197761188',
                'house_no' => 'Admin Bldg',
                'street_name' => 'Narra Ave.',
                'event_title' => 'Monthly Street Coordinators & Tanod Briefing',
                'purpose' => FacilityReservation::PURPOSE_ASSEMBLY,
                'reservation_date' => $today->copy()->addDays(5)->toDateString(),
                'start_time' => '09:00',
                'end_time' => '13:00',
                'duration_hours' => 4.00,
                'attendees_count' => 35,
                'with_lighting' => false,
                'base_fee' => 0.00,
                'lighting_fee' => 0.00,
                'security_deposit' => 0.00,
                'total_amount' => 0.00,
                'payment_status' => FacilityReservation::PAYMENT_WAIVED,
                'or_number' => null,
                'status' => FacilityReservation::STATUS_APPROVED,
                'notes' => 'Official HOA committee session; rental fees waived.',
                'reviewed_by' => $admin?->id,
                'reviewed_at' => $today->copy()->subHours(6),
                'created_by' => $admin?->id,
            ],
            [
                'reference_code' => "RES-{$year}-004",
                'facility_id' => $outdoorCourt->id,
                'user_id' => $r3?->id,
                'booker_type' => FacilityReservation::BOOKER_RESIDENT,
                'booked_by_name' => $r3?->name ?? 'Marco Villanueva',
                'booked_by_phone' => $r3?->mobile_number ?? '09203456789',
                'house_no' => $r3?->house_no ?? 'Blk 11 Lot 2',
                'street_name' => $r3?->street_name ?? 'Molave St.',
                'event_title' => 'Evening Youth Basketball Scrimmage',
                'purpose' => FacilityReservation::PURPOSE_SPORTS,
                'reservation_date' => $today->copy()->addDays(1)->toDateString(),
                'start_time' => '18:00',
                'end_time' => '20:00',
                'duration_hours' => 2.00,
                'attendees_count' => 20,
                'with_lighting' => true,
                'base_fee' => 1000.00,
                'lighting_fee' => 300.00,
                'security_deposit' => 500.00,
                'total_amount' => 1800.00,
                'payment_status' => FacilityReservation::PAYMENT_UNPAID,
                'or_number' => null,
                'status' => FacilityReservation::STATUS_PENDING,
                'notes' => 'Awaiting payment of floodlight and court fee at the HOA cashier.',
                'reviewed_by' => null,
                'reviewed_at' => null,
                'created_by' => $admin?->id,
            ],
            [
                'reference_code' => "RES-{$year}-005",
                'facility_id' => $pool->id,
                'user_id' => $r4?->id,
                'booker_type' => FacilityReservation::BOOKER_RESIDENT,
                'booked_by_name' => $r4?->name ?? 'Patricia Mendoza',
                'booked_by_phone' => $r4?->mobile_number ?? '09179876543',
                'house_no' => $r4?->house_no ?? 'Blk 5 Lot 19',
                'street_name' => $r4?->street_name ?? 'Kamagong St.',
                'event_title' => 'Weekend Family Poolside Gathering',
                'purpose' => FacilityReservation::PURPOSE_PRIVATE_EVENT,
                'reservation_date' => $today->copy()->addDays(6)->toDateString(),
                'start_time' => '08:00',
                'end_time' => '12:00',
                'duration_hours' => 4.00,
                'attendees_count' => 30,
                'with_lighting' => false,
                'base_fee' => 3000.00,
                'lighting_fee' => 0.00,
                'security_deposit' => 1500.00,
                'total_amount' => 4500.00,
                'payment_status' => FacilityReservation::PAYMENT_PARTIAL,
                'or_number' => 'OR-2026-1052',
                'status' => FacilityReservation::STATUS_PENDING,
                'notes' => '50% reservation downpayment received; balance due before event.',
                'reviewed_by' => null,
                'reviewed_at' => null,
                'created_by' => $admin?->id,
            ],
            [
                'reference_code' => "RES-{$year}-006",
                'facility_id' => $coveredCourt->id,
                'user_id' => null,
                'booker_type' => FacilityReservation::BOOKER_NON_MEMBER,
                'booked_by_name' => 'Antipolo East District Volleyball Club',
                'booked_by_phone' => '09158884422',
                'house_no' => null,
                'street_name' => 'Cogeo Gate 2',
                'event_title' => ' Invitational Volleyball Clinic',
                'purpose' => FacilityReservation::PURPOSE_SPORTS,
                'reservation_date' => $today->copy()->subDays(2)->toDateString(),
                'start_time' => '08:00',
                'end_time' => '12:00',
                'duration_hours' => 4.00,
                'attendees_count' => 50,
                'with_lighting' => false,
                'base_fee' => 4000.00,
                'lighting_fee' => 0.00,
                'security_deposit' => 1000.00,
                'total_amount' => 5000.00,
                'payment_status' => FacilityReservation::PAYMENT_PAID,
                'or_number' => 'OR-2026-1019',
                'status' => FacilityReservation::STATUS_COMPLETED,
                'notes' => 'Completed without facility damages; security deposit refunded.',
                'reviewed_by' => $admin?->id,
                'reviewed_at' => $today->copy()->subDays(4),
                'created_by' => $admin?->id,
            ],
        ];

        foreach ($records as $record) {
            FacilityReservation::updateOrCreate(
                ['reference_code' => $record['reference_code']],
                $record
            );
        }
    }
}
