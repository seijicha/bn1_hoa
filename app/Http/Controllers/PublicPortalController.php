<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PublicPortalController extends Controller
{
    /**
     * Display the public landing page.
     */
    public function landing(): View
    {
        return view('public.landing');
    }

    /**
     * Display the HOA About Us page.
     */
    public function about(): View
    {
        return view('public.about');
    }

    /**
     * Display the public community advisories page.
     */
    public function advisories(): View
    {
        return view('public.advisories');
    }

    /**
     * Display the amenities showcase, fee schedule, and rental rules page.
     */
    public function amenities(): View
    {
        return view('public.amenities');
    }

    /**
     * Display the guest and visitor gate pass request and information page.
     */
    public function guestGatePass(): View
    {
        return view('public.guest-gate-pass');
    }

    /**
     * Display the contact information, emergency hotlines, and FAQs page.
     */
    public function contact(): View
    {
        return view('public.contact');
    }

    /**
     * Display the resident login portal page.
     */
    public function login(): View
    {
        return view('public.login');
    }
}
