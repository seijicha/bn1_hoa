<?php

use function Pest\Laravel\get;

describe('PublicPortalController', function () {
    it('renders the public landing page with core sections', function () {
        $response = get(route('public.landing'));

        $response->assertOk()
            ->assertViewIs('public.landing')
            ->assertSee('Bagong Nayon 1')
            ->assertSee('Homeowners Association')
            ->assertSee('Mabuhay, kapitbahay!')
            ->assertSee('A homeowners association run by volunteers', false)
            ->assertSee('Our Services')
            ->assertSee("What's happening in the community", false);
    });

    it('renders the about us page with history, mission, and officers', function () {
        $response = get(route('public.about'));

        $response->assertOk()
            ->assertViewIs('public.about')
            ->assertSee('Four decades of building a community in Bagong Nayon 1')
            ->assertSee('How our community began')
            ->assertSee('Our Mission')
            ->assertSee('Our Vision')
            ->assertSee('Board of Directors, Term 2025 &ndash; 2027', false);
    });

    it('renders the community advisories page with filterable announcements', function () {
        $response = get(route('public.advisories'));

        $response->assertOk()
            ->assertViewIs('public.advisories')
            ->assertSee('Official community', false)
            ->assertSee('announcements and notices', false)
            ->assertSee('Search advisories by keyword')
            ->assertSee('Pinned')
            ->assertSee('Urgent')
            ->assertSee('Annual General Homeowners Meeting', false)
            ->assertSee('Scheduled Water Service Interruption', false);
    });

    it('renders the amenities and rentals page with facilities and availability checker', function () {
        $response = get(route('public.amenities'));

        $response->assertOk()
            ->assertViewIs('public.amenities')
            ->assertSee('Community facilities open to', false)
            ->assertSee('residents and their guests', false)
            ->assertSee('Our facilities', false)
            ->assertSee('Main Clubhouse', false)
            ->assertSee('Function Hall', false)
            ->assertSee('Basketball Court', false)
            ->assertSee('Covered Court', false)
            ->assertSee('Check a facility and start a rental request', false)
            ->assertSee('Reservation requirements', false)
            ->assertSee('Rental guidelines', false);
    });

    it('renders the guest gate pass page with process steps, rules, and sample preview', function () {
        $response = get(route('public.guest-gate-pass'));

        $response->assertOk()
            ->assertViewIs('public.guest-gate-pass')
            ->assertSee('A digital pass for every visitor', false)
            ->assertSee('Purpose of the gate pass system', false)
            ->assertSee('SAMPLE DIGITAL PASS', false)
            ->assertSee('Five steps from request to entry', false)
            ->assertSee('Visitor requirements', false)
            ->assertSee('Gate pass rules', false)
            ->assertSee('Visitor guidelines', false)
            ->assertSee('Request a Guest Gate Pass', false);
    });

    it('renders the contact us page with office info, inquiry form, and FAQs', function () {
        $response = get(route('public.contact'));

        $response->assertOk()
            ->assertViewIs('public.contact')
            ->assertSee('CONTACT US')
            ->assertSee('Reach the HOA office, the', false)
            ->assertSee('Office address')
            ->assertSee('Contact numbers')
            ->assertSee('admin@bagongnayon1hoa.org')
            ->assertSee('Office hours')
            ->assertSee('SEND AN INQUIRY')
            ->assertSee('Message the HOA office')
            ->assertSee('Send inquiry')
            ->assertSee('FAQ')
            ->assertSee('Frequently asked questions')
            ->assertSee('Who may become a member of the association?')
            ->assertSee('How much are the monthly association dues and where do I pay?');
    });

    it('renders the resident login portal page with split card layout', function () {
        $response = get(route('login'));

        $response->assertOk()
            ->assertViewIs('public.login')
            ->assertSee('Welcome back!')
            ->assertSee('You can sign in to access with your existing account.', false)
            ->assertSee('Sign In')
            ->assertSee('Username or email')
            ->assertSee('Remember me')
            ->assertSee('Forgot password?')
            ->assertSee('Create an Account');
    });
});
