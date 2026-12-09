<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ResidentPortalController extends Controller
{
    /**
     * Display the authenticated resident portal dashboard.
     */
    public function dashboard(): View
    {
        return view('portal.dashboard.index');
    }

    /**
     * Display the resident's official receipts archive.
     */
    public function receipts(): View
    {
        return view('portal.receipts.index');
    }

    /**
     * Display the resident's facility reservations & booking module.
     */
    public function reservations(): View
    {
        return view('portal.reservations.index');
    }

    /**
     * Display the resident's inquiries and HOA replies.
     */
    public function inquiries(): View
    {
        return view('portal.inquiries.index');
    }

    /**
     * Display the resident's profile and residency verification status.
     */
    public function profile(): View
    {
        return view('portal.profile.index');
    }
}
