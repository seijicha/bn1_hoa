<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Facility;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFacilityAvailabilityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermissionTo('facilities.manage') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'is_open_for_reservation' => ['required', 'boolean'],
            'status' => ['required', 'string', 'in:open,maintenance,closed'],
            'opening_time' => ['required', 'date_format:H:i'],
            'closing_time' => ['required', 'date_format:H:i', 'after:opening_time'],
            'min_booking_hours' => ['required', 'integer', 'min:1', 'max:24'],
            'max_booking_hours' => ['required', 'integer', 'min:1', 'max:24', 'gte:min_booking_hours'],
            'advance_lead_days' => ['required', 'integer', 'min:0', 'max:90'],
            'available_from_date' => ['nullable', 'date'],
            'available_until_date' => ['nullable', 'date', 'after_or_equal:available_from_date'],
            'available_days' => ['required', 'array', 'min:1'],
            'available_days.*' => ['string', 'in:mon,tue,wed,thu,fri,sat,sun'],
            'unavailable_dates' => ['nullable', 'string', 'max:2000'],
            'availability_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
