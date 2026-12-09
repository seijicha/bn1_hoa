<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\CommunityInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CommunityInquiryReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public CommunityInquiry $inquiry,
        public string $replyMessage,
        public string $responderName = 'BN1 HOA Administration',
    ) {}

    public function envelope(): Envelope
    {
        $fromAddress = config('mail.from.address');
        $fromName = (string) config('mail.from.name', 'BN1 HOA Administration');
        $replyTo = (is_string($fromAddress) && filter_var($fromAddress, FILTER_VALIDATE_EMAIL))
            ? [new Address($fromAddress, $fromName)]
            : [];

        return new Envelope(
            subject: "Re: [{$this->inquiry->reference_code}] {$this->inquiry->topic} — Barangay Bagong Nayon 1 HOA",
            replyTo: $replyTo,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.community-inquiry-reply',
            with: [
                'inquiry' => $this->inquiry,
                'replyMessage' => $this->replyMessage,
                'responderName' => $this->responderName,
            ],
        );
    }
}
