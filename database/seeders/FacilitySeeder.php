<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first() ?? User::first();
        $today = Carbon::now('Asia/Manila')->startOfDay();

        $facilities = [
            [
                'code' => 'FAC-001',
                'name' => 'Covered Court',
                'slug' => 'covered-court',
                'category' => Facility::CATEGORY_COURT,
                'location' => 'Cluster I, Bagong Nayon 1, Antipolo, 1870 Rizal',
                'description' => 'A full-size all-weather covered court with bleacher seating, elevated stage, and electronic scoreboard. Used for village assemblies, sports tournaments, and large gatherings.',
                'capacity_seated' => 400,
                'capacity_standing' => 600,
                'amenities' => "All-weather steel roof & bleachers\nElectronic scoreboard & shot clocks\nElevated concrete stage\nPerimeter LED floodlights\nMale & female locker restrooms",
                'rules' => "Reservation must be filed at least 5 days before the event.\nRefundable security deposit of PHP 1,000 is required for tournaments and private events.\nNon-marking rubber shoes are required on the painted court surface.\nFloodlights and PA sound system must be turned off by 10:00 PM.",
                'member_rate' => 2500.00,
                'non_member_rate' => 4000.00,
                'rate_unit' => Facility::RATE_PER_4_HOURS,
                'lighting_fee' => 300.00,
                'security_deposit' => 1000.00,
                'is_open_for_reservation' => true,
                'status' => Facility::STATUS_OPEN,
                'opening_time' => '06:00',
                'closing_time' => '22:00',
                'min_booking_hours' => 2,
                'max_booking_hours' => 8,
                'advance_lead_days' => 5,
                'available_from_date' => $today->toDateString(),
                'available_until_date' => $today->copy()->addMonths(6)->toDateString(),
                'available_days' => ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'],
                'unavailable_dates' => $today->copy()->addDays(14)->toDateString(),
                'availability_notes' => 'Open daily 6:00 AM – 10:00 PM. Blocked every 2nd Monday morning for court floor buffing.',
                'created_by' => $admin?->id,
            ],
            [
                'code' => 'FAC-003',
                'name' => 'Multipurpose Hall',
                'slug' => 'multipurpose-hall',
                'category' => Facility::CATEGORY_HALL,
                'location' => 'Cluster I, Bagong Nayon 1, Antipolo, 1870 Rizal',
                'description' => 'A versatile multi-purpose hall suitable for committee meetings, workshops, seminars, and family gatherings up to 60 persons.',
                'capacity_seated' => 60,
                'capacity_standing' => 80,
                'amenities' => "Ceiling fans and exhaust ventilation\nWhiteboard and markers\nFolding tables and 60 monoblock chairs\nRestrooms",
                'rules' => "Reservation must be filed at least 3 days before the event.\nRefundable damage deposit of PHP 1,000 is required.",
                'member_rate' => 1800.00,
                'non_member_rate' => 3000.00,
                'rate_unit' => Facility::RATE_PER_4_HOURS,
                'lighting_fee' => 0.00,
                'security_deposit' => 1000.00,
                'is_open_for_reservation' => true,
                'status' => Facility::STATUS_OPEN,
                'opening_time' => '08:00',
                'closing_time' => '21:00',
                'min_booking_hours' => 4,
                'max_booking_hours' => 8,
                'advance_lead_days' => 3,
                'available_from_date' => $today->toDateString(),
                'available_until_date' => $today->copy()->addMonths(4)->toDateString(),
                'available_days' => ['mon', 'tue', 'wed', 'thu', 'fri', 'sat'],
                'unavailable_dates' => null,
                'availability_notes' => 'Open Monday through Saturday, 8:00 AM – 9:00 PM. Reserved on Sundays for HOA committee sessions.',
                'created_by' => $admin?->id,
            ],
        ];

        Facility::whereIn('code', ['FAC-002', 'FAC-004', 'FAC-005', 'FAC-006'])->delete();

        foreach ($facilities as $item) {
            Facility::updateOrCreate(
                ['code' => $item['code']],
                $item
            );
        }
    }
}
