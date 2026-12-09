<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\CommunityInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CommunityInquiryMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public CommunityInquiry $inquiry,
        public bool $isConfirmation = false,
    ) {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        if ($this->isConfirmation) {
            return new Envelope(
                subject: "Inquiry Received ({$this->inquiry->reference_code}) — Barangay Bagong Nayon 1 HOA",
            );
        }

        return new Envelope(
            subject: "[HOA Inquiry {$this->inquiry->reference_code}] {$this->inquiry->topic} — {$this->inquiry->name}",
            replyTo: [
                new Address($this->inquiry->email, $this->inquiry->name),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.community-inquiry',
            with: [
                'inquiry' => $this->inquiry,
                'isConfirmation' => $this->isConfirmation,
            ],
        );
    }
}
