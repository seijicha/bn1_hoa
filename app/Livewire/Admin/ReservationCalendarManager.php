<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\FacilityReservationForm;
use App\Models\FacilityReservation;
use App\Models\User;
use App\Services\FacilityReservationService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;

class ReservationCalendarManager extends AdministrationComponent
{
    protected const string PERMISSION = 'facilities.calendar';

    protected const array FILTERS = ['search', 'facilityFilter', 'status', 'purpose', 'paymentFilter', 'dateFilter'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'facility_id', except: 'all')]
    public string $facilityFilter = 'all';

    #[Url(except: 'all')]
    public string $status = 'all';

    #[Url(except: 'all')]
    public string $purpose = 'all';

    #[Url(as: 'payment_status', except: 'all')]
    public string $paymentFilter = 'all';

    #[Url(as: 'reservation_date', except: '')]
    public string $dateFilter = '';

    #[Url(except: '')]
    public string $month = '';

    #[Locked]
    public ?int $selectedReservationId = null;

    #[Locked]
    public string $pendingAction = '';

    public FacilityReservationForm $form;

    public function mount(): void
    {
        parent::mount();

        if ($this->month === '' || ! preg_match('/^\d{4}-\d{2}$/', $this->month)) {
            $this->month = Carbon::now('Asia/Manila')->format('Y-m');
        }
    }

    public function previousMonth(): void
    {
        $this->actor();
        $current = Carbon::createFromFormat('Y-m-d', "{$this->month}-01", 'Asia/Manila');
        $this->month = $current->subMonth()->format('Y-m');
    }

    public function nextMonth(): void
    {
        $this->actor();
        $current = Carbon::createFromFormat('Y-m-d', "{$this->month}-01", 'Asia/Manila');
        $this->month = $current->addMonth()->format('Y-m');
    }

    public function goToToday(): void
    {
        $this->actor();
        $now = Carbon::now('Asia/Manila');
        $this->month = $now->format('Y-m');
        $this->dateFilter = '';
        $this->resetPage();
    }

    public function selectCalendarDate(string $date): void
    {
        $this->actor();
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return;
        }

        $this->dateFilter = $this->dateFilter === $date ? '' : $date;
        $this->resetPage();
    }

    public function updatedFormFieldsUserId(mixed $value): void
    {
        $this->actor();
        if (! $value) {
            return;
        }

        $resident = User::residents()->find((int) $value);
        if ($resident) {
            $this->form->fields['booker_type'] = FacilityReservation::BOOKER_RESIDENT;
            $this->form->fields['booked_by_name'] = $resident->name;
            $this->form->fields['booked_by_phone'] = $resident->mobile_number ?? '';
            $this->form->fields['house_no'] = $resident->house_no ?? '';
            $this->form->fields['street_name'] = $resident->street_name ?? '';
        }
    }

    public function createReservation(?string $date = null): void
    {
        $this->actor();
        $this->selectedReservationId = null;
        $defaultFacilityId = ($this->facilityFilter !== 'all' && is_numeric($this->facilityFilter))
            ? (int) $this->facilityFilter
            : null;
        $targetDate = ($date && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date))
            ? $date
            : ($this->dateFilter !== '' ? $this->dateFilter : null);

        $this->form->loadReservation(null, $defaultFacilityId, $targetDate);
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'create-reservation-modal');
    }

    public function editReservation(int $id): void
    {
        $this->actor();
        $reservation = FacilityReservation::findOrFail($id);
        $this->selectedReservationId = $reservation->id;
        $this->form->loadReservation($reservation);
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'edit-reservation-modal');
    }

    public function showReservation(int $id): void
    {
        $this->actor();
        $this->selectedReservationId = FacilityReservation::findOrFail($id)->id;
        $this->dispatch('ui-modal-open', id: 'view-reservation-modal');
    }

    public function saveReservation(): void
    {
        $actor = $this->actor();
        $reservation = $this->selectedReservationId ? FacilityReservation::findOrFail($this->selectedReservationId) : null;
        $fields = $this->form->validatedFields();

        DB::transaction(fn () => $reservation
            ? app(FacilityReservationService::class)->update($reservation, $fields, $actor->id, 'form.fields.')
            : app(FacilityReservationService::class)->create($fields, $actor->id, 'form.fields.'));

        $this->notice = $reservation ? 'Facility reservation updated.' : 'Facility reservation scheduled.';
        $this->form->reset();
        $this->dispatch('ui-modal-close', id: $reservation ? 'edit-reservation-modal' : 'create-reservation-modal');
        $this->resetPage();
    }

    public function confirmReservationAction(int $id, string $action): void
    {
        $this->actor();
        abort_unless(in_array($action, [
            FacilityReservation::STATUS_APPROVED,
            FacilityReservation::STATUS_REJECTED,
            FacilityReservation::STATUS_COMPLETED,
            FacilityReservation::STATUS_CANCELLED,
            'delete',
        ], true), 404);

        $reservation = FacilityReservation::findOrFail($id);
        $this->selectedReservationId = $reservation->id;
        $this->pendingAction = $action;
        $this->form->fields['rejection_reason'] = $reservation->rejection_reason ?? '';
        $this->dispatch('ui-modal-open', id: 'delete-reservation-modal');
    }

    public function applyReservationAction(): void
    {
        $actor = $this->actor();
        abort_unless(in_array($this->pendingAction, [
            FacilityReservation::STATUS_APPROVED,
            FacilityReservation::STATUS_REJECTED,
            FacilityReservation::STATUS_COMPLETED,
            FacilityReservation::STATUS_CANCELLED,
            'delete',
        ], true), 404);

        $action = $this->pendingAction;

        DB::transaction(function () use ($actor, $action): void {
            $reservation = FacilityReservation::lockForUpdate()->findOrFail($this->selectedReservationId);

            if ($action === 'delete') {
                app(FacilityReservationService::class)->delete($reservation);
            } else {
                app(FacilityReservationService::class)->setStatus(
                    $reservation,
                    $action,
                    ['rejection_reason' => $this->form->fields['rejection_reason'] ?? null],
                    $actor->id,
                    'form.fields.'
                );
            }
        });

        $this->notice = $action === 'delete'
            ? 'Reservation deleted.'
            : 'Reservation status updated.';

        if ($action === 'delete') {
            $this->selectedReservationId = null;
        }

        $this->pendingAction = '';
        $this->dispatch('ui-modal-close', id: 'delete-reservation-modal');
        $this->resetPage();
    }

    public function render(): View
    {
        $this->actor();

        if ($this->month === '' || ! preg_match('/^\d{4}-\d{2}$/', $this->month)) {
            $this->month = Carbon::now('Asia/Manila')->format('Y-m');
        }

        $filters = [
            'q' => mb_substr(trim($this->search), 0, 200),
            'facility_id' => $this->facilityFilter !== 'all' && is_numeric($this->facilityFilter) ? (int) $this->facilityFilter : 'all',
            'status' => in_array($this->status, [
                FacilityReservation::STATUS_PENDING,
                FacilityReservation::STATUS_APPROVED,
                FacilityReservation::STATUS_COMPLETED,
                FacilityReservation::STATUS_CANCELLED,
                FacilityReservation::STATUS_REJECTED,
            ], true) ? $this->status : 'all',
            'purpose' => in_array($this->purpose, [
                FacilityReservation::PURPOSE_SPORTS,
                FacilityReservation::PURPOSE_ASSEMBLY,
                FacilityReservation::PURPOSE_PRIVATE_EVENT,
                FacilityReservation::PURPOSE_COMMUNITY_PROGRAM,
                FacilityReservation::PURPOSE_OTHER,
            ], true) ? $this->purpose : 'all',
            'payment_status' => in_array($this->paymentFilter, [
                FacilityReservation::PAYMENT_UNPAID,
                FacilityReservation::PAYMENT_PARTIAL,
                FacilityReservation::PAYMENT_PAID,
                FacilityReservation::PAYMENT_WAIVED,
                FacilityReservation::PAYMENT_REFUNDED,
            ], true) ? $this->paymentFilter : 'all',
            'reservation_date' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->dateFilter) ? $this->dateFilter : '',
            'month' => $this->month,
            'per_page' => $this->perPage,
        ];

        $data = app(FacilityReservationService::class)->getManagementData($filters);
        $data['reservations']->withPath(route('admin.reservations.index'))->appends($filters);
        $data['selectedReservation'] = $this->selectedReservationId
            ? FacilityReservation::with(['facility', 'resident', 'reviewer'])->find($this->selectedReservationId)
            : null;
        $data['residents'] = User::residents()->where('is_active', true)->orderBy('name')->limit(100)->get();

        $activeFacilityId = ! empty($this->form->fields['facility_id']) ? (int) $this->form->fields['facility_id'] : null;
        $activeFacility = $activeFacilityId ? $data['facilities']->firstWhere('id', $activeFacilityId) : null;
        $data['activeFormFacility'] = $activeFacility;
        $data['feePreview'] = $activeFacility
            ? app(FacilityReservationService::class)->calculateFees(
                $activeFacility,
                (string) ($this->form->fields['booker_type'] ?? FacilityReservation::BOOKER_RESIDENT),
                app(FacilityReservationService::class)->calculateDurationHours(
                    (string) ($this->form->fields['start_time'] ?? '08:00'),
                    (string) ($this->form->fields['end_time'] ?? '12:00')
                ),
                (bool) ($this->form->fields['with_lighting'] ?? false)
            )
            : ['duration_hours' => 0.0, 'base_fee' => 0.0, 'lighting_fee' => 0.0, 'security_deposit' => 0.0, 'total_amount' => 0.0];

        return view('livewire.admin.reservation-calendar-manager', $data);
    }
}
