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
        return view('public.home.index');
    }

    /**
     * Display the HOA About Us page.
     */
    public function about(): View
    {
        return view('public.about.index');
    }

    /**
     * Display the public community advisories page.
     */
    public function advisories(): View
    {
        return view('public.advisories.index');
    }

    /**
     * Display the amenities showcase, fee schedule, and rental rules page.
     */
    public function amenities(): View
    {
        return view('public.amenities.index');
    }

    /**
     * Display the guest and visitor gate pass request and information page.
     */
    public function guestGatePass(): View
    {
        return view('public.gate-pass.index');
    }

    /**
     * Display the contact information, emergency hotlines, and FAQs page.
     */
    public function contact(): View
    {
        return view('public.contact.index');
    }
}
