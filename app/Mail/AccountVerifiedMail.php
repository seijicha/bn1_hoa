<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\AccountVerification;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccountVerifiedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $resident,
        public ?AccountVerification $verification = null,
    ) {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Barangay Bagong Nayon 1 HOA Account Has Been Verified',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.account-verified',
            with: [
                'resident' => $this->resident,
                'verification' => $this->verification,
                'loginUrl' => route('login'),
            ],
        );
    }
}
