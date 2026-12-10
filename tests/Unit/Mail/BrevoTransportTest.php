<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

uses(TestCase::class);

it('sends email via the Brevo HTTPS API', function () {
    config()->set('mail.mailers.brevo.api_key', 'xkeysib-test-token');
    config()->set('mail.from', [
        'address' => 'bagongnayon1hoa@gmail.com',
        'name' => 'BN1HOA',
    ]);

    Http::fake([
        'https://api.brevo.com/v3/smtp/email' => Http::response(['messageId' => '<msg-123@brevo>'], 201),
    ]);

    Mail::mailer('brevo')->html('<p>Your HOA account has been approved.</p>', function ($message): void {
        $message->to('resident@example.com', 'Juan Dela Cruz')
            ->subject('Account Approved');
    });

    Http::assertSent(function (Request $request): bool {
        return $request->url() === 'https://api.brevo.com/v3/smtp/email'
            && $request->hasHeader('api-key', 'xkeysib-test-token')
            && $request['sender'] === ['email' => 'bagongnayon1hoa@gmail.com', 'name' => 'BN1HOA']
            && $request['to'] === [['email' => 'resident@example.com', 'name' => 'Juan Dela Cruz']]
            && $request['subject'] === 'Account Approved'
            && $request['htmlContent'] === '<p>Your HOA account has been approved.</p>';
    });
});

it('throws a TransportException when Brevo rejects the request', function () {
    config()->set('mail.mailers.brevo.api_key', 'xkeysib-bad-token');

    Http::fake([
        'https://api.brevo.com/v3/smtp/email' => Http::response(['message' => 'Invalid API key'], 401),
    ]);

    expect(function (): void {
        Mail::mailer('brevo')->raw('Hello', function ($message): void {
            $message->to('resident@example.com')->subject('Test');
        });
    })->toThrow(TransportException::class, 'Brevo API request failed with status 401');
});

it('throws a TransportException when BREVO_API_KEY is missing', function () {
    config()->set('mail.mailers.brevo.api_key', '');

    expect(function (): void {
        Mail::mailer('brevo')->raw('Hello', function ($message): void {
            $message->to('resident@example.com')->subject('Test');
        });
    })->toThrow(TransportException::class, 'BREVO_API_KEY');
});
