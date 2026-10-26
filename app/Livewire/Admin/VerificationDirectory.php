<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\VerificationReviewForm;
use App\Models\AccountVerification;
use App\Services\AccountVerificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;

class VerificationDirectory extends AdministrationComponent
{
    protected const string PERMISSION = 'residents.verifications';

    protected const array FILTERS = ['search', 'status', 'residencyType', 'street'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: 'all')]
    public string $status = 'all';

    #[Url(as: 'residency_type', except: 'all')]
    public string $residencyType = 'all';

    #[Url(except: 'all')]
    public string $street = 'all';

    #[Locked]
    public ?int $selectedVerificationId = null;

    #[Locked]
    public ?string $selectedStatus = null;

    public VerificationReviewForm $form;

    public function showVerification(int $verificationId): void
    {
        $this->actor();
        $verification = $this->findVerification($verificationId);
        $this->selectedVerificationId = $verification->id;
        $this->selectedStatus = $verification->status;
        $this->dispatch('ui-modal-open', id: 'view-verification-modal');
    }

    public function confirmReview(int $verificationId, string $action): void
    {
        $this->actor();
        abort_unless(in_array($action, ['approve', 'reject', 'delete'], true), 404);
        $verification = $this->findVerification($verificationId);
        $this->selectedVerificationId = $verification->id;
        $this->selectedStatus = $verification->status;
        $this->form->reset();
        $this->resetValidation();
        $this->dispatch('ui-modal-close', id: 'view-verification-modal');
        $this->dispatch('ui-modal-open', id: $action.'-verification-modal');
    }

    public function approveVerification(): void
    {
        $this->review(false);
    }

    public function rejectVerification(): void
    {
        $this->review(true);
    }

    protected function review(bool $rejecting): void
    {
        $this->actor();
        $fields = $this->form->validatedFields($rejecting);
        DB::transaction(function () use ($rejecting, $fields): void {
            $verification = $this->currentVerification();
            $status = $rejecting ? AccountVerification::STATUS_REJECTED : AccountVerification::STATUS_APPROVED;
            if ($verification->status === $status) {
                throw ValidationException::withMessages(['reviewAction' => 'This application has already been reviewed with that outcome.']);
            }
            if ($rejecting) {
                app(AccountVerificationService::class)->rejectVerification($verification, $fields['rejection_reason'], $fields['admin_notes']);
            } else {
                app(AccountVerificationService::class)->approveVerification($verification, $fields['admin_notes']);
            }
            $this->selectedStatus = $status;
        });
        $this->notice = $rejecting ? 'Application rejected. The resident account is inactive.' : 'Application approved. The resident account is active.';
        $this->form->reset();
        $this->dispatch('ui-modal-close', id: ($rejecting ? 'reject' : 'approve').'-verification-modal');
    }

    public function deleteVerification(): void
    {
        $this->actor();
        DB::transaction(fn () => app(AccountVerificationService::class)->deleteVerification($this->currentVerification()));
        $this->selectedVerificationId = null;
        $this->selectedStatus = null;
        $this->notice = 'Verification ticket deleted. The resident account was retained.';
        $this->dispatch('ui-modal-close', id: 'delete-verification-modal');
        $this->resetPage();
    }

    protected function findVerification(int $id): AccountVerification
    {
        return AccountVerification::whereHas('user', fn (Builder $query) => $query->residents())->with(['user', 'reviewer'])->findOrFail($id);
    }

    protected function currentVerification(): AccountVerification
    {
        $verification = AccountVerification::whereHas('user', fn (Builder $query) => $query->residents())->lockForUpdate()->findOrFail($this->selectedVerificationId);
        if ($verification->status !== $this->selectedStatus) {
            throw ValidationException::withMessages(['reviewAction' => 'This application changed since you opened it. Close the dialog and review the latest details.']);
        }

        return $verification;
    }

    public function render(): View
    {
        $this->actor();
        $service = app(AccountVerificationService::class);
        $filters = [
            'q' => mb_substr(trim($this->search), 0, 200),
            'status' => in_array($this->status, ['pending', 'approved', 'rejected'], true) ? $this->status : 'all',
            'residency_type' => in_array($this->residencyType, ['homeowner', 'tenant', 'dependent'], true) ? $this->residencyType : 'all',
            'street' => $this->street, 'per_page' => $this->perPage,
        ];
        $data = $service->getManagementData($filters);
        $data['verifications']->withPath(route('admin.verifications.index'))->appends($filters);
        $data['selectedVerification'] = $this->selectedVerificationId ? AccountVerification::with(['user', 'reviewer'])->find($this->selectedVerificationId) : null;
        $data['documentAvailable'] = $data['selectedVerification'] && $service->proofDocumentPath($data['selectedVerification']) !== null;

        return view('livewire.admin.verification-directory', $data);
    }
}
