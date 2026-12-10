<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\OfficialReceiptForm;
use App\Models\OfficialReceipt;
use App\Services\OfficialReceiptService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;

class OfficialReceiptManager extends AdministrationComponent
{
    protected const string PERMISSION = 'finance.receipts';

    protected const array FILTERS = ['search', 'category', 'paymentMethod', 'status', 'dateFrom', 'dateTo'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: 'all')]
    public string $category = 'all';

    #[Url(as: 'method', except: 'all')]
    public string $paymentMethod = 'all';

    #[Url(except: 'all')]
    public string $status = 'all';

    #[Url(as: 'from', except: '')]
    public string $dateFrom = '';

    #[Url(as: 'to', except: '')]
    public string $dateTo = '';

    #[Locked]
    public ?int $selectedReceiptId = null;

    public string $voidReason = '';

    public OfficialReceiptForm $form;

    public function createReceipt(): void
    {
        $this->actor();
        $this->selectedReceiptId = null;
        $nextOrNumber = app(OfficialReceiptService::class)->generateNextOrNumber();
        $this->form->initForm($nextOrNumber);
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'create-receipt-modal');
    }

    public function showReceipt(int $id): void
    {
        $this->actor();
        $this->selectedReceiptId = OfficialReceipt::findOrFail($id)->id;
        $this->dispatch('ui-modal-open', id: 'view-receipt-modal');
    }

    public function confirmVoidReceipt(int $id): void
    {
        $this->actor();
        $this->selectedReceiptId = OfficialReceipt::findOrFail($id)->id;
        $this->voidReason = '';
        $this->resetValidation('voidReason');
        $this->dispatch('ui-modal-open', id: 'void-receipt-modal');
    }

    public function onResidentSelect(string $userId): void
    {
        if (empty($userId)) {
            return;
        }

        $service = app(OfficialReceiptService::class);
        $data = $service->getManagementData();
        $resident = collect($data['residents'])->firstWhere('id', (int) $userId);

        if ($resident) {
            $this->form->fields['payor_name'] = $resident->name;
            $this->form->fields['house_no'] = $resident->house_no;
            $this->form->fields['street_name'] = $resident->street_name;
        }
    }

    public function onReservationSelect(string $reservationId): void
    {
        if (empty($reservationId)) {
            return;
        }

        $service = app(OfficialReceiptService::class);
        $data = $service->getManagementData();
        $reservation = collect($data['reservations'])->firstWhere('id', (int) $reservationId);

        if ($reservation) {
            $this->form->fields['user_id'] = $reservation->user_id ? (string) $reservation->user_id : '';
            $this->form->fields['category'] = OfficialReceipt::CATEGORY_FACILITY_RENTAL;
            $this->form->fields['amount'] = (string) $reservation->total_amount;
            $this->form->fields['payor_name'] = $reservation->booked_by_name;
            $this->form->fields['house_no'] = $reservation->house_no ?? '';
            $this->form->fields['street_name'] = $reservation->street_name ?? '';
            $this->form->fields['notes'] = "Payment for reservation '{$reservation->event_title}' [{$reservation->reference_code}] at {$reservation->facility?->name}.";
        }
    }

    public function saveReceipt(): void
    {
        $actor = $this->actor();
        $fields = $this->form->validatedFields();

        $receipt = app(OfficialReceiptService::class)->create($fields, $actor->id);

        $this->notice = "Official Receipt {$receipt->or_number} was successfully issued.";
        $this->form->reset();
        $this->dispatch('ui-modal-close', id: 'create-receipt-modal');
        $this->resetPage();
    }

    public function applyVoidReceipt(): void
    {
        $actor = $this->actor();

        $this->validate([
            'voidReason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'voidReason.required' => 'Please provide an official reason for voiding this receipt.',
            'voidReason.min' => 'The void reason must be at least 5 characters.',
        ]);

        $receipt = OfficialReceipt::findOrFail($this->selectedReceiptId);
        app(OfficialReceiptService::class)->void($receipt, $this->voidReason, $actor->id);

        $this->notice = "Official Receipt {$receipt->or_number} has been voided.";
        $this->voidReason = '';
        $this->dispatch('ui-modal-close', id: 'void-receipt-modal');
        $this->resetPage();
    }

    public function render(): View
    {
        $this->actor();

        $filters = [
            'search' => mb_substr(trim($this->search), 0, 200),
            'category' => array_key_exists($this->category, OfficialReceipt::getCategoryLabels()) ? $this->category : 'all',
            'payment_method' => array_key_exists($this->paymentMethod, OfficialReceipt::getPaymentMethodLabels()) ? $this->paymentMethod : 'all',
            'status' => in_array($this->status, [OfficialReceipt::STATUS_ISSUED, OfficialReceipt::STATUS_VOIDED], true) ? $this->status : 'all',
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
            'per_page' => $this->perPage,
        ];

        $data = app(OfficialReceiptService::class)->getManagementData($filters);
        $data['receipts']->withPath(route('admin.receipts.index'))->appends([
            'q' => $this->search,
            'category' => $this->category,
            'method' => $this->paymentMethod,
            'status' => $this->status,
            'from' => $this->dateFrom,
            'to' => $this->dateTo,
            'per_page' => $this->perPage,
        ]);

        $data['selectedReceipt'] = $this->selectedReceiptId
            ? OfficialReceipt::with(['user', 'issuedBy', 'voidedBy', 'facilityReservation.facility'])->find($this->selectedReceiptId)
            : null;

        return view('livewire.admin.official-receipt-manager', $data);
    }
}
