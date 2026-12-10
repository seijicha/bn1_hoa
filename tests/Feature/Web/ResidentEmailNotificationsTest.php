<?php

use App\Livewire\Admin\AdvisoryManager;
use App\Mail\AccountVerifiedMail;
use App\Mail\CommunityAdvisoryMail;
use App\Mail\FacilityBookingReceiptMail;
use App\Models\AccountVerification;
use App\Models\Advisory;
use App\Models\Facility;
use App\Models\FacilityReservation;
use App\Models\OfficialReceipt;
use App\Models\User;
use App\Services\AccountVerificationService;
use App\Services\AdvisoryService;
use App\Services\FacilityReservationService;
use App\Services\OfficialReceiptService;
use App\Services\ResidentPortalService;
use Carbon\Carbon;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;

use function Pest\Laravel\get;
use function Pest\Laravel\post;

describe('Resident Email Notifications & Password Reset', function () {
    beforeEach(function () {
        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Liza Bautista',
            'email' => 'liza.bautista@gmail.com',
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
            'mobile_number' => '09171234567',
        ]);

        $this->inactiveResident = User::factory()->create([
            'name' => 'Marco Cruz',
            'email' => 'marco.cruz@gmail.com',
            'role' => User::ROLE_RESIDENT,
            'is_active' => false,
        ]);
    });

    it('requires a valid personal email address during resident registration', function () {
        post(route('register.submit'), [
            'name' => 'No Email Resident',
            'username' => 'noemailresident',
            'email' => '',
            'house_no' => 'Blk 2 Lot 8',
            'street_name' => 'Sampaguita St.',
            'residency_type' => 'homeowner',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
        ])->assertSessionHasErrors(['email']);
    });

    it('queues a booking receipt email when a resident books a facility and when an official receipt is issued', function () {
        Mail::fake();

        $facility = Facility::create([
            'code' => 'FAC-HALL-01',
            'name' => 'Function Hall',
            'slug' => 'function-hall',
            'category' => Facility::CATEGORY_HALL,
            'location' => 'Main Clubhouse Wing',
            'description' => 'Multi-purpose function hall for community gatherings.',
            'member_rate' => 1800,
            'non_member_rate' => 3000,
            'rate_unit' => Facility::RATE_PER_4_HOURS,
            'lighting_fee' => 200,
            'security_deposit' => 1000,
            'is_open_for_reservation' => true,
            'status' => Facility::STATUS_OPEN,
            'opening_time' => '07:00',
            'closing_time' => '22:00',
            'min_booking_hours' => 2,
            'max_booking_hours' => 12,
        ]);

        $reservation = app(ResidentPortalService::class)->createReservationForResident($this->resident, [
            'facility_id' => $facility->id,
            'event_title' => 'Bautista Anniversary',
            'purpose' => 'private_event',
            'reservation_date' => Carbon::now('Asia/Manila')->addDays(6)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '14:00',
            'attendees_count' => 45,
            'with_lighting' => false,
        ]);

        Mail::assertQueued(FacilityBookingReceiptMail::class, function (FacilityBookingReceiptMail $mail) use ($reservation) {
            return $mail->hasTo('liza.bautista@gmail.com')
                && $mail->reservation?->id === $reservation->id
                && $mail->event === FacilityBookingReceiptMail::EVENT_BOOKING;
        });

        Mail::assertQueued(FacilityBookingReceiptMail::class, function (FacilityBookingReceiptMail $mail) use ($reservation) {
            return $mail->hasTo((string) config('mail.from.address'))
                && $mail->hasReplyTo('liza.bautista@gmail.com')
                && $mail->reservation?->id === $reservation->id
                && $mail->event === FacilityBookingReceiptMail::EVENT_ADMIN_NEW_BOOKING;
        });

        app(OfficialReceiptService::class)->create([
            'payor_name' => $this->resident->name,
            'user_id' => $this->resident->id,
            'category' => OfficialReceipt::CATEGORY_FACILITY_RENTAL,
            'facility_reservation_id' => $reservation->id,
            'amount' => 2800.00,
            'payment_method' => OfficialReceipt::METHOD_GCASH,
            'payment_date' => now()->toDateString(),
        ], $this->admin->id);

        Mail::assertQueued(FacilityBookingReceiptMail::class, 3);
    });

    it('emails the resident when an admin approves or cancels their facility reservation', function () {
        Mail::fake();

        $facility = Facility::create([
            'code' => 'FAC-COURT-01',
            'name' => 'Covered Court',
            'slug' => 'covered-court',
            'category' => Facility::CATEGORY_COURT,
            'location' => 'Cluster I, Bagong Nayon 1, Antipolo, 1870 Rizal',
            'description' => 'Community covered court.',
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

        $reservation = app(ResidentPortalService::class)->createReservationForResident($this->resident, [
            'facility_id' => $facility->id,
            'event_title' => 'Youth League Finals',
            'purpose' => 'sports',
            'reservation_date' => Carbon::now('Asia/Manila')->addDays(7)->toDateString(),
            'start_time' => '14:00',
            'end_time' => '18:00',
            'attendees_count' => 80,
            'with_lighting' => true,
        ]);

        $reservationService = app(FacilityReservationService::class);
        $reservationService->setStatus($reservation, FacilityReservation::STATUS_APPROVED, [], $this->admin->id);

        Mail::assertQueued(FacilityBookingReceiptMail::class, function (FacilityBookingReceiptMail $mail) use ($reservation) {
            return $mail->hasTo('liza.bautista@gmail.com')
                && $mail->reservation?->id === $reservation->id
                && $mail->event === FacilityBookingReceiptMail::EVENT_APPROVED;
        });

        $reservationService->setStatus($reservation->fresh(), FacilityReservation::STATUS_CANCELLED, [
            'rejection_reason' => 'Scheduled emergency roof maintenance on that date.',
        ], $this->admin->id);

        Mail::assertQueued(FacilityBookingReceiptMail::class, function (FacilityBookingReceiptMail $mail) use ($reservation) {
            return $mail->hasTo('liza.bautista@gmail.com')
                && $mail->reservation?->id === $reservation->id
                && $mail->event === FacilityBookingReceiptMail::EVENT_CANCELLED;
        });

        $approvedHtml = (new FacilityBookingReceiptMail(
            reservation: $reservation->fresh(),
            event: FacilityBookingReceiptMail::EVENT_APPROVED,
        ))->render();
        expect($approvedHtml)
            ->toContain('Facility Reservation Approved')
            ->toContain('Youth League Finals');

        $cancelledHtml = (new FacilityBookingReceiptMail(
            reservation: $reservation->fresh(),
            event: FacilityBookingReceiptMail::EVENT_CANCELLED,
        ))->render();
        expect($cancelledHtml)
            ->toContain('Facility Reservation Cancelled')
            ->toContain('Scheduled emergency roof maintenance on that date.');

        $adminHtml = (new FacilityBookingReceiptMail(
            reservation: $reservation->fresh(),
            event: FacilityBookingReceiptMail::EVENT_ADMIN_NEW_BOOKING,
        ))->render();
        expect($adminHtml)
            ->toContain('New Facility Booking Request')
            ->toContain('Review in Admin Calendar');
    });

    it('queues community advisory emails only to active residents when published', function () {
        Mail::fake();

        app(AdvisoryService::class)->create([
            'title' => 'Draft Notice Only',
            'category' => 'general',
            'summary' => 'Should not trigger email yet.',
            'content' => 'Draft body content.',
            'status' => Advisory::STATUS_DRAFT,
        ], $this->admin->id);

        Mail::assertNothingQueued();

        app(AdvisoryService::class)->create([
            'title' => 'Scheduled Water Interruption',
            'category' => 'water',
            'summary' => 'Water service maintenance from 9 AM to 3 PM.',
            'content' => 'Full advisory details.',
            'status' => Advisory::STATUS_PUBLISHED,
        ], $this->admin->id);

        Mail::assertQueued(CommunityAdvisoryMail::class, function (CommunityAdvisoryMail $mail) {
            return $mail->hasBcc('liza.bautista@gmail.com')
                && ! $mail->hasBcc('marco.cruz@gmail.com')
                && $mail->advisory->title === 'Scheduled Water Interruption';
        });
    });

    it('queues community advisory emails to active residents when created via AdvisoryManager UI', function () {
        Mail::fake();

        Livewire::actingAs($this->admin)
            ->test(AdvisoryManager::class)
            ->call('createAdvisory')
            ->set('form.fields.title', 'Annual General Assembly Notice')
            ->set('form.fields.category', 'general')
            ->set('form.fields.summary', 'All homeowners are invited to the assembly.')
            ->set('form.fields.content', 'Please join us at the Main Clubhouse at 9:00 AM.')
            ->set('form.fields.status', Advisory::STATUS_PUBLISHED)
            ->call('saveAdvisory')
            ->assertHasNoErrors();

        Mail::assertQueued(CommunityAdvisoryMail::class, function (CommunityAdvisoryMail $mail) {
            return $mail->hasBcc('liza.bautista@gmail.com')
                && $mail->advisory->title === 'Annual General Assembly Notice';
        });
    });

    it('queues an account verified email when a resident verification is approved and not when rejected', function () {
        Mail::fake();

        $verification = AccountVerification::create([
            'user_id' => $this->inactiveResident->id,
            'status' => AccountVerification::STATUS_PENDING,
            'document_type' => 'barangay_cert',
            'submitted_at' => now(),
        ]);

        $this->actingAs($this->admin);
        app(AccountVerificationService::class)->rejectVerification($verification, 'Blurry photo');

        Mail::assertNothingQueued();

        app(AccountVerificationService::class)->approveVerification($verification->fresh(), 'Verified in person');

        Mail::assertQueued(AccountVerifiedMail::class, function (AccountVerifiedMail $mail) {
            return $mail->hasTo('marco.cruz@gmail.com')
                && $mail->resident->id === $this->inactiveResident->id;
        });
    });

    it('sends a password reset email and resets the resident password with a valid token', function () {
        Notification::fake();

        get(route('password.request'))
            ->assertOk()
            ->assertSee('Reset your password');

        post(route('password.email'), [
            'email' => $this->resident->email,
        ])->assertSessionHas('success');

        Notification::assertSentTo($this->resident, ResetPasswordNotification::class);

        $token = Password::broker()->createToken($this->resident);

        get(route('password.reset', ['token' => $token, 'email' => $this->resident->email]))
            ->assertOk()
            ->assertSee('Choose a new password');

        post(route('password.update'), [
            'token' => $token,
            'email' => $this->resident->email,
            'password' => 'ResetPass123!',
            'password_confirmation' => 'ResetPass123!',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('success');

        expect(Hash::check('ResetPass123!', $this->resident->fresh()->password))->toBeTrue();
    });

    it('renders all branded resident email templates cleanly without errors', function () {
        $advisory = Advisory::create([
            'reference_code' => 'ADV-2026-999',
            'title' => 'Scheduled Road Clearing',
            'slug' => 'scheduled-road-clearing',
            'category' => 'general',
            'summary' => 'Please keep main roads clear during scheduled maintenance.',
            'content' => 'Full notice details.',
            'affected_areas' => 'Cluster I, Bagong Nayon 1',
            'schedule_details' => 'Saturday, 8:00 AM – 12:00 NN',
            'status' => Advisory::STATUS_PUBLISHED,
            'is_urgent' => true,
            'issuing_office' => 'BN1 HOA Administration',
            'created_by' => $this->admin->id,
        ]);

        $advisoryHtml = (new CommunityAdvisoryMail($advisory, 'Liza Bautista'))->render();
        expect($advisoryHtml)
            ->toContain('Urgent Community Advisory')
            ->toContain('Subject')
            ->toContain('Scheduled Road Clearing')
            ->toContain('Content')
            ->toContain('Full notice details.')
            ->toContain('BN1HOA Office, Cluster I, Bagong Nayon 1, Antipolo, 1870 Rizal');

        expect(strpos($advisoryHtml, 'Urgent Notice'))->toBeLessThan(strpos($advisoryHtml, 'Mabuhay,'));

        $verifiedHtml = (new AccountVerifiedMail($this->resident))->render();
        expect($verifiedHtml)
            ->toContain('Residency Verification Approved')
            ->toContain('Liza Bautista')
            ->toContain('Sign In to Resident Portal');

        $receipt = OfficialReceipt::create([
            'or_number' => 'OR-2026-0099',
            'user_id' => $this->resident->id,
            'payor_name' => $this->resident->name,
            'category' => OfficialReceipt::CATEGORY_MONTHLY_DUES,
            'amount' => 350.00,
            'payment_method' => OfficialReceipt::METHOD_CASH,
            'payment_date' => now()->toDateString(),
            'issued_by' => $this->admin->id,
        ]);

        $receiptHtml = (new FacilityBookingReceiptMail(receipt: $receipt))->render();
        expect($receiptHtml)
            ->toContain('Official Payment Receipt')
            ->toContain('OR-2026-0099')
            ->toContain('Open Resident Portal');

        $resetMail = (new ResetPassword('test-reset-token-123'))->toMail($this->resident);
        $resetHtml = view($resetMail->view, $resetMail->viewData)->render();
        expect($resetMail->subject)->toBe('Reset Password — Barangay Bagong Nayon 1 HOA')
            ->and($resetHtml)
            ->toContain('Password Reset Request')
            ->toContain('Liza Bautista')
            ->toContain('test-reset-token-123')
            ->toContain('BN1HOA Office, Cluster I, Bagong Nayon 1, Antipolo, 1870 Rizal');
    });
});
