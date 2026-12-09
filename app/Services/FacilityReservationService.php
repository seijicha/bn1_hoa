<?php

declare(strict_types=1);

namespace App\Services;

use App\Mail\FacilityBookingReceiptMail;
use App\Models\Facility;
use App\Models\FacilityReservation;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class FacilityReservationService
{
    /**
     * Retrieve reservation calendar grid, paginated bookings, facilities, and KPI metrics.
     *
     * @param  array<string, mixed>  $filters
     * @return array{
     *     reservations: LengthAwarePaginator<FacilityReservation>,
     *     metrics: array<string, int>,
     *     facilities: Collection<int, Facility>,
     *     reservableFacilities: Collection<int, Facility>,
     *     calendarDays: list<array<string, mixed>>,
     *     currentMonthValue: string,
     *     currentMonthLabel: string
     * }
     */
    public function getManagementData(array $filters = []): array
    {
        $today = Carbon::now('Asia/Manila')->toDateString();

        $metrics = [
            'total' => FacilityReservation::count(),
            'upcoming' => FacilityReservation::whereIn('status', [
                FacilityReservation::STATUS_PENDING,
                FacilityReservation::STATUS_APPROVED,
            ])->whereDate('reservation_date', '>=', $today)->count(),
            'pending' => FacilityReservation::where('status', FacilityReservation::STATUS_PENDING)->count(),
            'approved' => FacilityReservation::where('status', FacilityReservation::STATUS_APPROVED)->count(),
        ];

        $facilities = Facility::orderBy('name')->get();
        $reservableFacilities = Facility::openForReservation()->orderBy('name')->get();

        $monthParam = isset($filters['month']) && preg_match('/^\d{4}-\d{2}$/', (string) $filters['month'])
            ? (string) $filters['month']
            : Carbon::now('Asia/Manila')->format('Y-m');

        $monthStart = Carbon::createFromFormat('Y-m-d', "{$monthParam}-01", 'Asia/Manila')->startOfMonth();
        $monthEnd = $monthStart->copy()->endOfMonth();

        $selectedFacilityId = (! empty($filters['facility_id']) && $filters['facility_id'] !== 'all')
            ? (int) $filters['facility_id']
            : null;
        $selectedFacility = $selectedFacilityId ? $facilities->firstWhere('id', $selectedFacilityId) : null;

        $calendarQuery = FacilityReservation::query()
            ->with('facility')
            ->whereBetween('reservation_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->whereNotIn('status', [FacilityReservation::STATUS_CANCELLED, FacilityReservation::STATUS_REJECTED])
            ->orderBy('start_time');

        if ($selectedFacilityId) {
            $calendarQuery->where('facility_id', $selectedFacilityId);
        }

        $monthReservations = $calendarQuery->get()->groupBy(fn (FacilityReservation $r) => $r->reservation_date->toDateString());

        $gridStart = $monthStart->copy()->startOfWeek(Carbon::SUNDAY);
        $gridEnd = $monthEnd->copy()->endOfWeek(Carbon::SATURDAY);
        $calendarDays = [];

        $cursor = $gridStart->copy();
        while ($cursor->lte($gridEnd)) {
            $dateStr = $cursor->toDateString();
            $dayItems = $monthReservations->get($dateStr, collect());
            $isFacilityOpenOnDay = $selectedFacility
                ? $this->isDateOpenForFacility($selectedFacility, $cursor)
                : true;

            $calendarDays[] = [
                'date' => $dateStr,
                'day' => (int) $cursor->format('j'),
                'is_current_month' => $cursor->month === $monthStart->month,
                'is_today' => $dateStr === $today,
                'is_facility_open' => $isFacilityOpenOnDay,
                'reservations_count' => $dayItems->count(),
                'reservations' => $dayItems->take(3)->map(fn (FacilityReservation $item) => [
                    'id' => $item->id,
                    'reference_code' => $item->reference_code,
                    'facility_name' => $item->facility?->name ?? 'Facility',
                    'event_title' => $item->event_title,
                    'time_range' => $item->formatted_time_range,
                    'status' => $item->status,
                    'status_badge_variant' => $item->status_badge_variant,
                ])->values()->all(),
                'more_count' => max(0, $dayItems->count() - 3),
            ];

            $cursor->addDay();
        }

        $query = FacilityReservation::query()->with(['facility', 'resident', 'reviewer']);

        if (! empty($filters['q'])) {
            $query->search((string) $filters['q']);
        }

        if ($selectedFacilityId) {
            $query->where('facility_id', $selectedFacilityId);
        }

        if (! empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['purpose']) && $filters['purpose'] !== 'all') {
            $query->where('purpose', (string) $filters['purpose']);
        }

        if (! empty($filters['payment_status']) && $filters['payment_status'] !== 'all') {
            $query->where('payment_status', (string) $filters['payment_status']);
        }

        if (! empty($filters['reservation_date'])) {
            $query->whereDate('reservation_date', (string) $filters['reservation_date']);
        }

        $perPage = (isset($filters['per_page']) && in_array((int) $filters['per_page'], [10, 15, 25, 50, 100], true))
            ? (int) $filters['per_page']
            : 15;

        $reservations = $query
            ->orderByDesc('reservation_date')
            ->orderBy('start_time')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return [
            'reservations' => $reservations,
            'metrics' => $metrics,
            'facilities' => $facilities,
            'reservableFacilities' => $reservableFacilities,
            'calendarDays' => $calendarDays,
            'currentMonthValue' => $monthStart->format('Y-m'),
            'currentMonthLabel' => $monthStart->format('F Y'),
        ];
    }

    /**
     * Check whether a specific calendar date is open according to a facility's date/day rules.
     */
    public function isDateOpenForFacility(Facility $facility, Carbon $date): bool
    {
        if (! $facility->is_open_for_reservation || $facility->status !== Facility::STATUS_OPEN) {
            return false;
        }

        $target = $date->copy()->startOfDay();
        $dateStr = $target->toDateString();

        if ($facility->available_from_date && $target->lt($facility->available_from_date->copy()->startOfDay())) {
            return false;
        }

        if ($facility->available_until_date && $target->gt($facility->available_until_date->copy()->startOfDay())) {
            return false;
        }

        if (in_array($dateStr, $facility->unavailable_dates_list, true)) {
            return false;
        }

        $dayKey = strtolower($target->format('D'));
        $allowedDays = is_array($facility->available_days) ? $facility->available_days : [];

        return empty($allowedDays) || in_array($dayKey, $allowedDays, true);
    }

    /**
     * Calculate duration in decimal hours between two H:i time strings.
     */
    public function calculateDurationHours(string $startTime, string $endTime): float
    {
        $start = Carbon::createFromFormat('H:i', substr($startTime, 0, 5));
        $end = Carbon::createFromFormat('H:i', substr($endTime, 0, 5));

        if (! $start || ! $end || $end->lte($start)) {
            return 0.0;
        }

        return round($start->diffInMinutes($end) / 60, 2);
    }

    /**
     * Compute fee breakdown based on the selected facility's rate configuration and booker classification.
     *
     * @return array{duration_hours: float, base_fee: float, lighting_fee: float, security_deposit: float, total_amount: float}
     */
    public function calculateFees(Facility $facility, string $bookerType, float $durationHours, bool $withLighting): array
    {
        if ($bookerType === FacilityReservation::BOOKER_HOA_OFFICIAL) {
            return [
                'duration_hours' => $durationHours,
                'base_fee' => 0.00,
                'lighting_fee' => 0.00,
                'security_deposit' => 0.00,
                'total_amount' => 0.00,
            ];
        }

        $isMember = $bookerType === FacilityReservation::BOOKER_RESIDENT;
        $unitRate = $isMember ? (float) $facility->member_rate : (float) $facility->non_member_rate;

        if ($isMember && $facility->rate_unit === Facility::RATE_FREE_RESIDENT) {
            $baseFee = 0.00;
        } elseif ($facility->rate_unit === Facility::RATE_PER_4_HOURS) {
            $blocks = max(1.0, ceil($durationHours / 4.0));
            $baseFee = round($unitRate * $blocks, 2);
        } elseif ($facility->rate_unit === Facility::RATE_PER_HOUR) {
            $baseFee = round($unitRate * max(1.0, $durationHours), 2);
        } else {
            $baseFee = round($unitRate, 2);
        }

        $lightingFee = $withLighting ? round((float) $facility->lighting_fee, 2) : 0.00;
        $securityDeposit = $baseFee > 0 || $lightingFee > 0 ? round((float) $facility->security_deposit, 2) : 0.00;
        $totalAmount = round($baseFee + $lightingFee + $securityDeposit, 2);

        return [
            'duration_hours' => $durationHours,
            'base_fee' => $baseFee,
            'lighting_fee' => $lightingFee,
            'security_deposit' => $securityDeposit,
            'total_amount' => $totalAmount,
        ];
    }

    /**
     * Determine whether an active reservation already overlaps the requested facility date and time slot.
     */
    public function hasScheduleConflict(
        int $facilityId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $ignoreId = null
    ): bool {
        $start = substr($startTime, 0, 5);
        $end = substr($endTime, 0, 5);

        $query = FacilityReservation::query()
            ->lockForUpdate()
            ->activeSchedule()
            ->where('facility_id', $facilityId)
            ->whereDate('reservation_date', $date)
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->exists();
    }

    /**
     * Evaluate live schedule availability and estimated resident fees for a public availability check.
     *
     * @return array{
     *     available: bool,
     *     message: string,
     *     booked_slots: list<string>,
     *     fees: ?array{duration_hours: float, base_fee: float, lighting_fee: float, security_deposit: float, total_amount: float}
     * }
     */
    public function checkPublicAvailability(
        Facility $facility,
        string $date,
        string $startTime,
        string $endTime,
        bool $withLighting = false
    ): array {
        $start = substr(trim($startTime), 0, 5);
        $end = substr(trim($endTime), 0, 5);

        $bookedSlots = [];
        try {
            $parsedDate = Carbon::parse($date)->toDateString();
            $bookedSlots = FacilityReservation::query()
                ->activeSchedule()
                ->where('facility_id', $facility->id)
                ->whereDate('reservation_date', $parsedDate)
                ->orderBy('start_time')
                ->get(['start_time', 'end_time'])
                ->map(fn (FacilityReservation $res): string => $res->formatted_time_range)
                ->values()
                ->all();
        } catch (\Throwable) {
            return [
                'available' => false,
                'message' => 'Please select a valid reservation date.',
                'booked_slots' => [],
                'fees' => null,
            ];
        }

        $today = Carbon::now('Asia/Manila')->startOfDay();
        $targetDate = Carbon::parse($parsedDate)->startOfDay();

        if ($targetDate->lt($today)) {
            return [
                'available' => false,
                'message' => 'Please choose today or a future date.',
                'booked_slots' => $bookedSlots,
                'fees' => null,
            ];
        }

        $durationHours = $this->calculateDurationHours($start, $end);
        if ($durationHours <= 0) {
            return [
                'available' => false,
                'message' => 'End time must be later than start time.',
                'booked_slots' => $bookedSlots,
                'fees' => null,
            ];
        }

        try {
            $this->validateFacilityAvailability($facility, $parsedDate, $start, $end);
        } catch (ValidationException $e) {
            $firstMessage = collect($e->errors())->flatten()->first() ?? 'This date and time is not available.';

            return [
                'available' => false,
                'message' => (string) $firstMessage,
                'booked_slots' => $bookedSlots,
                'fees' => null,
            ];
        }

        $hasOverlap = FacilityReservation::query()
            ->activeSchedule()
            ->where('facility_id', $facility->id)
            ->whereDate('reservation_date', $parsedDate)
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->exists();

        if ($hasOverlap) {
            return [
                'available' => false,
                'message' => "'{$facility->name}' already has a reservation overlapping this time window. Choose an open slot below.",
                'booked_slots' => $bookedSlots,
                'fees' => null,
            ];
        }

        $fees = $this->calculateFees(
            $facility,
            FacilityReservation::BOOKER_RESIDENT,
            $durationHours,
            $withLighting && (float) $facility->lighting_fee > 0
        );

        return [
            'available' => true,
            'message' => "'{$facility->name}' is available for your selected date and time.",
            'booked_slots' => $bookedSlots,
            'fees' => $fees,
        ];
    }

    /**
     * Build a day-by-day availability summary for a facility across a given month.
     *
     * @return array<string, array{disabled: bool, reason: ?string, has_bookings: bool}>
     */
    public function getMonthScheduleSummary(Facility $facility, int $year, int $month): array
    {
        $monthStart = Carbon::create($year, $month, 1, 0, 0, 0, 'Asia/Manila')->startOfDay();
        $monthEnd = $monthStart->copy()->endOfMonth()->startOfDay();
        $today = Carbon::now('Asia/Manila')->startOfDay();

        $reservationsByDate = FacilityReservation::query()
            ->activeSchedule()
            ->where('facility_id', $facility->id)
            ->whereBetween('reservation_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->orderBy('start_time')
            ->get(['reservation_date', 'start_time', 'end_time'])
            ->groupBy(fn (FacilityReservation $res): string => $res->reservation_date->toDateString())
            ->map(fn ($items) => $items->map(fn (FacilityReservation $res): array => [
                'start' => substr((string) $res->start_time, 0, 5),
                'end' => substr((string) $res->end_time, 0, 5),
            ])->values()->all())
            ->all();

        $isFacilityOpen = $facility->is_open_for_reservation && $facility->status === Facility::STATUS_OPEN;
        $allowedDays = is_array($facility->available_days) ? $facility->available_days : [];
        $blackoutDates = $facility->unavailable_dates_list;
        $openHour = (int) substr((string) $facility->opening_time, 0, 2);
        $closeHour = (int) substr((string) $facility->closing_time, 0, 2);
        $minHours = max(1, (int) $facility->min_booking_hours);

        $summary = [];
        for ($day = $monthStart->copy(); $day->lte($monthEnd); $day->addDay()) {
            $dateStr = $day->toDateString();
            $dayBookings = $reservationsByDate[$dateStr] ?? [];
            $hasBookings = count($dayBookings) > 0;

            if (! $isFacilityOpen) {
                $summary[$dateStr] = ['disabled' => true, 'reason' => 'closed', 'has_bookings' => $hasBookings];

                continue;
            }

            if ($day->lt($today)) {
                $summary[$dateStr] = ['disabled' => true, 'reason' => 'past', 'has_bookings' => $hasBookings];

                continue;
            }

            if ($facility->available_from_date && $day->lt($facility->available_from_date->copy()->startOfDay())) {
                $summary[$dateStr] = ['disabled' => true, 'reason' => 'closed', 'has_bookings' => $hasBookings];

                continue;
            }

            if ($facility->available_until_date && $day->gt($facility->available_until_date->copy()->startOfDay())) {
                $summary[$dateStr] = ['disabled' => true, 'reason' => 'closed', 'has_bookings' => $hasBookings];

                continue;
            }

            if (in_array($dateStr, $blackoutDates, true)) {
                $summary[$dateStr] = ['disabled' => true, 'reason' => 'blackout', 'has_bookings' => $hasBookings];

                continue;
            }

            $dayKey = strtolower($day->format('D'));
            if (! empty($allowedDays) && ! in_array($dayKey, $allowedDays, true)) {
                $summary[$dateStr] = ['disabled' => true, 'reason' => 'closed', 'has_bookings' => $hasBookings];

                continue;
            }

            $hasOpenWindow = false;
            for ($h = $openHour; $h <= $closeHour - $minHours; $h++) {
                $slotStart = sprintf('%02d:00', $h);
                $slotEnd = sprintf('%02d:00', $h + $minHours);
                if (! $this->rangesOverlapBookings($slotStart, $slotEnd, $dayBookings)) {
                    $hasOpenWindow = true;
                    break;
                }
            }

            $summary[$dateStr] = [
                'disabled' => ! $hasOpenWindow,
                'reason' => $hasOpenWindow ? null : 'fully_booked',
                'has_bookings' => $hasBookings,
            ];
        }

        return $summary;
    }

    /**
     * Build selectable start times, end times, and quick-pick blocks for a facility on a given date,
     * marking already-reserved or invalid slots as disabled.
     *
     * @return array{
     *     start_options: list<array{value: string, label: string, disabled: bool}>,
     *     end_options: list<array{value: string, label: string, disabled: bool}>,
     *     quick_slots: list<array{start: string, end: string, label: string, disabled: bool}>,
     *     first_available: ?array{start: string, end: string}
     * }
     */
    public function getTimeSlotOptions(Facility $facility, string $date, string $selectedStartTime): array
    {
        $openHour = (int) substr((string) $facility->opening_time, 0, 2);
        $closeHour = (int) substr((string) $facility->closing_time, 0, 2);
        $minHours = max(1, (int) $facility->min_booking_hours);
        $maxHours = max($minHours, (int) $facility->max_booking_hours);

        $parsedDate = null;
        try {
            $parsedDate = Carbon::parse($date)->startOfDay();
        } catch (\Throwable) {
            return [
                'start_options' => [],
                'end_options' => [],
                'quick_slots' => [],
                'first_available' => null,
            ];
        }

        $dateStr = $parsedDate->toDateString();
        $today = Carbon::now('Asia/Manila')->startOfDay();
        $allowedDays = is_array($facility->available_days) ? $facility->available_days : [];

        $dateUnavailable = ! $facility->is_open_for_reservation
            || $facility->status !== Facility::STATUS_OPEN
            || $parsedDate->lt($today)
            || ($facility->available_from_date && $parsedDate->lt($facility->available_from_date->copy()->startOfDay()))
            || ($facility->available_until_date && $parsedDate->gt($facility->available_until_date->copy()->startOfDay()))
            || in_array($dateStr, $facility->unavailable_dates_list, true)
            || (! empty($allowedDays) && ! in_array(strtolower($parsedDate->format('D')), $allowedDays, true));

        $bookings = FacilityReservation::query()
            ->activeSchedule()
            ->where('facility_id', $facility->id)
            ->whereDate('reservation_date', $dateStr)
            ->orderBy('start_time')
            ->get(['start_time', 'end_time'])
            ->map(fn (FacilityReservation $res): array => [
                'start' => substr((string) $res->start_time, 0, 5),
                'end' => substr((string) $res->end_time, 0, 5),
            ])
            ->values()
            ->all();

        $startOptions = [];
        $firstAvailable = null;

        for ($h = $openHour; $h <= $closeHour - $minHours; $h++) {
            $startVal = sprintf('%02d:00', $h);
            $labelTime = Carbon::createFromFormat('H:i', $startVal)->format('g:i A');
            $minEndVal = sprintf('%02d:00', $h + $minHours);

            $isBooked = $this->rangesOverlapBookings($startVal, $minEndVal, $bookings);
            $disabled = $dateUnavailable || $isBooked;

            if (! $disabled && $firstAvailable === null) {
                $defaultEndHour = min($closeHour, $h + min($maxHours, max(4, $minHours)));
                $defaultEnd = sprintf('%02d:00', $defaultEndHour);
                if ($this->rangesOverlapBookings($startVal, $defaultEnd, $bookings)) {
                    $defaultEnd = $minEndVal;
                }
                $firstAvailable = ['start' => $startVal, 'end' => $defaultEnd];
            }

            $startOptions[] = [
                'value' => $startVal,
                'label' => $isBooked ? "{$labelTime} (Reserved)" : $labelTime,
                'disabled' => $disabled,
            ];
        }

        $selectedStartHour = (int) substr($selectedStartTime, 0, 2);
        $endOptions = [];
        $minEndHour = max($openHour + $minHours, $selectedStartHour + $minHours);
        $maxEndHour = min($closeHour, $selectedStartHour + $maxHours);

        for ($h = $minEndHour; $h <= $maxEndHour; $h++) {
            $endVal = sprintf('%02d:00', $h);
            $labelTime = Carbon::createFromFormat('H:i', $endVal)->format('g:i A');
            $overlaps = $this->rangesOverlapBookings(substr($selectedStartTime, 0, 5), $endVal, $bookings);

            $endOptions[] = [
                'value' => $endVal,
                'label' => $overlaps ? "{$labelTime} (Reserved)" : $labelTime,
                'disabled' => $dateUnavailable || $overlaps,
            ];
        }

        $quickBlockHours = min($maxHours, max(4, $minHours));
        $quickCandidates = [6, 9, 13, 17];
        $quickSlots = [];

        foreach ($quickCandidates as $hour) {
            if ($hour < $openHour || ($hour + $minHours) > $closeHour) {
                continue;
            }

            $slotStart = sprintf('%02d:00', $hour);
            $slotEndHour = min($closeHour, $hour + $quickBlockHours);
            $slotEnd = sprintf('%02d:00', $slotEndHour);
            $overlaps = $this->rangesOverlapBookings($slotStart, $slotEnd, $bookings);

            $quickSlots[] = [
                'start' => $slotStart,
                'end' => $slotEnd,
                'label' => Carbon::createFromFormat('H:i', $slotStart)->format('g:i A'),
                'disabled' => $dateUnavailable || $overlaps,
            ];
        }

        return [
            'start_options' => $startOptions,
            'end_options' => $endOptions,
            'quick_slots' => $quickSlots,
            'first_available' => $firstAvailable,
        ];
    }

    /**
     * Check whether a candidate [start, end) window overlaps any booked [start, end) interval.
     *
     * @param  list<array{start: string, end: string}>  $bookings
     */
    private function rangesOverlapBookings(string $start, string $end, array $bookings): bool
    {
        foreach ($bookings as $booking) {
            if ($booking['start'] < $end && $booking['end'] > $start) {
                return true;
            }
        }

        return false;
    }

    /**
     * Validate that a requested date and time slot satisfies all availability rules of the facility.
     *
     * @throws ValidationException
     */
    public function validateFacilityAvailability(
        Facility $facility,
        string $date,
        string $startTime,
        string $endTime,
        string $fieldPrefix = ''
    ): void {
        if (! $facility->is_open_for_reservation || $facility->status !== Facility::STATUS_OPEN) {
            throw ValidationException::withMessages([
                $fieldPrefix.'facility_id' => "'{$facility->name}' is currently closed for reservations.",
            ]);
        }

        $targetDate = Carbon::parse($date)->startOfDay();
        $dateString = $targetDate->toDateString();

        if ($facility->available_from_date && $targetDate->lt($facility->available_from_date->copy()->startOfDay())) {
            throw ValidationException::withMessages([
                $fieldPrefix.'reservation_date' => "'{$facility->name}' is only open for reservation starting {$facility->available_from_date->format('M j, Y')}.",
            ]);
        }

        if ($facility->available_until_date && $targetDate->gt($facility->available_until_date->copy()->startOfDay())) {
            throw ValidationException::withMessages([
                $fieldPrefix.'reservation_date' => "'{$facility->name}' is only open for reservation until {$facility->available_until_date->format('M j, Y')}.",
            ]);
        }

        if (in_array($dateString, $facility->unavailable_dates_list, true)) {
            throw ValidationException::withMessages([
                $fieldPrefix.'reservation_date' => "{$targetDate->format('M j, Y')} is a blackout / unavailable date for '{$facility->name}'.",
            ]);
        }

        $dayKey = strtolower($targetDate->format('D'));
        $allowedDays = is_array($facility->available_days) ? $facility->available_days : [];
        if (! empty($allowedDays) && ! in_array($dayKey, $allowedDays, true)) {
            throw ValidationException::withMessages([
                $fieldPrefix.'reservation_date' => "'{$facility->name}' is not available on {$targetDate->format('l')}s ({$facility->formatted_available_days}).",
            ]);
        }

        $start = substr($startTime, 0, 5);
        $end = substr($endTime, 0, 5);
        $open = substr((string) $facility->opening_time, 0, 5);
        $close = substr((string) $facility->closing_time, 0, 5);

        if ($start < $open || $end > $close) {
            throw ValidationException::withMessages([
                $fieldPrefix.'start_time' => "Booking hours for '{$facility->name}' must be within {$facility->formatted_hours}.",
            ]);
        }

        $durationHours = $this->calculateDurationHours($start, $end);
        if ($durationHours < (float) $facility->min_booking_hours || $durationHours > (float) $facility->max_booking_hours) {
            throw ValidationException::withMessages([
                $fieldPrefix.'end_time' => "Booking duration for '{$facility->name}' must be between {$facility->min_booking_hours} and {$facility->max_booking_hours} hours.",
            ]);
        }
    }

    /**
     * Create a new facility reservation after verifying facility availability and schedule conflicts.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?int $actorId = null, string $fieldPrefix = ''): FacilityReservation
    {
        $actorId = $actorId ?? Auth::id();
        $facility = Facility::findOrFail((int) $data['facility_id']);

        $date = Carbon::parse((string) $data['reservation_date'])->toDateString();
        $startTime = substr((string) $data['start_time'], 0, 5);
        $endTime = substr((string) $data['end_time'], 0, 5);
        $status = (string) ($data['status'] ?? FacilityReservation::STATUS_PENDING);

        if (in_array($status, [FacilityReservation::STATUS_PENDING, FacilityReservation::STATUS_APPROVED], true)) {
            $this->validateFacilityAvailability($facility, $date, $startTime, $endTime, $fieldPrefix);

            if ($this->hasScheduleConflict($facility->id, $date, $startTime, $endTime)) {
                throw ValidationException::withMessages([
                    $fieldPrefix.'start_time' => "'{$facility->name}' is already reserved during the selected date and time window.",
                ]);
            }
        }

        if (empty($data['reference_code'])) {
            $year = Carbon::now('Asia/Manila')->format('Y');
            $latestId = (int) (FacilityReservation::max('id') ?? 0);
            $code = sprintf('RES-%s-%03d', $year, $latestId + 1);
            $counter = $latestId + 2;
            while (FacilityReservation::where('reference_code', $code)->exists()) {
                $code = sprintf('RES-%s-%03d', $year, $counter);
                $counter++;
            }
            $data['reference_code'] = $code;
        }

        $durationHours = $this->calculateDurationHours($startTime, $endTime);
        $bookerType = (string) ($data['booker_type'] ?? FacilityReservation::BOOKER_RESIDENT);
        $withLighting = (bool) ($data['with_lighting'] ?? false);
        $attendeesCount = isset($data['attendees_count']) && $data['attendees_count'] !== ''
            ? (int) $data['attendees_count']
            : 10;
        $fees = $this->calculateFees($facility, $bookerType, $durationHours, $withLighting);

        $payload = array_replace($data, $fees, [
            'reservation_date' => $date,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'attendees_count' => $attendeesCount,
            'with_lighting' => $withLighting,
            'status' => $status,
            'payment_status' => $bookerType === FacilityReservation::BOOKER_HOA_OFFICIAL
                ? FacilityReservation::PAYMENT_WAIVED
                : ($data['payment_status'] ?? FacilityReservation::PAYMENT_UNPAID),
            'created_by' => $actorId,
        ]);

        if (in_array($status, [FacilityReservation::STATUS_APPROVED, FacilityReservation::STATUS_REJECTED], true)) {
            $payload['reviewed_by'] = $actorId;
            $payload['reviewed_at'] = now();
        }

        $reservation = FacilityReservation::create($payload);
        $reservation->load(['facility', 'resident', 'reviewer']);

        AuditLogger::log(
            action: 'facility_reservation.create',
            description: "Scheduled reservation '{$reservation->event_title}' [{$reservation->reference_code}] at {$facility->name}.",
            module: 'Facilities',
            auditable: $reservation,
            newValues: $reservation->only([
                'reference_code', 'facility_id', 'booked_by_name', 'event_title',
                'reservation_date', 'start_time', 'end_time', 'total_amount',
                'payment_status', 'status',
            ]),
        );

        $this->notifyOnReservationCreated($reservation);

        return $reservation;
    }

    /**
     * Update an existing facility reservation.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(FacilityReservation $reservation, array $data, ?int $actorId = null, string $fieldPrefix = ''): FacilityReservation
    {
        $actorId = $actorId ?? Auth::id();
        $oldValues = $reservation->only([
            'facility_id', 'booked_by_name', 'event_title', 'reservation_date',
            'start_time', 'end_time', 'total_amount', 'payment_status', 'status',
        ]);

        $facilityId = (int) ($data['facility_id'] ?? $reservation->facility_id);
        $facility = Facility::findOrFail($facilityId);

        $date = Carbon::parse((string) ($data['reservation_date'] ?? $reservation->reservation_date->toDateString()))->toDateString();
        $startTime = substr((string) ($data['start_time'] ?? $reservation->start_time), 0, 5);
        $endTime = substr((string) ($data['end_time'] ?? $reservation->end_time), 0, 5);
        $status = (string) ($data['status'] ?? $reservation->status);

        if (in_array($status, [FacilityReservation::STATUS_PENDING, FacilityReservation::STATUS_APPROVED], true)) {
            $this->validateFacilityAvailability($facility, $date, $startTime, $endTime, $fieldPrefix);

            if ($this->hasScheduleConflict($facility->id, $date, $startTime, $endTime, $reservation->id)) {
                throw ValidationException::withMessages([
                    $fieldPrefix.'start_time' => "'{$facility->name}' is already reserved during the selected date and time window.",
                ]);
            }
        }

        $durationHours = $this->calculateDurationHours($startTime, $endTime);
        $bookerType = (string) ($data['booker_type'] ?? $reservation->booker_type);
        $withLighting = (bool) ($data['with_lighting'] ?? $reservation->with_lighting);
        $fees = $this->calculateFees($facility, $bookerType, $durationHours, $withLighting);

        if (array_key_exists('attendees_count', $data) && ($data['attendees_count'] === null || $data['attendees_count'] === '')) {
            unset($data['attendees_count']);
        }

        $payload = array_replace($data, $fees, [
            'facility_id' => $facility->id,
            'reservation_date' => $date,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'with_lighting' => $withLighting,
            'status' => $status,
        ]);

        if ($status !== $reservation->status && in_array($status, [FacilityReservation::STATUS_APPROVED, FacilityReservation::STATUS_REJECTED], true)) {
            $payload['reviewed_by'] = $actorId;
            $payload['reviewed_at'] = now();
        }

        $reservation->update($payload);
        $reservation->load(['facility', 'resident', 'reviewer']);

        AuditLogger::log(
            action: 'facility_reservation.update',
            description: "Updated reservation '{$reservation->event_title}' [{$reservation->reference_code}].",
            module: 'Facilities',
            auditable: $reservation,
            oldValues: $oldValues,
            newValues: $reservation->only(array_keys($oldValues)),
        );

        $this->notifyOnStatusChanged($reservation, (string) ($oldValues['status'] ?? ''), $status);

        return $reservation;
    }

    /**
     * Transition reservation status (approve, reject, complete, cancel) and optional payment status.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function setStatus(
        FacilityReservation $reservation,
        string $status,
        array $attributes = [],
        ?int $actorId = null,
        string $fieldPrefix = ''
    ): FacilityReservation {
        $actorId = $actorId ?? Auth::id();
        $oldValues = $reservation->only(['status', 'payment_status', 'or_number', 'rejection_reason']);

        if (in_array($status, [FacilityReservation::STATUS_PENDING, FacilityReservation::STATUS_APPROVED], true)) {
            $facility = $reservation->facility ?? Facility::findOrFail($reservation->facility_id);
            $date = $reservation->reservation_date->toDateString();

            if ($this->hasScheduleConflict($facility->id, $date, $reservation->start_time, $reservation->end_time, $reservation->id)) {
                throw ValidationException::withMessages([
                    $fieldPrefix.'status' => "Cannot approve '{$reservation->reference_code}' because another reservation overlaps its time slot.",
                ]);
            }
        }

        $updates = ['status' => $status];

        if (isset($attributes['payment_status'])) {
            $updates['payment_status'] = $attributes['payment_status'];
        }

        if (array_key_exists('or_number', $attributes)) {
            $updates['or_number'] = $attributes['or_number'];
        }

        if (array_key_exists('rejection_reason', $attributes)) {
            $updates['rejection_reason'] = $attributes['rejection_reason'];
        }

        if (in_array($status, [FacilityReservation::STATUS_APPROVED, FacilityReservation::STATUS_REJECTED], true)) {
            $updates['reviewed_by'] = $actorId;
            $updates['reviewed_at'] = now();
        }

        $reservation->update($updates);
        $reservation->load(['facility', 'resident', 'reviewer']);

        AuditLogger::log(
            action: 'facility_reservation.set_status',
            description: "Updated reservation '{$reservation->reference_code}' status to {$status}.",
            module: 'Facilities',
            auditable: $reservation,
            oldValues: $oldValues,
            newValues: $reservation->only(['status', 'payment_status', 'or_number', 'rejection_reason']),
        );

        $this->notifyOnStatusChanged($reservation, (string) ($oldValues['status'] ?? ''), $status);

        return $reservation;
    }

    /**
     * Queue booking confirmation to the resident and a new-booking alert to the HOA admin inbox.
     */
    protected function notifyOnReservationCreated(FacilityReservation $reservation): void
    {
        $residentEmail = $reservation->resident?->email;
        if (is_string($residentEmail) && filter_var($residentEmail, FILTER_VALIDATE_EMAIL)) {
            Mail::to($residentEmail)->queue(new FacilityBookingReceiptMail(
                reservation: $reservation,
                event: FacilityBookingReceiptMail::EVENT_BOOKING,
            ));
        }

        $adminEmail = config('mail.from.address');
        if (is_string($adminEmail) && filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            Mail::to($adminEmail)->queue(new FacilityBookingReceiptMail(
                reservation: $reservation,
                event: FacilityBookingReceiptMail::EVENT_ADMIN_NEW_BOOKING,
            ));
        }
    }

    /**
     * Queue a status update email to the resident when an admin approves, cancels, or declines a reservation.
     */
    protected function notifyOnStatusChanged(FacilityReservation $reservation, string $previousStatus, string $newStatus): void
    {
        if ($previousStatus === $newStatus) {
            return;
        }

        $event = match ($newStatus) {
            FacilityReservation::STATUS_APPROVED => FacilityBookingReceiptMail::EVENT_APPROVED,
            FacilityReservation::STATUS_CANCELLED => FacilityBookingReceiptMail::EVENT_CANCELLED,
            FacilityReservation::STATUS_REJECTED => FacilityBookingReceiptMail::EVENT_REJECTED,
            default => null,
        };

        if ($event === null) {
            return;
        }

        $residentEmail = $reservation->resident?->email;
        if (is_string($residentEmail) && filter_var($residentEmail, FILTER_VALIDATE_EMAIL)) {
            Mail::to($residentEmail)->queue(new FacilityBookingReceiptMail(
                reservation: $reservation,
                event: $event,
            ));
        }
    }

    /**
     * Permanently delete a facility reservation.
     */
    public function delete(FacilityReservation $reservation): bool
    {
        $oldValues = $reservation->only([
            'reference_code', 'facility_id', 'booked_by_name', 'event_title',
            'reservation_date', 'start_time', 'end_time', 'status',
        ]);
        $code = $reservation->reference_code;
        $title = $reservation->event_title;
        $deleted = (bool) $reservation->delete();

        AuditLogger::log(
            action: 'facility_reservation.delete',
            description: "Deleted facility reservation '{$title}' [{$code}].",
            module: 'Facilities',
            auditable: $reservation,
            oldValues: $oldValues,
        );

        return $deleted;
    }
}
