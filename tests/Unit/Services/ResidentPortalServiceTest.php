<?php

use App\Models\Facility;
use App\Models\FacilityReservation;
use App\Models\OfficialReceipt;
use App\Models\User;
use App\Services\ResidentPortalService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

describe('ResidentPortalService', function () {
    beforeEach(function () {
        $this->service = app(ResidentPortalService::class);
        $this->resident = User::factory()->create([
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
        $this->otherResident = User::factory()->create([
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('returns resident-scoped receipt metrics and blocks cross-resident lookup', function () {
        $own = OfficialReceipt::create([
            'or_number' => 'OR-2026-3001',
            'payor_name' => $this->resident->name,
            'user_id' => $this->resident->id,
            'category' => OfficialReceipt::CATEGORY_MONTHLY_DUES,
            'amount' => 350.00,
            'payment_method' => OfficialReceipt::METHOD_CASH,
            'payment_date' => now()->toDateString(),
            'status' => OfficialReceipt::STATUS_ISSUED,
            'issued_by' => $this->resident->id,
        ]);

        $other = OfficialReceipt::create([
            'or_number' => 'OR-2026-3002',
            'payor_name' => $this->otherResident->name,
            'user_id' => $this->otherResident->id,
            'category' => OfficialReceipt::CATEGORY_MONTHLY_DUES,
            'amount' => 500.00,
            'payment_method' => OfficialReceipt::METHOD_CASH,
            'payment_date' => now()->toDateString(),
            'status' => OfficialReceipt::STATUS_ISSUED,
            'issued_by' => $this->otherResident->id,
        ]);

        $data = $this->service->getReceiptsData($this->resident);
        expect($data['receipts']->total())->toBe(1)
            ->and($data['metrics']['issued_total'])->toBe(350.0)
            ->and($this->service->findReceiptForResident($this->resident, $own->id)?->id)->toBe($own->id)
            ->and($this->service->findReceiptForResident($this->resident, $other->id))->toBeNull();
    });

    it('prevents cancelling an already approved reservation online', function () {
        $facility = Facility::create([
            'code' => 'FAC-CRT-01',
            'name' => 'Covered Court',
            'slug' => 'covered-court',
            'category' => Facility::CATEGORY_COURT,
            'location' => 'Main Plaza',
            'description' => 'All-weather covered community basketball court.',
            'member_rate' => 2500,
            'non_member_rate' => 4000,
            'rate_unit' => Facility::RATE_PER_4_HOURS,
            'is_open_for_reservation' => true,
            'status' => Facility::STATUS_OPEN,
            'opening_time' => '06:00',
            'closing_time' => '22:00',
            'min_booking_hours' => 1,
            'max_booking_hours' => 12,
        ]);

        $approved = FacilityReservation::create([
            'reference_code' => 'RES-2026-401',
            'facility_id' => $facility->id,
            'user_id' => $this->resident->id,
            'booker_type' => FacilityReservation::BOOKER_RESIDENT,
            'booked_by_name' => $this->resident->name,
            'booked_by_phone' => '09172223333',
            'event_title' => 'Approved Basketball Game',
            'purpose' => FacilityReservation::PURPOSE_SPORTS,
            'reservation_date' => Carbon::now('Asia/Manila')->addDays(4)->toDateString(),
            'start_time' => '08:00',
            'end_time' => '12:00',
            'duration_hours' => 4,
            'base_fee' => 2500,
            'lighting_fee' => 0,
            'security_deposit' => 1000,
            'total_amount' => 3500,
            'payment_status' => FacilityReservation::PAYMENT_PAID,
            'status' => FacilityReservation::STATUS_APPROVED,
        ]);

        expect(fn () => $this->service->cancelReservationForResident($this->resident, $approved->id))
            ->toThrow(ValidationException::class);
    });
});
