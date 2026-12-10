<?php

declare(strict_types=1);

namespace App\Livewire\Portal;

use App\Services\ResidentPortalService;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;

class ResidentInquiries extends PortalComponent
{
    protected const array FILTERS = ['search', 'replyState', 'topic'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'reply', except: 'all')]
    public string $replyState = 'all';

    #[Url(except: 'all')]
    public string $topic = 'all';

    #[Locked]
    public ?int $selectedInquiryId = null;

    public string $replyMessage = '';

    public function viewInquiry(int $inquiryId, ResidentPortalService $portalService): void
    {
        $resident = $this->resident();
        $inquiry = $portalService->findInquiryForResident($resident, $inquiryId);

        if (! $inquiry) {
            $this->dispatch('ui-notify', type: 'error', message: 'Inquiry not found.');

            return;
        }

        $this->selectedInquiryId = $inquiry->id;
        $this->replyMessage = '';
        $this->resetValidation('replyMessage');
        $this->dispatch('ui-modal-open', id: 'view-inquiry-modal');
    }

    public function sendReply(ResidentPortalService $portalService): void
    {
        $resident = $this->resident();

        if (! $this->selectedInquiryId) {
            return;
        }

        $validated = $this->validate([
            'replyMessage' => ['required', 'string', 'min:3', 'max:2000'],
        ], [
            'replyMessage.required' => 'Please enter your reply before sending.',
            'replyMessage.min' => 'Your reply must be at least 3 characters.',
        ]);

        try {
            $portalService->replyToInquiryForResident(
                $resident,
                $this->selectedInquiryId,
                $validated['replyMessage'],
            );
        } catch (ValidationException $e) {
            foreach ($e->errors() as $key => $messages) {
                foreach ($messages as $message) {
                    $this->addError($key, $message);
                }
            }

            return;
        }

        $this->replyMessage = '';
        $this->resetValidation('replyMessage');
        $this->dispatch('ui-notify', type: 'success', message: 'Your follow-up reply has been sent to the HOA office.');
    }

    public function render(ResidentPortalService $portalService): View
    {
        $resident = $this->resident();
        $this->normalizePageSize();

        $filters = [
            'q' => trim($this->search),
            'reply_state' => $this->replyState,
            'topic' => $this->topic,
            'per_page' => $this->perPage,
        ];

        $data = $portalService->getInquiriesData($resident, $filters);
        $data['inquiries']->withPath(route('portal.inquiries.index'))->appends(array_filter([
            'q' => $this->search !== '' ? $this->search : null,
            'reply' => $this->replyState !== 'all' ? $this->replyState : null,
            'topic' => $this->topic !== 'all' ? $this->topic : null,
            'per_page' => $this->perPage !== 15 ? $this->perPage : null,
        ], fn ($value) => $value !== null));

        $selectedInquiry = $this->selectedInquiryId
            ? $portalService->findInquiryForResident($resident, $this->selectedInquiryId)
            : null;

        return view('livewire.portal.resident-inquiries', [
            'resident' => $resident,
            'inquiries' => $data['inquiries'],
            'metrics' => $data['metrics'],
            'topics' => $data['topics'],
            'selectedInquiry' => $selectedInquiry,
        ]);
    }
}
