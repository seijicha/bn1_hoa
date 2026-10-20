<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Verification\ApproveVerificationRequest;
use App\Http\Requests\Api\Verification\RejectVerificationRequest;
use App\Http\Resources\Api\Verification\AccountVerificationResource;
use App\Models\AccountVerification;
use App\Services\AccountVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountVerificationController extends Controller
{
    public function __construct(
        protected AccountVerificationService $verificationService
    ) {}

    /**
     * Display a listing of account verifications with search, filters, and summary metrics.
     */
    public function index(Request $request): View|JsonResponse
    {
        $data = $this->verificationService->getManagementData($request->query());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'verifications' => AccountVerificationResource::collection($data['verifications'])->response()->getData(true),
                'metrics' => $data['metrics'],
                'streets' => $data['streets'],
            ]);
        }

        return view('features.verifications.index', $data);
    }

    /**
     * Display the specified account verification ticket details.
     */
    public function show(Request $request, AccountVerification $verification): JsonResponse
    {
        $verification->loadMissing(['user', 'reviewer']);

        return response()->json([
            'success' => true,
            'verification' => new AccountVerificationResource($verification),
        ]);
    }

    /**
     * Approve the specified account verification and activate the resident profile.
     */
    public function approve(ApproveVerificationRequest $request, AccountVerification $verification): RedirectResponse|JsonResponse
    {
        $updated = $this->verificationService->approveVerification(
            $verification,
            $request->input('admin_notes')
        );

        $applicantName = $updated->user?->name ?? 'Resident';
        $message = "Account verification for '{$applicantName}' has been approved and activated.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'verification' => new AccountVerificationResource($updated),
            ]);
        }

        return redirect()->route('admin.verifications.index')->with('success', $message);
    }

    /**
     * Reject the specified account verification with a stated reason.
     */
    public function reject(RejectVerificationRequest $request, AccountVerification $verification): RedirectResponse|JsonResponse
    {
        $updated = $this->verificationService->rejectVerification(
            $verification,
            $request->validated('rejection_reason'),
            $request->validated('admin_notes')
        );

        $applicantName = $updated->user?->name ?? 'Resident';
        $message = "Account verification for '{$applicantName}' has been rejected.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'verification' => new AccountVerificationResource($updated),
            ]);
        }

        return redirect()->route('admin.verifications.index')->with('success', $message);
    }

    /**
     * Remove the specified account verification ticket from storage.
     */
    public function destroy(Request $request, AccountVerification $verification): RedirectResponse|JsonResponse
    {
        $applicantName = $verification->user?->name ?? 'Applicant';
        $this->verificationService->deleteVerification($verification);
        $message = "Verification ticket for '{$applicantName}' deleted successfully.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()->route('admin.verifications.index')->with('success', $message);
    }
}
