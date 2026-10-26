<?php

use Database\Seeders\AdvisorySeeder;

use function Pest\Laravel\get;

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
            ->assertSee('Our Services')
            ->assertSee("What's happening in the community", false);
    });

    it('renders the about us page with history, mission, and officers', function () {
        $response = get(route('public.about'));

        $response->assertOk()
            ->assertViewIs('public.about.index')
            ->assertSee('Four decades of building a community in Bagong Nayon 1')
            ->assertSee('How our community began')
            ->assertSee('Our Mission')
            ->assertSee('Our Vision')
            ->assertSee('Board of Directors, Term 2025 &ndash; 2027', false);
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

    it('renders the amenities and rentals page with facilities and an honest rental preview', function () {
        $response = get(route('public.amenities'));

        $response->assertOk()
            ->assertViewIs('public.amenities.index')
            ->assertSee('Community facilities open to', false)
            ->assertSee('residents and their guests', false)
            ->assertSee('Our facilities', false)
            ->assertSee('Main Clubhouse', false)
            ->assertSee('Function Hall', false)
            ->assertSee('Basketball Court', false)
            ->assertSee('Covered Court', false)
            ->assertSee('Plan a facility rental', false)
            ->assertSee('Reservation requirements', false)
            ->assertSee('Rental guidelines', false)
            ->assertSee('Live availability and online booking are not connected.')
            ->assertDontSee('Weekends fully booked');
    });

    it('renders the contact us page with office info, inquiry form, and FAQs', function () {
        $response = get(route('public.contact'));

        $response->assertOk()
            ->assertViewIs('public.contact.index')
            ->assertSee('CONTACT US')
            ->assertSee('Reach the HOA office, the', false)
            ->assertSee('Office address')
            ->assertSee('Contact numbers')
            ->assertSee('admin@bagongnayon1hoa.org')
            ->assertSee('Office hours')
            ->assertSee('SEND AN INQUIRY')
            ->assertSee('Message the HOA office')
            ->assertSee('Send inquiry')
            ->assertSee('Online inquiries are not available yet')
            ->assertDontSee('inquiryConfirmationModal')
            ->assertSee('FAQ')
            ->assertSee('Frequently asked questions')
            ->assertSee('Who may become a member of the association?')
            ->assertSee('How much are the monthly association dues and where do I pay?');
    });
});

it('shows an honest empty state on the homepage when no notices are published', function () {
    get(route('public.landing'))
        ->assertOk()
        ->assertSee('No advisories published yet')
        ->assertDontSee('Scheduled Water Service Interruption')
        ->assertDontSee('Enhanced Community Night Patrols');
});
