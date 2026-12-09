<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\FacilityForm;
use App\Models\Facility;
use App\Services\FacilityService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;

class FacilityManager extends AdministrationComponent
{
    protected const string PERMISSION = 'facilities.manage';

    protected const array FILTERS = ['search', 'status', 'category', 'openFilter'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: 'all')]
    public string $status = 'all';

    #[Url(except: 'all')]
    public string $category = 'all';

    #[Url(as: 'is_open_for_reservation', except: 'all')]
    public string $openFilter = 'all';

    #[Locked]
    public ?int $selectedFacilityId = null;

    public FacilityForm $form;

    public function createFacility(): void
    {
        $this->actor();
        $this->selectedFacilityId = null;
        $this->form->loadFacility();
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'create-facility-modal');
    }

    public function editFacility(int $id): void
    {
        $this->actor();
        $facility = Facility::findOrFail($id);
        $this->selectedFacilityId = $facility->id;
        $this->form->loadFacility($facility);
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'edit-facility-modal');
    }

    public function openAvailability(int $id): void
    {
        $this->actor();
        $facility = Facility::findOrFail($id);
        $this->selectedFacilityId = $facility->id;
        $this->form->loadFacility($facility);
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'availability-facility-modal');
    }

    public function showFacility(int $id): void
    {
        $this->actor();
        $this->selectedFacilityId = Facility::findOrFail($id)->id;
        $this->dispatch('ui-modal-open', id: 'view-facility-modal');
    }

    public function toggleWeekday(string $day): void
    {
        $this->actor();

        if (! array_key_exists($day, Facility::WEEKDAYS)) {
            return;
        }

        $days = is_array($this->form->fields['available_days'] ?? null)
            ? $this->form->fields['available_days']
            : [];

        if (in_array($day, $days, true)) {
            $days = array_values(array_diff($days, [$day]));
        } else {
            $days[] = $day;
        }

        $ordered = [];
        foreach (array_keys(Facility::WEEKDAYS) as $weekdayKey) {
            if (in_array($weekdayKey, $days, true)) {
                $ordered[] = $weekdayKey;
            }
        }

        $this->form->fields['available_days'] = $ordered;
    }

    public function saveFacility(): void
    {
        $actor = $this->actor();
        $facility = $this->selectedFacilityId ? Facility::findOrFail($this->selectedFacilityId) : null;
        $fields = $this->form->validatedFields();

        DB::transaction(fn () => $facility
            ? app(FacilityService::class)->update($facility, $fields)
            : app(FacilityService::class)->create($fields, $actor->id));

        $this->notice = $facility ? 'Facility details updated.' : 'New facility added and configured.';
        $this->form->reset();
        $this->dispatch('ui-modal-close', id: $facility ? 'edit-facility-modal' : 'create-facility-modal');
        $this->resetPage();
    }

    public function saveAvailability(): void
    {
        $this->actor();
        $facility = Facility::findOrFail($this->selectedFacilityId);
        $fields = $this->form->validatedAvailabilityFields();

        DB::transaction(fn () => app(FacilityService::class)->updateAvailability($facility, $fields));

        $this->notice = 'Facility reservation availability updated.';
        $this->form->reset();
        $this->dispatch('ui-modal-close', id: 'availability-facility-modal');
        $this->resetPage();
    }

    public function toggleReservation(int $id): void
    {
        $this->actor();
        $facility = DB::transaction(fn () => app(FacilityService::class)->toggleReservationOpen(
            Facility::lockForUpdate()->findOrFail($id)
        ));

        $this->notice = $facility->is_open_for_reservation
            ? "{$facility->name} is now open for reservation."
            : "{$facility->name} is now closed for reservation.";
    }

    public function confirmDeleteFacility(int $id): void
    {
        $this->actor();
        $this->selectedFacilityId = Facility::findOrFail($id)->id;
        $this->dispatch('ui-modal-open', id: 'delete-facility-modal');
    }

    public function deleteFacility(): void
    {
        $this->actor();
        DB::transaction(function (): void {
            $facility = Facility::lockForUpdate()->findOrFail($this->selectedFacilityId);
            app(FacilityService::class)->delete($facility);
        });

        $this->notice = 'Facility removed from directory.';
        $this->selectedFacilityId = null;
        $this->dispatch('ui-modal-close', id: 'delete-facility-modal');
        $this->resetPage();
    }

    public function render(): View
    {
        $this->actor();
        $filters = [
            'q' => mb_substr(trim($this->search), 0, 200),
            'status' => in_array($this->status, [
                Facility::STATUS_OPEN,
                Facility::STATUS_MAINTENANCE,
                Facility::STATUS_CLOSED,
            ], true) ? $this->status : 'all',
            'category' => in_array($this->category, [
                Facility::CATEGORY_COURT,
                Facility::CATEGORY_HALL,
                Facility::CATEGORY_CLUBHOUSE,
                Facility::CATEGORY_PARK,
                Facility::CATEGORY_POOL,
                Facility::CATEGORY_OTHER,
            ], true) ? $this->category : 'all',
            'is_open_for_reservation' => in_array($this->openFilter, ['0', '1'], true) ? $this->openFilter : 'all',
            'per_page' => $this->perPage,
        ];

        $data = app(FacilityService::class)->getManagementData($filters);
        $data['facilities']->withPath(route('admin.facilities.index'))->appends($filters);
        $data['selectedFacility'] = $this->selectedFacilityId
            ? Facility::with('creator')->find($this->selectedFacilityId)
            : null;

        return view('livewire.admin.facility-manager', $data);
    }
}
