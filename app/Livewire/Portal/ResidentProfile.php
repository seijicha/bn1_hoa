<?php

declare(strict_types=1);

namespace App\Livewire\Portal;

use App\Services\ResidentPortalService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\WithFileUploads;

class ResidentProfile extends PortalComponent
{
    use WithFileUploads;

    public string $mobileNumber = '';

    public string $emergencyContactName = '';

    public string $emergencyContactPhone = '';

    public string $currentPassword = '';

    public string $newPassword = '';

    public string $newPasswordConfirmation = '';

    public string $documentType = 'barangay_cert';

    public ?UploadedFile $proofDocument = null;

    public function mount(): void
    {
        parent::mount();
        $resident = $this->resident();
        $this->mobileNumber = (string) ($resident->mobile_number ?? '');
        $this->emergencyContactName = (string) ($resident->emergency_contact_name ?? '');
        $this->emergencyContactPhone = (string) ($resident->emergency_contact_phone ?? '');
    }

    public function saveProfile(ResidentPortalService $portalService): void
    {
        $resident = $this->resident();

        $validated = $this->validate([
            'mobileNumber' => ['required', 'string', 'max:25'],
            'emergencyContactName' => ['nullable', 'string', 'max:120'],
            'emergencyContactPhone' => ['nullable', 'string', 'max:25'],
        ], [
            'mobileNumber.required' => 'Mobile number is required.',
        ]);

        $portalService->updateProfile($resident, [
            'mobile_number' => $validated['mobileNumber'],
            'emergency_contact_name' => $validated['emergencyContactName'] ?? null,
            'emergency_contact_phone' => $validated['emergencyContactPhone'] ?? null,
        ]);

        $this->notice = 'Your contact and emergency details have been updated.';
    }

    public function updatePassword(ResidentPortalService $portalService): void
    {
        $resident = $this->resident();

        $validated = $this->validate([
            'currentPassword' => ['required', 'string'],
            'newPassword' => ['required', 'string', Password::min(8)->mixedCase()->numbers(), 'same:newPasswordConfirmation'],
            'newPasswordConfirmation' => ['required', 'string'],
        ], [
            'newPassword.same' => 'The new password confirmation does not match.',
        ]);

        try {
            $portalService->updatePassword($resident, $validated['currentPassword'], $validated['newPassword']);
        } catch (ValidationException $e) {
            foreach ($e->errors() as $key => $messages) {
                $mapped = $key === 'current_password' ? 'currentPassword' : $key;
                foreach ($messages as $message) {
                    $this->addError($mapped, $message);
                }
            }

            return;
        }

        $this->reset(['currentPassword', 'newPassword', 'newPasswordConfirmation']);
        $this->notice = 'Your account password has been updated.';
    }

    public function submitVerification(ResidentPortalService $portalService): void
    {
        $resident = $this->resident();

        $validated = $this->validate([
            'documentType' => ['required', Rule::in(['barangay_cert', 'title_deed', 'utility_bill', 'lease_contract', 'government_id'])],
            'proofDocument' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'proofDocument.required' => 'Please attach your residency proof document (PDF, JPG, or PNG).',
        ]);

        try {
            $portalService->resubmitVerification($resident, $validated['documentType'], $validated['proofDocument']);
        } catch (ValidationException $e) {
            foreach ($e->errors() as $key => $messages) {
                $mapped = $key === 'proof_document' ? 'proofDocument' : $key;
                foreach ($messages as $message) {
                    $this->addError($mapped, $message);
                }
            }

            return;
        }

        $this->proofDocument = null;
        $this->notice = 'Your residency verification document has been submitted for HOA review.';
    }

    public function render(ResidentPortalService $portalService): View
    {
        $resident = $this->resident();
        $data = $portalService->getProfileData($resident);

        return view('livewire.portal.resident-profile', [
            'resident' => $data['resident'],
            'verifications' => $data['verifications'],
            'latestVerification' => $data['latestVerification'],
            'canResubmitVerification' => $data['canResubmitVerification'],
        ]);
    }
}
