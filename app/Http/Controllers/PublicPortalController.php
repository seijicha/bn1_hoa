<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommunityInquiryRequest;
use App\Mail\CommunityInquiryMail;
use App\Models\CommunityInquiry;
use App\Services\AdvisoryService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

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
     * Display the contact information, emergency hotlines, and FAQs page.
     */
    public function contact(): View
    {
        return view('public.contact.index');
    }

    /**
     * Store a submitted public inquiry and notify the HOA office and sender.
     */
    public function submitInquiry(StoreCommunityInquiryRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $inquiry = DB::transaction(function () use ($validated, $request): CommunityInquiry {
            return CommunityInquiry::create([
                'reference_code' => CommunityInquiry::generateReferenceCode(),
                'user_id' => $request->user()?->id,
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'phone' => isset($validated['phone']) && trim((string) $validated['phone']) !== ''
                    ? trim((string) $validated['phone'])
                    : null,
                'topic' => $validated['topic'],
                'message' => trim($validated['message']),
                'status' => CommunityInquiry::STATUS_OPEN,
                'ip_address' => $request->ip(),
            ]);
        });

        $officeEmail = config('mail.from.address');
        if (is_string($officeEmail) && filter_var($officeEmail, FILTER_VALIDATE_EMAIL)) {
            Mail::to($officeEmail)->queue(new CommunityInquiryMail($inquiry, isConfirmation: false));
        }

        Mail::to($inquiry->email)->queue(new CommunityInquiryMail($inquiry, isConfirmation: true));

        return redirect()
            ->to(route('public.contact').'#contact-inquiry')
            ->with('success', "Thank you! Your inquiry ({$inquiry->reference_code}) has been sent to the HOA office. We will respond within two working days.");
    }
}
