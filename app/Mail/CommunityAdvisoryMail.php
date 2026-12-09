<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Advisory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CommunityAdvisoryMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Advisory $advisory,
        public string $recipientName = 'Resident',
    ) {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        $prefix = $this->advisory->is_urgent ? '[URGENT] ' : '';

        return new Envelope(
            subject: "{$prefix}Community Advisory: {$this->advisory->title}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.community-advisory',
            with: [
                'advisory' => $this->advisory,
                'recipientName' => $this->recipientName,
            ],
        );
    }
}
