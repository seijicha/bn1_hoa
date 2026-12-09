<?php

declare(strict_types=1);

namespace App\Livewire\Portal;

use App\Models\Facility;
use App\Models\FacilityReservation;
use App\Services\FacilityReservationService;
use App\Services\ResidentPortalService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;

class ResidentReservations extends PortalComponent
{
    protected const array FILTERS = ['search', 'facilityId', 'status'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'facility', except: 'all')]
    public string $facilityId = 'all';

    #[Url(except: 'all')]
    public string $status = 'all';

    #[Locked]
    public ?int $selectedReservationId = null;

    #[Locked]
    public ?int $cancellingReservationId = null;

    public string $cancelReason = '';

    // Booking form state
    public string $bookingFacilityId = '';

    public string $eventTitle = '';

    public string $purpose = FacilityReservation::PURPOSE_PRIVATE_EVENT;

    public string $reservationDate = '';

    public string $startTime = '09:00';

    public string $endTime = '13:00';

    public string $attendeesCount = '';

    public bool $withLighting = false;

    public string $notes = '';

    public function mount(): void
    {
        parent::mount();
        $this->reservationDate = Carbon::now('Asia/Manila')->addDays(3)->toDateString();

        if (request()->boolean('book')) {
            $ongoing = app(ResidentPortalService::class)->findOngoingReservationForResident($this->resident());
            if ($ongoing) {
                $this->dispatch(
                    'ui-notify',
                    type: 'error',
                    message: "You already have an ongoing {$ongoing->status_label} reservation ({$ongoing->reference_code})."
                );

                return;
            }

            $facilityParam = request()->query('facility');
            if (is_numeric($facilityParam) && Facility::openForReservation()->whereKey((int) $facilityParam)->exists()) {
                $this->bookingFacilityId = (string) (int) $facilityParam;
            } else {
                $firstFacility = Facility::openForReservation()->orderBy('name')->first();
                $this->bookingFacilityId = $firstFacility ? (string) $firstFacility->id : '';
            }

            $dateParam = (string) request()->query('date', '');
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateParam) === 1) {
                $this->reservationDate = $dateParam;
            }

            $startParam = (string) request()->query('start', '');
            if (preg_match('/^\d{2}:\d{2}$/', $startParam) === 1) {
                $this->startTime = $startParam;
            }

            $endParam = (string) request()->query('end', '');
            if (preg_match('/^\d{2}:\d{2}$/', $endParam) === 1) {
                $this->endTime = $endParam;
            }

            $this->withLighting = request()->boolean('lighting');

            $this->dispatch('ui-modal-open', id: 'create-portal-reservation-modal');
        }
    }

    public function openCreateModal(ResidentPortalService $portalService): void
    {
        $resident = $this->resident();
        $ongoing = $portalService->findOngoingReservationForResident($resident);

        if ($ongoing) {
            $this->dispatch(
                'ui-notify',
                type: 'error',
                message: "You already have an ongoing {$ongoing->status_label} reservation ({$ongoing->reference_code}). Please wait until it is completed or cancel it before requesting another."
            );

            return;
        }

        $this->resetValidation();
        $this->eventTitle = '';
        $this->purpose = FacilityReservation::PURPOSE_PRIVATE_EVENT;
        $this->reservationDate = Carbon::now('Asia/Manila')->addDays(3)->toDateString();
        $this->startTime = '09:00';
        $this->endTime = '13:00';
        $this->attendeesCount = '';
        $this->withLighting = false;
        $this->notes = '';

        if ($this->bookingFacilityId === '') {
            $firstFacility = Facility::openForReservation()->orderBy('name')->first();
            $this->bookingFacilityId = $firstFacility ? (string) $firstFacility->id : '';
        }

        $this->dispatch('ui-modal-open', id: 'create-portal-reservation-modal');
    }

    public function submitReservation(ResidentPortalService $portalService): void
    {
        $resident = $this->resident();

        $validated = $this->validate([
            'bookingFacilityId' => ['required', 'integer', Rule::exists('facilities', 'id')],
            'eventTitle' => ['required', 'string', 'min:3', 'max:150'],
            'purpose' => ['required', Rule::in([
                FacilityReservation::PURPOSE_PRIVATE_EVENT,
                FacilityReservation::PURPOSE_SPORTS,
                FacilityReservation::PURPOSE_ASSEMBLY,
                FacilityReservation::PURPOSE_COMMUNITY_PROGRAM,
                FacilityReservation::PURPOSE_OTHER,
            ])],
            'reservationDate' => ['required', 'date', 'after_or_equal:'.Carbon::now('Asia/Manila')->toDateString()],
            'startTime' => ['required', 'date_format:H:i'],
            'endTime' => ['required', 'date_format:H:i', 'after:startTime'],
            'attendeesCount' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'withLighting' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'bookingFacilityId.required' => 'Please choose a community facility.',
            'eventTitle.required' => 'Please enter an event or activity title.',
            'endTime.after' => 'End time must be later than the start time.',
        ]);

        try {
            $reservation = $portalService->createReservationForResident($resident, [
                'facility_id' => $validated['bookingFacilityId'],
                'event_title' => $validated['eventTitle'],
                'purpose' => $validated['purpose'],
                'reservation_date' => $validated['reservationDate'],
                'start_time' => $validated['startTime'],
                'end_time' => $validated['endTime'],
                'attendees_count' => $validated['attendeesCount'] ?? null,
                'with_lighting' => (bool) ($validated['withLighting'] ?? false),
                'notes' => $validated['notes'] ?? null,
            ]);
        } catch (ValidationException $e) {
            foreach ($e->errors() as $key => $messages) {
                $mappedKey = match ($key) {
                    'facility_id' => 'bookingFacilityId',
                    'reservation_date' => 'reservationDate',
                    'start_time' => 'startTime',
                    'end_time' => 'endTime',
                    default => $key,
                };
                foreach ($messages as $message) {
                    $this->addError($mappedKey, $message);
                }
            }

            return;
        }

        $this->dispatch('ui-modal-close', id: 'create-portal-reservation-modal');
        $this->notice = "Reservation request {$reservation->reference_code} submitted for HOA review.";
    }

    public function viewReservation(int $reservationId, ResidentPortalService $portalService): void
    {
        $resident = $this->resident();
        $reservation = $portalService->findReservationForResident($resident, $reservationId);

        if (! $reservation) {
            $this->dispatch('ui-notify', type: 'error', message: 'Reservation record not found.');

            return;
        }

        $this->selectedReservationId = $reservation->id;
        $this->dispatch('ui-modal-open', id: 'view-portal-reservation-modal');
    }

    public function openCancelModal(int $reservationId, ResidentPortalService $portalService): void
    {
        $resident = $this->resident();
        $reservation = $portalService->findReservationForResident($resident, $reservationId);

        if (! $reservation || $reservation->status !== FacilityReservation::STATUS_PENDING) {
            $this->dispatch('ui-notify', type: 'error', message: 'Only pending reservation requests can be cancelled online.');

            return;
        }

        $this->cancellingReservationId = $reservation->id;
        $this->cancelReason = '';
        $this->resetValidation('cancelReason');
        $this->dispatch('ui-modal-open', id: 'cancel-portal-reservation-modal');
    }

    public function confirmCancel(ResidentPortalService $portalService): void
    {
        $resident = $this->resident();
        if (! $this->cancellingReservationId) {
            return;
        }

        $this->validate([
            'cancelReason' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $cancelled = $portalService->cancelReservationForResident(
                $resident,
                $this->cancellingReservationId,
                $this->cancelReason,
            );
        } catch (ValidationException $e) {
            $this->dispatch('ui-notify', type: 'error', message: collect($e->errors())->flatten()->first() ?? 'Unable to cancel reservation.');

            return;
        }

        $this->cancellingReservationId = null;
        $this->cancelReason = '';
        $this->dispatch('ui-modal-close', id: 'cancel-portal-reservation-modal');
        $this->notice = "Reservation {$cancelled->reference_code} has been cancelled.";
    }

    /**
     * Compute live member fee preview for the booking modal.
     *
     * @return array{duration_hours: float, base_fee: float, lighting_fee: float, security_deposit: float, total_amount: float}|null
     */
    public function getFeePreview(FacilityReservationService $reservationService): ?array
    {
        if ($this->bookingFacilityId === '' || $this->startTime === '' || $this->endTime === '') {
            return null;
        }

        $facility = Facility::find((int) $this->bookingFacilityId);
        if (! $facility) {
            return null;
        }

        $hours = $reservationService->calculateDurationHours($this->startTime, $this->endTime);
        if ($hours <= 0) {
            return null;
        }

        return $reservationService->calculateFees(
            $facility,
            FacilityReservation::BOOKER_RESIDENT,
            $hours,
            $this->withLighting,
        );
    }

    public function render(ResidentPortalService $portalService, FacilityReservationService $reservationService): View
    {
        $resident = $this->resident();
        $this->normalizePageSize();

        $data = $portalService->getReservationsData($resident, [
            'q' => trim($this->search),
            'facility_id' => $this->facilityId,
            'status' => $this->status,
            'per_page' => $this->perPage,
        ]);

        $data['reservations']->withPath(route('portal.reservations.index'))->appends(array_filter([
            'q' => $this->search !== '' ? $this->search : null,
            'facility' => $this->facilityId !== 'all' ? $this->facilityId : null,
            'status' => $this->status !== 'all' ? $this->status : null,
            'per_page' => $this->perPage !== 15 ? $this->perPage : null,
        ], fn ($value) => $value !== null));

        $selectedReservation = $this->selectedReservationId
            ? $portalService->findReservationForResident($resident, $this->selectedReservationId)
            : null;

        $cancellingReservation = $this->cancellingReservationId
            ? $portalService->findReservationForResident($resident, $this->cancellingReservationId)
            : null;

        $ongoingReservation = $portalService->findOngoingReservationForResident($resident);

        return view('livewire.portal.resident-reservations', [
            'resident' => $resident,
            'reservations' => $data['reservations'],
            'metrics' => $data['metrics'],
            'facilities' => $data['facilities'],
            'reservableFacilities' => $data['reservableFacilities'],
            'selectedReservation' => $selectedReservation,
            'cancellingReservation' => $cancellingReservation,
            'feePreview' => $this->getFeePreview($reservationService),
            'ongoingReservation' => $ongoingReservation,
        ]);
    }
}
