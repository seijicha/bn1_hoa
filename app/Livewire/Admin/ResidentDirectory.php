<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\ResidentForm;
use App\Models\User;
use App\Services\ResidentService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;

class ResidentDirectory extends AdministrationComponent
{
    protected const string PERMISSION = 'residents.directory';

    protected const array FILTERS = ['search', 'residencyType', 'status', 'verification', 'street'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'residency_type', except: 'all')]
    public string $residencyType = 'all';

    #[Url(except: 'all')]
    public string $status = 'all';

    #[Url(except: 'all')]
    public string $verification = 'all';

    #[Url(except: 'all')]
    public string $street = 'all';

    #[Locked]
    public ?int $selectedResidentId = null;

    public ResidentForm $form;

    public function createResident(): void
    {
        $this->actor();
        $this->selectedResidentId = null;
        $this->form->loadResident();
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'create-resident-modal');
    }

    public function editResident(int $residentId): void
    {
        $this->actor();
        $resident = User::residents()->findOrFail($residentId);
        $this->selectedResidentId = $resident->id;
        $this->form->loadResident($resident);
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'edit-resident-modal');
    }

    public function showResident(int $residentId): void
    {
        $this->actor();
        $this->selectedResidentId = User::residents()->findOrFail($residentId)->id;
        $this->dispatch('ui-modal-open', id: 'view-resident-modal');
    }

    public function confirmResidentAction(int $residentId, string $action): void
    {
        $this->actor();
        abort_unless(in_array($action, ['delete', 'status'], true), 404);
        $this->selectedResidentId = User::residents()->findOrFail($residentId)->id;
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: $action.'-resident-modal');
    }

    public function saveResident(): void
    {
        $this->actor();
        $resident = $this->selectedResidentId ? User::residents()->findOrFail($this->selectedResidentId) : null;
        $fields = $this->form->validatedFields($resident);
        DB::transaction(fn () => $resident
            ? app(ResidentService::class)->updateResident($resident, $fields)
            : app(ResidentService::class)->createResident($fields));
        $this->form->reset();
        $this->notice = $resident ? 'Resident profile updated.' : 'Resident registered.';
        $this->dispatch('ui-modal-close', id: $resident ? 'edit-resident-modal' : 'create-resident-modal');
        $this->resetPage();
    }

    public function toggleStatus(): void
    {
        $this->actor();
        $resident = User::residents()->findOrFail($this->selectedResidentId);
        $updated = DB::transaction(fn () => app(ResidentService::class)->toggleStatus($resident));
        $this->notice = $updated->is_active ? 'Resident account activated.' : 'Resident account deactivated.';
        $this->dispatch('ui-modal-close', id: 'status-resident-modal');
    }

    public function deleteResident(): void
    {
        $this->actor();
        $resident = User::residents()->findOrFail($this->selectedResidentId);
        DB::transaction(fn () => app(ResidentService::class)->deleteResident($resident));
        $this->selectedResidentId = null;
        $this->notice = 'Resident account deleted.';
        $this->dispatch('ui-modal-close', id: 'delete-resident-modal');
        $this->resetPage();
    }

    public function render(): View
    {
        $this->actor();
        $filters = [
            'q' => mb_substr(trim($this->search), 0, 200),
            'residency_type' => in_array($this->residencyType, ['homeowner', 'tenant', 'dependent'], true) ? $this->residencyType : 'all',
            'status' => in_array($this->status, ['active', 'inactive'], true) ? $this->status : 'all',
            'verification' => in_array($this->verification, ['verified', 'unverified'], true) ? $this->verification : 'all',
            'street' => $this->street, 'per_page' => $this->perPage,
        ];
        $data = app(ResidentService::class)->getManagementData($filters);
        $data['residents']->withPath(route('admin.residents.index'))->appends($filters);
        $data['selectedResident'] = $this->selectedResidentId ? User::residents()->find($this->selectedResidentId) : null;

        return view('livewire.admin.resident-directory', $data);
    }
}
