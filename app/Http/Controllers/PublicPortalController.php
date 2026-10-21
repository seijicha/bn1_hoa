<?php

namespace App\Http\Controllers;

use App\Services\AdvisoryService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PublicPortalController extends Controller
{
    /**
     * Display the public landing page.
     */
    public function landing(AdvisoryService $advisoryService): View
    {
        $featuredAdvisories = $advisoryService->getFeaturedAdvisories(4);

        return view('public.home.index', compact('featuredAdvisories'));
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
    public function advisories(Request $request, AdvisoryService $advisoryService): View
    {
        $advisories = $advisoryService->getPublicAdvisories($request->query());

        return view('public.advisories.index', compact('advisories'));
    }

    /**
     * Display the amenities showcase, fee schedule, and rental rules page.
     */
    public function amenities(): View
    {
        return view('public.amenities.index');
    }

    /**
     * Display the contact information, emergency hotlines, and FAQs page.
     */
    public function contact(): View
    {
        return view('public.contact.index');
    }
}
