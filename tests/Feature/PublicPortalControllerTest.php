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
            ->assertSee("What's happening in the community", false)
            ->assertSee('Amenities you can reserve');
    });

    it('renders the about us page with history, mission, and officers', function () {
        $response = get(route('public.about'));

        $response->assertOk()
            ->assertViewIs('public.about')
            ->assertSee('Four decades of building a community in Bagong Nayon 1')
            ->assertSee('How our community began')
            ->assertSee('Our Mission')
            ->assertSee('Our Vision')
            ->assertSee('Board of Directors, Term 2025 &ndash; 2027', false)
            ->assertSee('What the association does for residents');
    });

    it('renders the community advisories page with filterable announcements', function () {
        $response = get(route('public.advisories'));

        $response->assertOk()
            ->assertViewIs('public.advisories')
            ->assertSee('Community Advisories &amp; Announcements', false)
            ->assertSee('Search notices by keyword')
            ->assertSee('Annual General Homeowners Meeting', false)
            ->assertSee('Water Reservoir Tank Cleaning', false);
    });

    it('renders the amenities and rentals page with facilities and availability checker', function () {
        $response = get(route('public.amenities'));

        $response->assertOk()
            ->assertViewIs('public.amenities')
            ->assertSee('Amenities Showcase &amp; Rental Guidelines', false)
            ->assertSee('Main Clubhouse Banquet Hall', false)
            ->assertSee('Covered Basketball &amp; Sports Court', false)
            ->assertSee('Official Facility Rental Fee Schedule', false)
            ->assertSee('Check Facility Availability &amp; Reserve', false);
    });

    it('renders the guest gate pass page with process steps, rules, and sample preview', function () {
        $response = get(route('public.guest-gate-pass'));

        $response->assertOk()
            ->assertViewIs('public.guest-gate-pass')
            ->assertSee('Digital Guest &amp; Visitor Gate Pass', false)
            ->assertSee('How the 5-Step Gate Pass Procedure Works', false)
            ->assertSee('Official Digital Gate Pass Sample', false)
            ->assertSee('Pre-Register Visitor Clearance', false);
    });

    it('renders the contact us page with office info, emergency hotlines, and FAQs', function () {
        $response = get(route('public.contact'));

        $response->assertOk()
            ->assertViewIs('public.contact')
            ->assertSee('Contact Barangay Bagong Nayon 1 HOA', false)
            ->assertSee('HOA Administration Office')
            ->assertSee('24/7 Security &amp; Emergency Hotlines', false)
            ->assertSee('Community FAQs')
            ->assertSee('Public Contact &amp; Inquiry Desk', false);
    });

    it('renders the resident login portal page', function () {
        $response = get(route('login'));

        $response->assertOk()
            ->assertViewIs('public.login')
            ->assertSee('Resident Portal Login')
            ->assertSee('Resident ID or Registered Email', false)
            ->assertSee('Forgot Password?')
            ->assertSee('New Homeowner or Tenant?', false);
    });
});
