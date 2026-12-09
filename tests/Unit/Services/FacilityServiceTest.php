<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Facility;
use App\Models\User;
use App\Services\FacilityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

describe('FacilityService Unit Tests', function () {
    beforeEach(function () {
        $this->service = app(FacilityService::class);
        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
    });

    it('creates a facility with sequential facility code and unique slug', function () {
        $facility = $this->service->create([
            'name' => 'Bagong Nayon 1 Covered Court',
            'category' => Facility::CATEGORY_COURT,
            'location' => 'Phase 1 Central Plaza',
            'description' => 'Full-sized covered basketball court.',
            'capacity_seated' => 150,
            'capacity_standing' => 250,
            'member_rate' => 300.00,
            'non_member_rate' => 500.00,
            'rate_unit' => Facility::RATE_PER_HOUR,
            'status' => Facility::STATUS_OPEN,
            'is_open_for_reservation' => true,
            'opening_time' => '06:00',
            'closing_time' => '22:00',
            'available_days' => ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'],
            'min_booking_hours' => 1,
            'max_booking_hours' => 4,
            'advance_lead_days' => 1,
        ], $this->admin->id);

        expect($facility->code)->toStartWith('FAC-');
        expect($facility->slug)->toBe('bagong-nayon-1-covered-court');
        expect($facility->is_open_for_reservation)->toBeTrue();
    });

    it('evaluates date and time slot availability accurately via isAvailableForSlot', function () {
        $facility = $this->service->create([
            'name' => 'Main Function Hall',
            'category' => Facility::CATEGORY_HALL,
            'location' => 'Phase 2 Clubhouse',
            'description' => 'Air-conditioned function hall.',
            'capacity_seated' => 100,
            'capacity_standing' => 150,
            'member_rate' => 3500.00,
            'non_member_rate' => 5500.00,
            'rate_unit' => Facility::RATE_PER_4_HOURS,
            'status' => Facility::STATUS_OPEN,
            'is_open_for_reservation' => true,
            'available_from_date' => '2026-11-01',
            'available_until_date' => '2026-11-30',
            'opening_time' => '08:00',
            'closing_time' => '21:00',
            'available_days' => ['sat', 'sun'],
            'unavailable_dates' => '2026-11-15',
            'min_booking_hours' => 2,
            'max_booking_hours' => 8,
            'advance_lead_days' => 2,
        ], $this->admin->id);

        // 2026-11-14 is a Saturday inside the date window and operating hours
        expect($this->service->isAvailableForSlot($facility, '2026-11-14', '09:00', '13:00'))->toBeTrue();

        // 2026-11-15 is Sunday but listed in unavailable_dates blackout list
        expect($this->service->isAvailableForSlot($facility, '2026-11-15', '09:00', '13:00'))->toBeFalse();

        // 2026-11-16 is a Monday (not in available_days ['sat', 'sun'])
        expect($this->service->isAvailableForSlot($facility, '2026-11-16', '09:00', '13:00'))->toBeFalse();

        // Outside operating hours (07:00 is before 08:00 opening_time)
        expect($this->service->isAvailableForSlot($facility, '2026-11-14', '07:00', '11:00'))->toBeFalse();

        // Outside date window (December 2026 is after 2026-11-30)
        expect($this->service->isAvailableForSlot($facility, '2026-12-05', '09:00', '13:00'))->toBeFalse();

        // Closed for reservation
        $this->service->toggleReservationOpen($facility);
        expect($this->service->isAvailableForSlot($facility->fresh(), '2026-11-14', '09:00', '13:00'))->toBeFalse();
    });
});
