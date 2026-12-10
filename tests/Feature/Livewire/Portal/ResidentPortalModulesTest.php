<?php

use App\Livewire\Admin\InquiryManager;
use App\Livewire\Portal\PublicAmenities;
use App\Livewire\Portal\ResidentDashboard;
use App\Livewire\Portal\ResidentInquiries;
use App\Livewire\Portal\ResidentProfile;
use App\Livewire\Portal\ResidentReceipts;
use App\Livewire\Portal\ResidentReservations;
use App\Models\AccountVerification;
use App\Models\CommunityInquiry;
use App\Models\Facility;
use App\Models\FacilityReservation;
use App\Models\OfficialReceipt;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

describe('Resident Portal Tier 1 Livewire Modules', function () {
    beforeEach(function () {
        $this->resident = User::factory()->create([
            'name' => 'Elena Mendoza',
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
            'mobile_number' => '09171112222',
            'house_no' => 'Blk 4 Lot 12',
            'street_name' => 'Sampaguita St.',
            'password' => Hash::make('OldSecret123!'),
        ]);

        $this->otherResident = User::factory()->create([
            'name' => 'Carlos Ramos',
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);

        $this->facility = Facility::create([
            'code' => 'FAC-CLUB-01',
            'name' => 'Main Clubhouse',
            'slug' => 'main-clubhouse',
            'category' => Facility::CATEGORY_CLUBHOUSE,
            'location' => 'Sampaguita St.',
            'description' => 'Air-conditioned community clubhouse for gatherings and meetings.',
            'capacity_seated' => 150,
            'capacity_standing' => 220,
            'member_rate' => 3500.00,
            'non_member_rate' => 5500.00,
            'rate_unit' => Facility::RATE_PER_4_HOURS,
            'lighting_fee' => 500.00,
            'security_deposit' => 2000.00,
            'is_open_for_reservation' => true,
            'status' => Facility::STATUS_OPEN,
            'opening_time' => '07:00',
            'closing_time' => '22:00',
            'min_booking_hours' => 2,
            'max_booking_hours' => 12,
            'available_days' => ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'],
        ]);
    });

    it('renders ResidentDashboard with resident-only stats', function () {
        OfficialReceipt::create([
            'or_number' => 'OR-2026-2001',
            'payor_name' => $this->resident->name,
            'user_id' => $this->resident->id,
            'category' => OfficialReceipt::CATEGORY_MONTHLY_DUES,
            'amount' => 700.00,
            'payment_method' => OfficialReceipt::METHOD_CASH,
            'payment_date' => now()->toDateString(),
            'status' => OfficialReceipt::STATUS_ISSUED,
            'issued_by' => $this->resident->id,
        ]);

        Livewire::actingAs($this->resident)
            ->test(ResidentDashboard::class)
            ->assertSee('Elena Mendoza')
            ->assertSee('OR-2026-2001')
            ->assertSee('₱700.00');
    });

    it('scopes ResidentReceipts strictly to the authenticated resident', function () {
        $ownReceipt = OfficialReceipt::create([
            'or_number' => 'OR-2026-2101',
            'payor_name' => $this->resident->name,
            'user_id' => $this->resident->id,
            'category' => OfficialReceipt::CATEGORY_MONTHLY_DUES,
            'amount' => 350.00,
            'payment_method' => OfficialReceipt::METHOD_GCASH,
            'payment_date' => now()->toDateString(),
            'status' => OfficialReceipt::STATUS_ISSUED,
            'issued_by' => $this->resident->id,
        ]);

        $otherReceipt = OfficialReceipt::create([
            'or_number' => 'OR-2026-2199',
            'payor_name' => $this->otherResident->name,
            'user_id' => $this->otherResident->id,
            'category' => OfficialReceipt::CATEGORY_MONTHLY_DUES,
            'amount' => 999.00,
            'payment_method' => OfficialReceipt::METHOD_CASH,
            'payment_date' => now()->toDateString(),
            'status' => OfficialReceipt::STATUS_ISSUED,
            'issued_by' => $this->otherResident->id,
        ]);

        Livewire::actingAs($this->resident)
            ->test(ResidentReceipts::class)
            ->assertSee('OR-2026-2101')
            ->assertDontSee('OR-2026-2199')
            ->call('viewReceipt', $otherReceipt->id)
            ->assertSet('selectedReceiptId', null)
            ->call('viewReceipt', $ownReceipt->id)
            ->assertSet('selectedReceiptId', $ownReceipt->id)
            ->assertDispatched('ui-modal-open', id: 'view-receipt-modal');
    });

    it('allows a resident to request and cancel their own pending reservation while isolating others', function () {
        $bookingDate = Carbon::now('Asia/Manila')->addDays(5)->toDateString();

        Livewire::actingAs($this->resident)
            ->test(ResidentReservations::class)
            ->call('openCreateModal')
            ->set('bookingFacilityId', (string) $this->facility->id)
            ->set('eventTitle', 'Mendoza Family Reunion')
            ->set('purpose', FacilityReservation::PURPOSE_PRIVATE_EVENT)
            ->set('reservationDate', $bookingDate)
            ->set('startTime', '09:00')
            ->set('endTime', '13:00')
            ->set('attendeesCount', '60')
            ->set('withLighting', true)
            ->call('submitReservation')
            ->assertHasNoErrors()
            ->assertDispatched('ui-modal-close', id: 'create-portal-reservation-modal');

        $created = FacilityReservation::where('user_id', $this->resident->id)
            ->where('event_title', 'Mendoza Family Reunion')
            ->first();

        expect($created)->not->toBeNull()
            ->and($created->status)->toBe(FacilityReservation::STATUS_PENDING)
            ->and((float) $created->total_amount)->toBe(6000.00);

        $otherBooking = FacilityReservation::create([
            'reference_code' => 'RES-2026-999',
            'facility_id' => $this->facility->id,
            'user_id' => $this->otherResident->id,
            'booker_type' => FacilityReservation::BOOKER_RESIDENT,
            'booked_by_name' => $this->otherResident->name,
            'booked_by_phone' => '09170001111',
            'event_title' => 'Private Other Party',
            'purpose' => FacilityReservation::PURPOSE_PRIVATE_EVENT,
            'reservation_date' => Carbon::now('Asia/Manila')->addDays(8)->toDateString(),
            'start_time' => '14:00',
            'end_time' => '18:00',
            'duration_hours' => 4,
            'base_fee' => 3500,
            'lighting_fee' => 0,
            'security_deposit' => 2000,
            'total_amount' => 5500,
            'payment_status' => FacilityReservation::PAYMENT_UNPAID,
            'status' => FacilityReservation::STATUS_PENDING,
        ]);

        Livewire::actingAs($this->resident)
            ->test(ResidentReservations::class)
            ->assertSee('Mendoza Family Reunion')
            ->assertDontSee('Private Other Party')
            ->call('openCancelModal', $otherBooking->id)
            ->assertSet('cancellingReservationId', null)
            ->call('openCancelModal', $created->id)
            ->assertSet('cancellingReservationId', $created->id)
            ->set('cancelReason', 'Change of family schedule')
            ->call('confirmCancel')
            ->assertDispatched('ui-modal-close', id: 'cancel-portal-reservation-modal');

        expect($created->fresh()->status)->toBe(FacilityReservation::STATUS_CANCELLED);
    });

    it('defaults attendees_count to 10 when a resident submits a reservation without specifying attendees', function () {
        $bookingDate = Carbon::now('Asia/Manila')->addDays(6)->toDateString();

        Livewire::actingAs($this->resident)
            ->test(ResidentReservations::class)
            ->call('openCreateModal')
            ->set('bookingFacilityId', (string) $this->facility->id)
            ->set('eventTitle', 'Quiet Family Dinner')
            ->set('purpose', FacilityReservation::PURPOSE_PRIVATE_EVENT)
            ->set('reservationDate', $bookingDate)
            ->set('startTime', '09:00')
            ->set('endTime', '13:00')
            ->set('attendeesCount', '')
            ->call('submitReservation')
            ->assertHasNoErrors()
            ->assertDispatched('ui-modal-close', id: 'create-portal-reservation-modal');

        $created = FacilityReservation::where('user_id', $this->resident->id)
            ->where('event_title', 'Quiet Family Dinner')
            ->first();

        expect($created)->not->toBeNull()
            ->and($created->attendees_count)->toBe(10);
    });

    it('checks live facility availability and detects schedule conflicts on PublicAmenities', function () {
        $targetDate = Carbon::now('Asia/Manila')->addDays(7)->toDateString();

        Livewire::test(PublicAmenities::class)
            ->set('selectedFacilityId', (string) $this->facility->id)
            ->set('reservationDate', $targetDate)
            ->set('startTime', '09:00')
            ->set('endTime', '13:00')
            ->assertSee('Slot available for online booking')
            ->assertSee('₱3,500.00');

        FacilityReservation::create([
            'reference_code' => 'RES-2026-888',
            'facility_id' => $this->facility->id,
            'user_id' => $this->otherResident->id,
            'booker_type' => FacilityReservation::BOOKER_RESIDENT,
            'booked_by_name' => $this->otherResident->name,
            'booked_by_phone' => '09170001111',
            'event_title' => 'Private Secret Party',
            'purpose' => FacilityReservation::PURPOSE_PRIVATE_EVENT,
            'reservation_date' => $targetDate,
            'start_time' => '10:00',
            'end_time' => '14:00',
            'duration_hours' => 4,
            'attendees_count' => 30,
            'base_fee' => 3500,
            'lighting_fee' => 0,
            'security_deposit' => 2000,
            'total_amount' => 5500,
            'payment_status' => FacilityReservation::PAYMENT_UNPAID,
            'status' => FacilityReservation::STATUS_APPROVED,
        ]);

        Livewire::test(PublicAmenities::class)
            ->set('selectedFacilityId', (string) $this->facility->id)
            ->set('reservationDate', $targetDate)
            ->set('startTime', '09:00')
            ->set('endTime', '13:00')
            ->assertSee('Selected slot unavailable')
            ->assertSee('10:00 AM – 2:00 PM')
            ->assertSee('10:00 AM (Reserved)')
            ->assertDontSee('Private Secret Party')
            ->assertDontSee($this->otherResident->name);
    });

    it('disables fully booked dates in the PublicAmenities calendar and ignores selecting them', function () {
        $fullDate = Carbon::now('Asia/Manila')->addDays(9)->toDateString();
        $openDate = Carbon::now('Asia/Manila')->addDays(10)->toDateString();

        FacilityReservation::create([
            'reference_code' => 'RES-2026-889',
            'facility_id' => $this->facility->id,
            'user_id' => $this->otherResident->id,
            'booker_type' => FacilityReservation::BOOKER_RESIDENT,
            'booked_by_name' => $this->otherResident->name,
            'booked_by_phone' => '09170001111',
            'event_title' => 'All-Day Community Event',
            'purpose' => FacilityReservation::PURPOSE_COMMUNITY_PROGRAM,
            'reservation_date' => $fullDate,
            'start_time' => '07:00',
            'end_time' => '22:00',
            'duration_hours' => 15,
            'attendees_count' => 100,
            'base_fee' => 3500,
            'lighting_fee' => 0,
            'security_deposit' => 2000,
            'total_amount' => 5500,
            'payment_status' => FacilityReservation::PAYMENT_PAID,
            'status' => FacilityReservation::STATUS_APPROVED,
        ]);

        Livewire::test(PublicAmenities::class)
            ->set('selectedFacilityId', (string) $this->facility->id)
            ->call('selectDate', $openDate)
            ->assertSet('reservationDate', $openDate)
            ->call('selectDate', $fullDate)
            ->assertSet('reservationDate', $openDate);
    });

    it('prefills ResidentReservations booking modal when arriving from public amenities booking link', function () {
        $targetDate = Carbon::now('Asia/Manila')->addDays(7)->toDateString();

        Livewire::withQueryParams([
            'book' => '1',
            'facility' => (string) $this->facility->id,
            'date' => $targetDate,
            'start' => '14:00',
            'end' => '18:00',
            'lighting' => '1',
        ])
            ->actingAs($this->resident)
            ->test(ResidentReservations::class)
            ->assertSet('bookingFacilityId', (string) $this->facility->id)
            ->assertSet('reservationDate', $targetDate)
            ->assertSet('startTime', '14:00')
            ->assertSet('endTime', '18:00')
            ->assertSet('withLighting', true)
            ->assertDispatched('ui-modal-open', id: 'create-portal-reservation-modal');
    });

    it('blocks a resident from requesting another reservation while they have a pending or approved reservation', function () {
        $existingDate = Carbon::now('Asia/Manila')->addDays(5)->toDateString();
        $secondDate = Carbon::now('Asia/Manila')->addDays(12)->toDateString();

        $approved = FacilityReservation::create([
            'reference_code' => 'RES-2026-777',
            'facility_id' => $this->facility->id,
            'user_id' => $this->resident->id,
            'booker_type' => FacilityReservation::BOOKER_RESIDENT,
            'booked_by_name' => $this->resident->name,
            'booked_by_phone' => '09171112222',
            'event_title' => 'Existing Approved Gathering',
            'purpose' => FacilityReservation::PURPOSE_PRIVATE_EVENT,
            'reservation_date' => $existingDate,
            'start_time' => '09:00',
            'end_time' => '13:00',
            'duration_hours' => 4,
            'attendees_count' => 40,
            'base_fee' => 3500,
            'lighting_fee' => 0,
            'security_deposit' => 2000,
            'total_amount' => 5500,
            'payment_status' => FacilityReservation::PAYMENT_PAID,
            'status' => FacilityReservation::STATUS_APPROVED,
        ]);

        Livewire::actingAs($this->resident)
            ->test(ResidentReservations::class)
            ->assertSee('Active reservation in progress')
            ->call('openCreateModal')
            ->assertNotDispatched('ui-modal-open')
            ->set('bookingFacilityId', (string) $this->facility->id)
            ->set('eventTitle', 'Second Concurrent Booking')
            ->set('purpose', FacilityReservation::PURPOSE_PRIVATE_EVENT)
            ->set('reservationDate', $secondDate)
            ->set('startTime', '09:00')
            ->set('endTime', '13:00')
            ->call('submitReservation')
            ->assertHasErrors(['bookingFacilityId']);

        expect(FacilityReservation::where('event_title', 'Second Concurrent Booking')->exists())->toBeFalse();

        // Once completed, the resident can request a new reservation
        $approved->update(['status' => FacilityReservation::STATUS_COMPLETED]);

        Livewire::actingAs($this->resident)
            ->test(ResidentReservations::class)
            ->call('openCreateModal')
            ->assertDispatched('ui-modal-open', id: 'create-portal-reservation-modal')
            ->set('bookingFacilityId', (string) $this->facility->id)
            ->set('eventTitle', 'Next Community Event')
            ->set('purpose', FacilityReservation::PURPOSE_PRIVATE_EVENT)
            ->set('reservationDate', $secondDate)
            ->set('startTime', '09:00')
            ->set('endTime', '13:00')
            ->call('submitReservation')
            ->assertHasNoErrors();

        expect(FacilityReservation::where('event_title', 'Next Community Event')->exists())->toBeTrue();
    });

    it('allows a resident to send a follow-up reply to an already replied inquiry and reopens resolved inquiries', function () {
        $admin = User::factory()->admin()->create(['name' => 'Secretary Reyes']);

        $repliedInquiry = CommunityInquiry::create([
            'reference_code' => 'INQ-2026-0201',
            'user_id' => $this->resident->id,
            'name' => $this->resident->name,
            'email' => $this->resident->email,
            'topic' => 'Facility rental',
            'message' => 'Are extra chairs available for our event?',
            'admin_reply' => 'Yes, up to 40 extra monoblock chairs can be requested.',
            'replied_by' => $admin->id,
            'replied_at' => now()->subHour(),
            'status' => CommunityInquiry::STATUS_RESOLVED,
        ]);

        $unrepliedInquiry = CommunityInquiry::create([
            'reference_code' => 'INQ-2026-0202',
            'user_id' => $this->resident->id,
            'name' => $this->resident->name,
            'email' => $this->resident->email,
            'topic' => 'General inquiry',
            'message' => 'What time does the office open on Saturday?',
            'status' => CommunityInquiry::STATUS_OPEN,
        ]);

        // Resident cannot reply before HOA responds
        Livewire::actingAs($this->resident)
            ->test(ResidentInquiries::class)
            ->call('viewInquiry', $unrepliedInquiry->id)
            ->set('replyMessage', 'Just checking in again.')
            ->call('sendReply')
            ->assertHasErrors(['replyMessage']);

        // Resident can send a follow-up reply once HOA has replied
        Livewire::actingAs($this->resident)
            ->test(ResidentInquiries::class)
            ->call('viewInquiry', $repliedInquiry->id)
            ->set('replyMessage', 'Thank you! Please include 20 extra chairs for our booking.')
            ->call('sendReply')
            ->assertHasNoErrors()
            ->assertSee('Thank you! Please include 20 extra chairs for our booking.');

        $repliedInquiry->refresh();
        expect($repliedInquiry->status)->toBe(CommunityInquiry::STATUS_IN_PROGRESS)
            ->and($repliedInquiry->replies()->count())->toBe(2);

        // Admin sees the resident follow-up in the conversation thread
        Livewire::actingAs($admin)
            ->test(InquiryManager::class)
            ->call('viewInquiry', $repliedInquiry->id)
            ->assertSee('Yes, up to 40 extra monoblock chairs can be requested.')
            ->assertSee('Thank you! Please include 20 extra chairs for our booking.');
    });

    it('updates resident profile, password, and allows verification resubmission when rejected', function () {
        Storage::fake('local');

        AccountVerification::create([
            'user_id' => $this->resident->id,
            'status' => AccountVerification::STATUS_REJECTED,
            'document_type' => 'utility_bill',
            'rejection_reason' => 'Document image was unreadable.',
            'submitted_at' => now()->subDay(),
        ]);

        Livewire::actingAs($this->resident)
            ->test(ResidentProfile::class)
            ->set('mobileNumber', '09179998888')
            ->set('emergencyContactName', 'Juan Mendoza')
            ->set('emergencyContactPhone', '09175554444')
            ->call('saveProfile')
            ->assertHasNoErrors();

        expect($this->resident->fresh()->mobile_number)->toBe('09179998888')
            ->and($this->resident->fresh()->emergency_contact_name)->toBe('Juan Mendoza');

        Livewire::actingAs($this->resident)
            ->test(ResidentProfile::class)
            ->set('currentPassword', 'WrongPassword1!')
            ->set('newPassword', 'NewSecret123!')
            ->set('newPasswordConfirmation', 'NewSecret123!')
            ->call('updatePassword')
            ->assertHasErrors(['currentPassword']);

        Livewire::actingAs($this->resident)
            ->test(ResidentProfile::class)
            ->set('currentPassword', 'OldSecret123!')
            ->set('newPassword', 'NewSecret123!')
            ->set('newPasswordConfirmation', 'NewSecret123!')
            ->call('updatePassword')
            ->assertHasNoErrors();

        expect(Hash::check('NewSecret123!', $this->resident->fresh()->password))->toBeTrue();

        $file = UploadedFile::fake()->create('residency.pdf', 250, 'application/pdf');

        Livewire::actingAs($this->resident)
            ->test(ResidentProfile::class)
            ->set('documentType', 'barangay_cert')
            ->set('proofDocument', $file)
            ->call('submitVerification')
            ->assertHasNoErrors();

        $latest = $this->resident->fresh()->latestVerification;
        expect($latest)->not->toBeNull()
            ->and($latest->status)->toBe(AccountVerification::STATUS_PENDING)
            ->and($latest->document_type)->toBe('barangay_cert');
    });

    it('lets residents view HOA replies to their inquiries and isolates other residents', function () {
        $admin = User::factory()->admin()->create(['name' => 'Secretary Reyes']);

        $repliedByAccount = CommunityInquiry::create([
            'reference_code' => 'INQ-2026-0101',
            'user_id' => $this->resident->id,
            'name' => $this->resident->name,
            'email' => $this->resident->email,
            'topic' => 'Facility rental',
            'message' => 'Can we use the sound system for our family reunion?',
            'admin_reply' => 'Yes, the clubhouse sound system is included in your 4-hour rental.',
            'replied_by' => $admin->id,
            'replied_at' => now()->subHour(),
            'status' => CommunityInquiry::STATUS_RESOLVED,
        ]);

        $awaitingByEmail = CommunityInquiry::create([
            'reference_code' => 'INQ-2026-0102',
            'user_id' => null,
            'name' => $this->resident->name,
            'email' => strtolower($this->resident->email),
            'topic' => 'General inquiry',
            'message' => 'What time does the HOA office open on Saturdays?',
            'status' => CommunityInquiry::STATUS_OPEN,
        ]);

        $otherResidentInquiry = CommunityInquiry::create([
            'reference_code' => 'INQ-2026-0199',
            'user_id' => $this->otherResident->id,
            'name' => $this->otherResident->name,
            'email' => $this->otherResident->email,
            'topic' => 'General inquiry',
            'message' => 'Private inquiry from another resident.',
            'admin_reply' => 'Confidential reply meant only for Carlos.',
            'replied_by' => $admin->id,
            'replied_at' => now(),
            'status' => CommunityInquiry::STATUS_RESOLVED,
        ]);

        $this->actingAs($this->resident)
            ->get(route('portal.inquiries.index'))
            ->assertOk()
            ->assertSee('My Inquiries');

        Livewire::actingAs($this->resident)
            ->test(ResidentInquiries::class)
            ->assertSee('INQ-2026-0101')
            ->assertSee('INQ-2026-0102')
            ->assertDontSee('INQ-2026-0199')
            ->assertDontSee('Confidential reply meant only for Carlos.')
            ->set('replyState', 'replied')
            ->assertSee('INQ-2026-0101')
            ->assertDontSee('INQ-2026-0102')
            ->set('replyState', 'awaiting')
            ->assertSee('INQ-2026-0102')
            ->assertDontSee('INQ-2026-0101')
            ->call('clearFilters')
            ->call('viewInquiry', $otherResidentInquiry->id)
            ->assertSet('selectedInquiryId', null)
            ->call('viewInquiry', $repliedByAccount->id)
            ->assertSet('selectedInquiryId', $repliedByAccount->id)
            ->assertDispatched('ui-modal-open', id: 'view-inquiry-modal')
            ->assertSee('Yes, the clubhouse sound system is included in your 4-hour rental.')
            ->assertSee('Secretary Reyes');

        Livewire::actingAs($this->resident)
            ->test(ResidentDashboard::class)
            ->assertSee('Recent HOA Replies')
            ->assertSee('INQ-2026-0101')
            ->assertSee('Yes, the clubhouse sound system is included in your 4-hour rental.')
            ->assertDontSee('INQ-2026-0199');
    });
});
