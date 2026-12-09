<?php

use App\Livewire\Admin\NotificationBell;
use App\Models\AccountVerification;
use App\Models\CommunityInquiry;
use App\Models\Facility;
use App\Models\FacilityReservation;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Livewire;

describe('Admin NotificationBell', function () {
    beforeEach(function () {
        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Elena Reyes',
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('displays pending facility bookings, verifications, and open inquiries with unread badge', function () {
        $facility = Facility::create([
            'code' => 'FAC-NOTIF-1',
            'name' => 'Covered Court',
            'slug' => 'covered-court-notif',
            'category' => Facility::CATEGORY_COURT,
            'location' => 'Cluster I, Bagong Nayon 1, Antipolo, 1870 Rizal',
            'description' => 'Community court.',
            'member_rate' => 2500,
            'non_member_rate' => 4000,
            'rate_unit' => Facility::RATE_PER_4_HOURS,
            'lighting_fee' => 300,
            'security_deposit' => 1000,
            'is_open_for_reservation' => true,
            'status' => Facility::STATUS_OPEN,
            'opening_time' => '06:00',
            'closing_time' => '22:00',
            'min_booking_hours' => 2,
            'max_booking_hours' => 8,
        ]);

        FacilityReservation::create([
            'reference_code' => 'RES-2026-888',
            'facility_id' => $facility->id,
            'user_id' => $this->resident->id,
            'booker_type' => FacilityReservation::BOOKER_RESIDENT,
            'booked_by_name' => $this->resident->name,
            'booked_by_phone' => '09171234567',
            'event_title' => 'Cluster I Sportsfest',
            'purpose' => 'sports',
            'reservation_date' => Carbon::now('Asia/Manila')->addDays(5)->toDateString(),
            'start_time' => '08:00',
            'end_time' => '12:00',
            'duration_hours' => 4,
            'base_fee' => 2500,
            'lighting_fee' => 0,
            'security_deposit' => 1000,
            'total_amount' => 3500,
            'payment_status' => FacilityReservation::PAYMENT_UNPAID,
            'status' => FacilityReservation::STATUS_PENDING,
        ]);

        AccountVerification::create([
            'user_id' => $this->resident->id,
            'status' => AccountVerification::STATUS_PENDING,
            'document_type' => 'barangay_cert',
            'submitted_at' => now(),
        ]);

        $inquiry = CommunityInquiry::create([
            'reference_code' => 'INQ-2026-0001',
            'name' => 'Carlo Mendoza',
            'email' => 'carlo@gmail.com',
            'topic' => 'Facility rental',
            'message' => 'Asking about weekend Multipurpose Hall availability.',
            'status' => CommunityInquiry::STATUS_OPEN,
        ]);

        Livewire::actingAs($this->admin)
            ->test(NotificationBell::class)
            ->assertSee('3 pending')
            ->assertSee('RES-2026-888')
            ->assertSee('Elena Reyes')
            ->assertSee('INQ-2026-0001')
            ->call('markAllRead')
            ->assertDontSee('data-notification-badge', false)
            ->call('resolveInquiry', $inquiry->id)
            ->assertSee('2 pending');

        expect($inquiry->fresh()->status)->toBe(CommunityInquiry::STATUS_RESOLVED);
    });

    it('shows an empty caught-up state when there are no pending items', function () {
        Livewire::actingAs($this->admin)
            ->test(NotificationBell::class)
            ->assertSee('all caught up')
            ->assertDontSee('data-notification-badge', false);
    });
});
