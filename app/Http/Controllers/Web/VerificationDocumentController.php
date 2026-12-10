<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AccountVerification;
use App\Services\AccountVerificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VerificationDocumentController extends Controller
{
    public function __invoke(Request $request, AccountVerification $verification, AccountVerificationService $service): StreamedResponse
    {
        $actor = $request->user()?->fresh(['roleModel.permissions']);
        abort_unless($actor && $actor->isAdmin() && $actor->is_active && $actor->hasPermissionTo('residents.verifications'), 403);
        abort_unless($verification->user?->isResident(), 404);
        $path = $service->proofDocumentPath($verification);
        abort_unless($path, 404);
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $contentTypes = ['pdf' => 'application/pdf', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg'];

        return Storage::disk($service->proofDocumentDisk())->response($path, 'residency-proof-'.$verification->id.'.'.$extension, [
            'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff',
            'Content-Type' => $contentTypes[$extension], 'Content-Security-Policy' => 'sandbox',
        ]);
    }
}
