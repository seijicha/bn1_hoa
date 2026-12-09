<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Http\Requests\Api\Reservation\StoreFacilityReservationRequest;
use App\Models\Facility;
use App\Models\FacilityReservation;
use Carbon\Carbon;
use Livewire\Form;

class FacilityReservationForm extends Form
{
    /** @var array<string, mixed> */
    public array $fields = [
        'facility_id' => '',
        'user_id' => '',
        'booker_type' => FacilityReservation::BOOKER_RESIDENT,
        'booked_by_name' => '',
        'booked_by_phone' => '',
        'house_no' => '',
        'street_name' => '',
        'event_title' => '',
        'purpose' => FacilityReservation::PURPOSE_SPORTS,
        'reservation_date' => '',
        'start_time' => '08:00',
        'end_time' => '12:00',
        'attendees_count' => 25,
        'with_lighting' => false,
        'payment_status' => FacilityReservation::PAYMENT_UNPAID,
        'or_number' => '',
        'status' => FacilityReservation::STATUS_PENDING,
        'notes' => '',
        'rejection_reason' => '',
    ];

    public function loadReservation(?FacilityReservation $reservation = null, ?int $defaultFacilityId = null, ?string $defaultDate = null): void
    {
        $this->reset();

        $this->fields['reservation_date'] = $defaultDate ?: Carbon::now('Asia/Manila')->addDays(3)->toDateString();

        if ($defaultFacilityId) {
            $this->fields['facility_id'] = (string) $defaultFacilityId;
        } else {
            $firstFacility = Facility::openForReservation()->orderBy('name')->first() ?? Facility::orderBy('name')->first();
            if ($firstFacility) {
                $this->fields['facility_id'] = (string) $firstFacility->id;
                $this->fields['start_time'] = substr((string) $firstFacility->opening_time, 0, 5);
                $minHours = max(1, (int) $firstFacility->min_booking_hours);
                $this->fields['end_time'] = Carbon::createFromFormat('H:i', $this->fields['start_time'])
                    ?->addHours($minHours)
                    ->format('H:i') ?? '12:00';
            }
        }

        if ($reservation) {
            $this->fields = array_replace($this->fields, $reservation->only(array_keys($this->fields)));
            $this->fields['facility_id'] = (string) $reservation->facility_id;
            $this->fields['user_id'] = $reservation->user_id ? (string) $reservation->user_id : '';
            $this->fields['reservation_date'] = $reservation->reservation_date?->format('Y-m-d') ?? '';
            $this->fields['start_time'] = substr((string) $reservation->start_time, 0, 5);
            $this->fields['end_time'] = substr((string) $reservation->end_time, 0, 5);
            $this->fields['house_no'] = $reservation->house_no ?? '';
            $this->fields['street_name'] = $reservation->street_name ?? '';
            $this->fields['or_number'] = $reservation->or_number ?? '';
            $this->fields['notes'] = $reservation->notes ?? '';
            $this->fields['rejection_reason'] = $reservation->rejection_reason ?? '';
        }
    }

    /** @return array<string, mixed> */
    public function validatedFields(): array
    {
        $rules = [];
        foreach ((new StoreFacilityReservationRequest)->rules() as $field => $rule) {
            $mappedRule = array_map(function (mixed $item) {
                if (! is_string($item)) {
                    return $item;
                }

                return match ($item) {
                    'after:start_time' => 'after:fields.start_time',
                    default => $item,
                };
            }, is_array($rule) ? $rule : [$rule]);

            $rules['fields.'.$field] = $mappedRule;

            if (($this->fields[$field] ?? null) === '' && in_array('nullable', $mappedRule, true)) {
                $this->fields[$field] = null;
            }
        }

        $validated = $this->validate($rules)['fields'];
        $validated['facility_id'] = (int) $validated['facility_id'];
        $validated['user_id'] = ! empty($validated['user_id']) ? (int) $validated['user_id'] : null;

        return $validated;
    }
}
