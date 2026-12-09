<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Http\Requests\Api\Facility\StoreFacilityRequest;
use App\Http\Requests\Api\Facility\UpdateFacilityAvailabilityRequest;
use App\Models\Facility;
use Livewire\Form;

class FacilityForm extends Form
{
    /** @var array<string, mixed> */
    public array $fields = [
        'name' => '',
        'category' => Facility::CATEGORY_COURT,
        'location' => '',
        'description' => '',
        'capacity_seated' => 50,
        'capacity_standing' => 100,
        'amenities' => '',
        'rules' => '',
        'member_rate' => 300.00,
        'non_member_rate' => 500.00,
        'rate_unit' => Facility::RATE_PER_HOUR,
        'lighting_fee' => 0.00,
        'security_deposit' => 0.00,
        'status' => Facility::STATUS_OPEN,
        'is_open_for_reservation' => true,
        'available_from_date' => '',
        'available_until_date' => '',
        'opening_time' => '06:00',
        'closing_time' => '22:00',
        'available_days' => ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'],
        'unavailable_dates' => '',
        'availability_notes' => '',
        'min_booking_hours' => 2,
        'max_booking_hours' => 8,
        'advance_lead_days' => 3,
    ];

    public function loadFacility(?Facility $facility = null): void
    {
        $this->reset();

        if ($facility) {
            $this->fields = array_replace($this->fields, $facility->only(array_keys($this->fields)));
            $this->fields['available_from_date'] = $facility->available_from_date?->format('Y-m-d') ?? '';
            $this->fields['available_until_date'] = $facility->available_until_date?->format('Y-m-d') ?? '';
            $this->fields['opening_time'] = substr((string) $facility->opening_time, 0, 5);
            $this->fields['closing_time'] = substr((string) $facility->closing_time, 0, 5);
            $this->fields['available_days'] = is_array($facility->available_days) ? $facility->available_days : [];
            $this->fields['description'] = $facility->description ?? '';
            $this->fields['amenities'] = $facility->amenities ?? '';
            $this->fields['rules'] = $facility->rules ?? '';
            $this->fields['unavailable_dates'] = $facility->unavailable_dates ?? '';
            $this->fields['availability_notes'] = $facility->availability_notes ?? '';
        }
    }

    /** @return array<string, mixed> */
    public function validatedFields(): array
    {
        $this->fields['non_member_rate'] = $this->fields['member_rate'] ?? 0.00;

        return $this->runValidation((new StoreFacilityRequest)->rules());
    }

    /** @return array<string, mixed> */
    public function validatedAvailabilityFields(): array
    {
        return $this->runValidation((new UpdateFacilityAvailabilityRequest)->rules());
    }

    /**
     * @param  array<string, mixed>  $sourceRules
     * @return array<string, mixed>
     */
    private function runValidation(array $sourceRules): array
    {
        $rules = [];

        foreach ($sourceRules as $field => $rule) {
            $mappedRule = array_map(function (mixed $item) {
                if (! is_string($item)) {
                    return $item;
                }

                return match ($item) {
                    'after:opening_time' => 'after:fields.opening_time',
                    'gte:min_booking_hours' => 'gte:fields.min_booking_hours',
                    'after_or_equal:available_from_date' => 'after_or_equal:fields.available_from_date',
                    default => $item,
                };
            }, is_array($rule) ? $rule : [$rule]);

            $rules['fields.'.$field] = $mappedRule;

            if (($this->fields[$field] ?? null) === '' && in_array('nullable', $mappedRule, true)) {
                $this->fields[$field] = null;
            }
        }

        return $this->validate($rules)['fields'];
    }
}
