<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Facility;
use App\Models\FacilityReservation;
use App\Models\User;
use App\Services\FacilityReservationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

describe('FacilityReservationService Unit Tests', function () {
    beforeEach(function () {
        $this->service = app(FacilityReservationService::class);
        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->facility = Facility::create([
            'code' => 'FAC-001',
            'name' => 'Main Clubhouse',
            'slug' => 'main-clubhouse',
            'category' => Facility::CATEGORY_CLUBHOUSE,
            'location' => 'Phase 1 Main Compound',
            'description' => 'Air-conditioned community clubhouse.',
            'capacity_seated' => 150,
            'capacity_standing' => 220,
            'member_rate' => 3500.00,
            'non_member_rate' => 5500.00,
            'rate_unit' => Facility::RATE_PER_4_HOURS,
            'lighting_fee' => 400.00,
            'security_deposit' => 2000.00,
            'is_open_for_reservation' => true,
            'status' => Facility::STATUS_OPEN,
            'opening_time' => '08:00',
            'closing_time' => '22:00',
            'min_booking_hours' => 4,
            'max_booking_hours' => 8,
            'advance_lead_days' => 3,
            'available_from_date' => '2026-11-01',
            'available_until_date' => '2026-11-30',
            'available_days' => ['fri', 'sat', 'sun'],
            'unavailable_dates' => '2026-11-15',
            'created_by' => $this->admin->id,
        ]);
    });

    it('computes accurate fees for member, non-member, and HOA official bookings', function () {
        $memberFees = $this->service->calculateFees($this->facility, FacilityReservation::BOOKER_RESIDENT, 4.0, true);
        expect($memberFees['base_fee'])->toBe(3500.00)
            ->and($memberFees['lighting_fee'])->toBe(400.00)
            ->and($memberFees['security_deposit'])->toBe(2000.00)
            ->and($memberFees['total_amount'])->toBe(5900.00);

        $guestFees = $this->service->calculateFees($this->facility, FacilityReservation::BOOKER_NON_MEMBER, 8.0, false);
        expect($guestFees['base_fee'])->toBe(11000.00)
            ->and($guestFees['total_amount'])->toBe(13000.00);

        $hoaFees = $this->service->calculateFees($this->facility, FacilityReservation::BOOKER_HOA_OFFICIAL, 4.0, true);
        expect($hoaFees['total_amount'])->toBe(0.00);
    });

    it('enforces facility available weekdays, blackout dates, operating hours, and duration limits', function () {
        // 2026-11-14 is a Saturday (valid)
        $reservation = $this->service->create([
            'facility_id' => $this->facility->id,
            'booker_type' => 'resident',
            'booked_by_name' => 'Maria Clara',
            'booked_by_phone' => '09171112222',
            'event_title' => 'Saturday Reception',
            'purpose' => 'private_event',
            'reservation_date' => '2026-11-14',
            'start_time' => '13:00',
            'end_time' => '17:00',
            'attendees_count' => 80,
            'payment_status' => 'paid',
            'status' => 'approved',
        ], $this->admin->id);

        expect($reservation->reference_code)->toStartWith('RES-');

        // 2026-11-16 is a Monday (not in ['fri', 'sat', 'sun'])
        expect(fn () => $this->service->validateFacilityAvailability($this->facility, '2026-11-16', '09:00', '13:00'))
            ->toThrow(ValidationException::class);

        // 2026-11-15 is a Sunday but on the blackout list
        expect(fn () => $this->service->validateFacilityAvailability($this->facility, '2026-11-15', '09:00', '13:00'))
            ->toThrow(ValidationException::class);

        // 2 hours is below min_booking_hours (4)
        expect(fn () => $this->service->validateFacilityAvailability($this->facility, '2026-11-21', '09:00', '11:00'))
            ->toThrow(ValidationException::class);
    });
});
