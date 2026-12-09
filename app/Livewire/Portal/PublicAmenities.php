<?php

declare(strict_types=1);

namespace App\Livewire\Portal;

use App\Models\Facility;
use App\Services\FacilityReservationService;
use App\Services\ResidentPortalService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class PublicAmenities extends Component
{
    public string $selectedFacilityId = '';

    public string $reservationDate = '';

    public string $startTime = '09:00';

    public string $endTime = '13:00';

    public bool $withLighting = false;

    public int $calendarYear = 2026;

    public int $calendarMonth = 1;

    public function mount(FacilityReservationService $reservationService): void
    {
        $firstFacility = Facility::query()
            ->openForReservation()
            ->orderBy('name')
            ->first()
            ?? Facility::query()->orderBy('name')->first();

        $this->selectedFacilityId = $firstFacility ? (string) $firstFacility->id : '';

        $leadDays = max(3, (int) ($firstFacility?->advance_lead_days ?? 3));
        $defaultDate = Carbon::now('Asia/Manila')->addDays($leadDays);
        $this->reservationDate = $defaultDate->toDateString();
        $this->calendarYear = $defaultDate->year;
        $this->calendarMonth = $defaultDate->month;

        if ($firstFacility) {
            $this->snapToFirstAvailableSlot($firstFacility, $reservationService);
        }
    }

    public function selectFacility(int $facilityId, FacilityReservationService $reservationService): void
    {
        $facility = Facility::find($facilityId);
        if (! $facility) {
            return;
        }

        $this->selectedFacilityId = (string) $facility->id;
        if ((float) $facility->lighting_fee <= 0) {
            $this->withLighting = false;
        }

        $this->snapToFirstAvailableSlot($facility, $reservationService);
        $this->dispatch('public-amenities-scroll-checker');
    }

    public function updatedSelectedFacilityId(string $value, FacilityReservationService $reservationService): void
    {
        $facility = is_numeric($value) ? Facility::find((int) $value) : null;
        if (! $facility) {
            return;
        }

        if ((float) $facility->lighting_fee <= 0) {
            $this->withLighting = false;
        }

        $this->snapToFirstAvailableSlot($facility, $reservationService);
    }

    public function selectDate(string $date, FacilityReservationService $reservationService): void
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) !== 1) {
            return;
        }

        $parsed = Carbon::parse($date, 'Asia/Manila');
        $facility = is_numeric($this->selectedFacilityId)
            ? Facility::find((int) $this->selectedFacilityId)
            : null;

        if ($facility) {
            $monthSummary = $reservationService->getMonthScheduleSummary($facility, $parsed->year, $parsed->month);
            if (($monthSummary[$date]['disabled'] ?? false) === true) {
                return;
            }
        }

        $this->reservationDate = $date;
        $this->calendarYear = $parsed->year;
        $this->calendarMonth = $parsed->month;

        if ($facility) {
            $this->snapToFirstAvailableSlot($facility, $reservationService);
        }
    }

    public function updatedReservationDate(string $value, FacilityReservationService $reservationService): void
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1) {
            return;
        }

        $parsed = Carbon::parse($value, 'Asia/Manila');
        $this->calendarYear = $parsed->year;
        $this->calendarMonth = $parsed->month;

        $facility = is_numeric($this->selectedFacilityId)
            ? Facility::find((int) $this->selectedFacilityId)
            : null;

        if ($facility) {
            $this->snapToFirstAvailableSlot($facility, $reservationService);
        }
    }

    public function updatedStartTime(string $value, FacilityReservationService $reservationService): void
    {
        $facility = is_numeric($this->selectedFacilityId)
            ? Facility::find((int) $this->selectedFacilityId)
            : null;

        if (! $facility || $this->reservationDate === '') {
            return;
        }

        $slotData = $reservationService->getTimeSlotOptions($facility, $this->reservationDate, $value);
        $validEnds = array_values(array_filter(
            $slotData['end_options'],
            static fn (array $opt): bool => ! $opt['disabled']
        ));

        $currentEndValid = collect($validEnds)->contains(fn (array $opt): bool => $opt['value'] === $this->endTime);
        if (! $currentEndValid && count($validEnds) > 0) {
            $this->endTime = $validEnds[0]['value'];
        }
    }

    public function previousMonth(): void
    {
        $current = Carbon::create($this->calendarYear, $this->calendarMonth, 1, 0, 0, 0, 'Asia/Manila');
        $todayMonth = Carbon::now('Asia/Manila')->startOfMonth();

        if ($current->lte($todayMonth)) {
            return;
        }

        $prev = $current->subMonth();
        $this->calendarYear = $prev->year;
        $this->calendarMonth = $prev->month;
    }

    public function nextMonth(): void
    {
        $next = Carbon::create($this->calendarYear, $this->calendarMonth, 1, 0, 0, 0, 'Asia/Manila')->addMonth();
        $this->calendarYear = $next->year;
        $this->calendarMonth = $next->month;
    }

    public function applyQuickSlot(string $startTime, string $endTime): void
    {
        $this->startTime = substr($startTime, 0, 5);
        $this->endTime = substr($endTime, 0, 5);
    }

    private function snapToFirstAvailableSlot(Facility $facility, FacilityReservationService $reservationService): void
    {
        if ($this->reservationDate === '') {
            return;
        }

        $slotData = $reservationService->getTimeSlotOptions($facility, $this->reservationDate, $this->startTime);

        $currentStartValid = collect($slotData['start_options'])
            ->contains(fn (array $opt): bool => $opt['value'] === $this->startTime && ! $opt['disabled']);
        $currentEndValid = collect($slotData['end_options'])
            ->contains(fn (array $opt): bool => $opt['value'] === $this->endTime && ! $opt['disabled']);

        if ((! $currentStartValid || ! $currentEndValid) && $slotData['first_available'] !== null) {
            $this->startTime = $slotData['first_available']['start'];
            $this->endTime = $slotData['first_available']['end'];
        }
    }

    /**
     * Build a 7-column calendar grid for the active month.
     *
     * @param  array<string, array{disabled: bool, reason: ?string, has_bookings: bool}>  $monthSummary
     * @return list<list<?array{date: string, day: int, is_today: bool, is_selected: bool, disabled: bool, reason: ?string, has_bookings: bool}>>
     */
    private function buildCalendarWeeks(array $monthSummary): array
    {
        $monthStart = Carbon::create($this->calendarYear, $this->calendarMonth, 1, 0, 0, 0, 'Asia/Manila');
        $todayStr = Carbon::now('Asia/Manila')->toDateString();
        $daysInMonth = $monthStart->daysInMonth;
        $startWeekday = $monthStart->dayOfWeek; // 0 (Sun) - 6 (Sat)

        $cells = array_fill(0, $startWeekday, null);

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dateStr = sprintf('%04d-%02d-%02d', $this->calendarYear, $this->calendarMonth, $day);
            $meta = $monthSummary[$dateStr] ?? ['disabled' => false, 'reason' => null, 'has_bookings' => false];

            $cells[] = [
                'date' => $dateStr,
                'day' => $day,
                'is_today' => $dateStr === $todayStr,
                'is_selected' => $dateStr === $this->reservationDate,
                'disabled' => $meta['disabled'],
                'reason' => $meta['reason'],
                'has_bookings' => $meta['has_bookings'],
            ];
        }

        while (count($cells) % 7 !== 0) {
            $cells[] = null;
        }

        return array_chunk($cells, 7);
    }

    public function render(FacilityReservationService $reservationService, ResidentPortalService $portalService): View
    {
        $facilities = Facility::query()
            ->orderBy('name')
            ->get();

        $selectedFacility = $facilities->firstWhere('id', (int) $this->selectedFacilityId)
            ?? $facilities->first();

        if ($selectedFacility && $this->selectedFacilityId === '') {
            $this->selectedFacilityId = (string) $selectedFacility->id;
        }

        $availability = null;
        $monthSummary = [];
        $slotData = [
            'start_options' => [],
            'end_options' => [],
            'quick_slots' => [],
            'first_available' => null,
        ];

        if ($selectedFacility) {
            $monthSummary = $reservationService->getMonthScheduleSummary(
                $selectedFacility,
                $this->calendarYear,
                $this->calendarMonth
            );

            if ($this->reservationDate !== '') {
                $slotData = $reservationService->getTimeSlotOptions(
                    $selectedFacility,
                    $this->reservationDate,
                    $this->startTime
                );

                $availability = $reservationService->checkPublicAvailability(
                    $selectedFacility,
                    $this->reservationDate,
                    $this->startTime,
                    $this->endTime,
                    $this->withLighting
                );
            }
        }

        $bookingUrl = $selectedFacility
            ? route('portal.reservations.index', [
                'book' => 1,
                'facility' => $selectedFacility->id,
                'date' => $this->reservationDate,
                'start' => $this->startTime,
                'end' => $this->endTime,
                'lighting' => $this->withLighting ? 1 : 0,
            ])
            : route('portal.reservations.index');

        $activeMonth = Carbon::create($this->calendarYear, $this->calendarMonth, 1, 0, 0, 0, 'Asia/Manila');
        $todayMonth = Carbon::now('Asia/Manila')->startOfMonth();

        $user = Auth::user();
        $ongoingReservation = ($user && $user->isResident())
            ? $portalService->findOngoingReservationForResident($user)
            : null;

        return view('livewire.portal.public-amenities', [
            'facilities' => $facilities,
            'selectedFacility' => $selectedFacility,
            'availability' => $availability,
            'bookingUrl' => $bookingUrl,
            'ongoingReservation' => $ongoingReservation,
            'calendarWeeks' => $this->buildCalendarWeeks($monthSummary),
            'calendarMonthLabel' => $activeMonth->format('F Y'),
            'canGoPrevMonth' => $activeMonth->gt($todayMonth),
            'formattedSelectedDate' => $this->reservationDate !== ''
                ? Carbon::parse($this->reservationDate, 'Asia/Manila')->format('M j, Y (D)')
                : 'Select a date',
            'startTimeOptions' => $slotData['start_options'],
            'endTimeOptions' => $slotData['end_options'],
            'quickSlots' => $slotData['quick_slots'],
        ]);
    }
}
