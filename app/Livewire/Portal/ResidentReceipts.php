<?php

declare(strict_types=1);

namespace App\Livewire\Portal;

use App\Services\ResidentPortalService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;

class ResidentReceipts extends PortalComponent
{
    protected const array FILTERS = ['search', 'category', 'status'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: 'all')]
    public string $category = 'all';

    #[Url(except: 'all')]
    public string $status = 'all';

    #[Locked]
    public ?int $selectedReceiptId = null;

    public function viewReceipt(int $receiptId, ResidentPortalService $portalService): void
    {
        $resident = $this->resident();
        $receipt = $portalService->findReceiptForResident($resident, $receiptId);

        if (! $receipt) {
            $this->dispatch('ui-notify', type: 'error', message: 'Official receipt not found.');

            return;
        }

        $this->selectedReceiptId = $receipt->id;
        $this->dispatch('ui-modal-open', id: 'view-receipt-modal');
    }

    public function render(ResidentPortalService $portalService): View
    {
        $resident = $this->resident();
        $this->normalizePageSize();

        $filters = [
            'q' => trim($this->search),
            'category' => $this->category,
            'status' => $this->status,
            'per_page' => $this->perPage,
        ];

        $data = $portalService->getReceiptsData($resident, $filters);
        $data['receipts']->withPath(route('portal.receipts.index'))->appends(array_filter([
            'q' => $this->search !== '' ? $this->search : null,
            'category' => $this->category !== 'all' ? $this->category : null,
            'status' => $this->status !== 'all' ? $this->status : null,
            'per_page' => $this->perPage !== 15 ? $this->perPage : null,
        ], fn ($value) => $value !== null));

        $selectedReceipt = $this->selectedReceiptId
            ? $portalService->findReceiptForResident($resident, $this->selectedReceiptId)
            : null;

        return view('livewire.portal.resident-receipts', [
            'resident' => $resident,
            'receipts' => $data['receipts'],
            'metrics' => $data['metrics'],
            'categories' => $data['categories'],
            'selectedReceipt' => $selectedReceipt,
        ]);
    }
}
