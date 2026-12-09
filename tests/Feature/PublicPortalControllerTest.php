<?php

use App\Mail\CommunityInquiryMail;
use App\Models\CommunityInquiry;
use Database\Seeders\AdvisorySeeder;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Mail;

use function Pest\Laravel\get;
use function Pest\Laravel\post;

describe('PublicPortalController', function () {
    beforeEach(function () {
        $this->seed(AdvisorySeeder::class);
    });
    it('renders the public landing page with core sections', function () {
        $response = get(route('public.landing'));

        $response->assertOk()
            ->assertViewIs('public.home.index')
            ->assertSee('Bagong Nayon 1')
            ->assertSee('Homeowners Association')
            ->assertSee('Mabuhay, kapitbahay!')
            ->assertSee('A homeowners association run by volunteers', false)
            ->assertSee('data-scroll-reveal', false)
            ->assertSee('data-reveal-left', false)
            ->assertSee('data-reveal-right', false)
            ->assertSee('Our Services')
            ->assertSee('happening in the community', false)
            ->assertSee('Explore Bagong Nayon 1')
            ->assertSee('COMMUNITY MAP')
            ->assertSee('data-community-map', false)
            ->assertSee('HOA Administration Office')
            ->assertSee('BN1HOA OFFICE')
            ->assertSee('Multipurpose Hall')
            ->assertDontSee('Outdoor Basketball Court', false)
            ->assertSee('Cluster I, Bagong Nayon 1, Antipolo, 1870 Rizal');
    });

    it('renders the about us page with scrollytelling chronicle, mission, vision, and officers', function () {
        $response = get(route('public.about'));

        $response->assertOk()
            ->assertViewIs('public.about.index')
            ->assertSee('Four decades of building a community in Bagong Nayon 1')
            ->assertSee('How our community began')
            ->assertSee('data-about-scrollytelling', false)
            ->assertSee('data-chronicle-stage', false)
            ->assertSee('data-chronicle-track', false)
            ->assertSee('data-chronicle-step="0"', false)
            ->assertSee('data-chronicle-step="5"', false)
            ->assertSee('1970s')
            ->assertSee('COGEO Village')
            ->assertSee('Batas Pambansa Blg. 789')
            ->assertSee('1989–2013')
            ->assertSee('Arya Bagong Nayon!')
            ->assertSee('Our Mission')
            ->assertSee('Our Vision')
            ->assertSee('data-charter-stanza="vision"', false)
            ->assertSee('data-charter-stanza="mission"', false)
            ->assertSee('Board of Directors, Term 2025 &ndash; 2027', false)
            ->assertSee('Executive Committee')
            ->assertSee('Board of Directors')
            ->assertSee('Cluster Coordinators A&ndash;O', false)
            ->assertSee('data-leadership-tier="clusters"', false);
    });

    it('renders the community advisories page with filterable announcements', function () {
        $response = get(route('public.advisories'));

        $response->assertOk()
            ->assertViewIs('public.advisories.index')
            ->assertSee('Official community', false)
            ->assertSee('announcements and notices', false)
            ->assertSee('Search advisories by keyword')
            ->assertSee('Pinned')
            ->assertSee('Urgent')
            ->assertSee('Annual General Homeowners Meeting', false)
            ->assertSee('Scheduled Water Service Interruption', false);
    });

    it('renders the amenities and rentals page with live facilities and real-time availability checker', function () {
        $response = get(route('public.amenities'));

        $response->assertOk()
            ->assertViewIs('public.amenities.index')
            ->assertSee('Community facilities open to', false)
            ->assertSee('residents and their guests', false)
            ->assertSee('Our facilities', false)
            ->assertSee('Plan &amp; book a facility rental', false)
            ->assertSee('Reservation requirements', false)
            ->assertSee('Rental guidelines', false)
            ->assertDontSee('Live availability and online booking are not connected.');
    });

    it('renders the contact us page with office info, inquiry form, and FAQs', function () {
        $response = get(route('public.contact'));

        $response->assertOk()
            ->assertViewIs('public.contact.index')
            ->assertSee('CONTACT US')
            ->assertSee('Reach the HOA office or a', false)
            ->assertSee('Office address')
            ->assertSee('Contact numbers')
            ->assertSee('bagongnayon1hoa@gmail.com')
            ->assertSee('Office hours')
            ->assertSee('SEND AN INQUIRY')
            ->assertSee('Message the HOA office')
            ->assertSee('Send inquiry')
            ->assertSee(route('public.contact.inquiry'), false)
            ->assertDontSee('Online inquiries are not available yet')
            ->assertDontSee('inquiryConfirmationModal')
            ->assertSee('FAQ')
            ->assertSee('Frequently asked questions')
            ->assertSee('Who may become a member of the association?')
            ->assertSee('How much are the monthly association dues and where do I pay?');
    });

    it('accepts online inquiries, persists them, and emails both the HOA office and sender', function () {
        Mail::fake();

        $response = post(route('public.contact.inquiry'), [
            'name' => 'Maria Santos',
            'email' => 'maria.santos@gmail.com',
            'phone' => '09171234567',
            'topic' => 'Facility rental',
            'message' => 'Good day! I would like to inquire about Multipurpose Hall availability next Saturday.',
        ]);

        $inquiry = CommunityInquiry::first();
        expect($inquiry)->not->toBeNull()
            ->and($inquiry->reference_code)->toStartWith('INQ-')
            ->and($inquiry->name)->toBe('Maria Santos')
            ->and($inquiry->email)->toBe('maria.santos@gmail.com')
            ->and($inquiry->topic)->toBe('Facility rental')
            ->and($inquiry->status)->toBe(CommunityInquiry::STATUS_OPEN);

        $response->assertRedirect(route('public.contact').'#contact-inquiry')
            ->assertSessionHas('success');

        Mail::assertQueued(CommunityInquiryMail::class, function (CommunityInquiryMail $mail) use ($inquiry) {
            return ! $mail->isConfirmation
                && $mail->inquiry->id === $inquiry->id
                && $mail->hasReplyTo('maria.santos@gmail.com');
        });

        Mail::assertQueued(CommunityInquiryMail::class, function (CommunityInquiryMail $mail) use ($inquiry) {
            return $mail->isConfirmation
                && $mail->inquiry->id === $inquiry->id
                && $mail->hasTo('maria.santos@gmail.com');
        });

        $rendered = (new CommunityInquiryMail($inquiry, isConfirmation: true))->render();
        expect($rendered)
            ->toContain($inquiry->reference_code)
            ->toContain('Maria Santos')
            ->toContain('Facility rental');
    });

    it('validates online inquiry submissions before saving', function () {
        Mail::fake();

        post(route('public.contact.inquiry'), [
            'name' => '',
            'email' => 'not-an-email',
            'topic' => 'Invalid Topic',
            'message' => 'Short',
        ])->assertSessionHasErrors(['name', 'email', 'topic', 'message']);

        expect(CommunityInquiry::count())->toBe(0);
        Mail::assertNothingQueued();
    });

    it('redirects back gracefully with input preserved when a form submission hits 419 page expired', function () {
        $request = Request::create(route('public.contact.inquiry'), 'POST', [
            '_token' => 'stale-token',
            'name' => 'Maria Santos',
            'email' => 'maria.santos@gmail.com',
            'password' => 'should-not-flash',
        ], server: ['HTTP_REFERER' => route('public.contact')]);
        $session = app('session.store');
        $session->setPreviousUrl(route('public.contact'));
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);

        $response = app(ExceptionHandler::class)->render(
            $request,
            new TokenMismatchException('CSRF token mismatch.')
        );

        expect($response->getStatusCode())->toBe(302)
            ->and($response->headers->get('Location'))->toBe(route('public.contact'))
            ->and(session('error'))->toContain('session expired')
            ->and(session()->getOldInput('name'))->toBe('Maria Santos')
            ->and(session()->getOldInput('password'))->toBeNull();
    });
});

it('shows an honest empty state on the homepage when no notices are published', function () {
    get(route('public.landing'))
        ->assertOk()
        ->assertSee('No advisories published yet')
        ->assertDontSee('Scheduled Water Service Interruption')
        ->assertDontSee('Enhanced Community Night Patrols');
});
