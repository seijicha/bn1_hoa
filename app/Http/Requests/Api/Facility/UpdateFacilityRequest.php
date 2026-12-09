<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Facility;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFacilityRequest extends FormRequest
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
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'category' => ['sometimes', 'required', 'string', 'in:court,hall,clubhouse,park,pool,other'],
            'location' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string', 'max:2000'],
            'capacity_seated' => ['sometimes', 'required', 'integer', 'min:1', 'max:5000'],
            'capacity_standing' => ['sometimes', 'required', 'integer', 'min:1', 'max:5000'],
            'amenities' => ['nullable', 'string', 'max:3000'],
            'rules' => ['nullable', 'string', 'max:3000'],
            'member_rate' => ['sometimes', 'required', 'numeric', 'min:0', 'max:999999.99'],
            'non_member_rate' => ['sometimes', 'required', 'numeric', 'min:0', 'max:999999.99'],
            'rate_unit' => ['sometimes', 'required', 'string', 'in:per_4_hours,per_hour,flat_rate,free_resident'],
            'lighting_fee' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'security_deposit' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'is_open_for_reservation' => ['nullable', 'boolean'],
            'status' => ['sometimes', 'required', 'string', 'in:open,maintenance,closed'],
            'opening_time' => ['sometimes', 'required', 'date_format:H:i'],
            'closing_time' => ['sometimes', 'required', 'date_format:H:i', 'after:opening_time'],
            'min_booking_hours' => ['sometimes', 'required', 'integer', 'min:1', 'max:24'],
            'max_booking_hours' => ['sometimes', 'required', 'integer', 'min:1', 'max:24', 'gte:min_booking_hours'],
            'advance_lead_days' => ['sometimes', 'required', 'integer', 'min:0', 'max:90'],
            'available_from_date' => ['nullable', 'date'],
            'available_until_date' => ['nullable', 'date', 'after_or_equal:available_from_date'],
            'available_days' => ['sometimes', 'required', 'array', 'min:1'],
            'available_days.*' => ['string', 'in:mon,tue,wed,thu,fri,sat,sun'],
            'unavailable_dates' => ['nullable', 'string', 'max:2000'],
            'availability_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
