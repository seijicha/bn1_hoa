<?php

declare(strict_types=1);

namespace App\Mail\Transports;

use Illuminate\Support\Facades\Http;
use Stringable;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

class BrevoTransport extends AbstractTransport implements Stringable
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $endpoint = 'https://api.brevo.com/v3/smtp/email',
    ) {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        if (trim($this->apiKey) === '') {
            throw new TransportException('Brevo API key is not configured (BREVO_API_KEY).');
        }

        $email = MessageConverter::toEmail($message->getOriginalMessage());
        $from = $email->getFrom()[0] ?? null;

        if (! $from instanceof Address) {
            throw new TransportException('Brevo transport requires a valid "From" address.');
        }

        $payload = [
            'sender' => $this->formatAddress($from),
            'to' => array_map($this->formatAddress(...), $email->getTo()),
            'subject' => $email->getSubject() ?? '',
        ];

        if ($email->getCc() !== []) {
            $payload['cc'] = array_map($this->formatAddress(...), $email->getCc());
        }

        if ($email->getBcc() !== []) {
            $payload['bcc'] = array_map($this->formatAddress(...), $email->getBcc());
        }

        if ($replyTo = $email->getReplyTo()[0] ?? null) {
            $payload['replyTo'] = $this->formatAddress($replyTo);
        }

        $htmlBody = $email->getHtmlBody();
        if (is_string($htmlBody) && $htmlBody !== '') {
            $payload['htmlContent'] = $htmlBody;
        }

        $textBody = $email->getTextBody();
        if (is_string($textBody) && $textBody !== '') {
            $payload['textContent'] = $textBody;
        }

        $attachments = [];
        foreach ($email->getAttachments() as $attachment) {
            $filename = $attachment->getFilename();
            if ($filename !== null && $filename !== '') {
                $attachments[] = [
                    'name' => $filename,
                    'content' => base64_encode($attachment->getBody()),
                ];
            }
        }

        if ($attachments !== []) {
            $payload['attachment'] = $attachments;
        }

        $response = Http::withHeaders([
            'api-key' => $this->apiKey,
            'accept' => 'application/json',
        ])->timeout(15)->post($this->endpoint, $payload);

        if ($response->failed()) {
            throw new TransportException(
                sprintf('Brevo API request failed with status %d: %s', $response->status(), $response->body()),
                $response->status(),
            );
        }
    }

    /**
     * @return array{email: string, name?: string}
     */
    private function formatAddress(Address $address): array
    {
        $formatted = ['email' => $address->getAddress()];

        if ($address->getName() !== '') {
            $formatted['name'] = $address->getName();
        }

        return $formatted;
    }

    public function __toString(): string
    {
        return 'brevo';
    }
}

