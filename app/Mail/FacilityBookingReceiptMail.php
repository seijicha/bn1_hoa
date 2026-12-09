<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\FacilityReservation;
use App\Models\OfficialReceipt;
use App\Services\OfficialReceiptService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FacilityBookingReceiptMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public const EVENT_BOOKING = 'booking';

    public const EVENT_ADMIN_NEW_BOOKING = 'admin_new_booking';

    public const EVENT_APPROVED = 'approved';

    public const EVENT_CANCELLED = 'cancelled';

    public const EVENT_REJECTED = 'rejected';

    public const EVENT_OFFICIAL_RECEIPT = 'official_receipt';

    public function __construct(
        public ?FacilityReservation $reservation = null,
        public ?OfficialReceipt $receipt = null,
        public string $event = self::EVENT_BOOKING,
    ) {
        if ($this->receipt && $this->event === self::EVENT_BOOKING) {
            $this->event = self::EVENT_OFFICIAL_RECEIPT;
        }

        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        if ($this->receipt) {
            return new Envelope(
                subject: "Official Receipt {$this->receipt->or_number} — Barangay Bagong Nayon 1 HOA",
            );
        }

        $ref = $this->reservation?->reference_code ?? 'Facility Booking';
        $facilityName = $this->reservation?->facility?->name ?? 'Community Facility';

        if ($this->event === self::EVENT_ADMIN_NEW_BOOKING) {
            $replyTo = [];
            $residentEmail = $this->reservation?->resident?->email;
            if (is_string($residentEmail) && filter_var($residentEmail, FILTER_VALIDATE_EMAIL)) {
                $replyTo[] = new Address($residentEmail, $this->reservation?->booked_by_name ?? 'Resident');
            }

            return new Envelope(
                subject: "[New Facility Booking {$ref}] {$facilityName} — {$this->reservation?->booked_by_name}",
                replyTo: $replyTo,
            );
        }

        if ($this->event === self::EVENT_APPROVED) {
            return new Envelope(
                subject: "Facility Reservation Approved ({$ref}) — Barangay Bagong Nayon 1 HOA",
            );
        }

        if ($this->event === self::EVENT_CANCELLED) {
            return new Envelope(
                subject: "Facility Reservation Cancelled ({$ref}) — Barangay Bagong Nayon 1 HOA",
            );
        }

        if ($this->event === self::EVENT_REJECTED) {
            return new Envelope(
                subject: "Facility Reservation Declined ({$ref}) — Barangay Bagong Nayon 1 HOA",
            );
        }

        return new Envelope(
            subject: "Facility Reservation Receipt ({$ref}) — Barangay Bagong Nayon 1 HOA",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.facility-booking-receipt',
            with: [
                'reservation' => $this->reservation?->loadMissing(['facility', 'resident']),
                'receipt' => $this->receipt?->loadMissing(['facilityReservation.facility', 'issuedBy']),
                'event' => $this->event,
                'amountInWords' => $this->receipt
                    ? OfficialReceiptService::amountInWords((float) $this->receipt->amount)
                    : null,
            ],
        );
    }
}
