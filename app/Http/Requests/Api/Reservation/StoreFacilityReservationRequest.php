<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Reservation;

use Illuminate\Foundation\Http\FormRequest;

class StoreFacilityReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermissionTo('facilities.calendar') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'facility_id' => ['required', 'integer', 'exists:facilities,id'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'booker_type' => ['required', 'string', 'in:resident,non_member,hoa_official'],
            'booked_by_name' => ['required', 'string', 'max:255'],
            'booked_by_phone' => ['required', 'string', 'max:50'],
            'house_no' => ['nullable', 'string', 'max:100'],
            'street_name' => ['nullable', 'string', 'max:150'],
            'event_title' => ['required', 'string', 'max:255'],
            'purpose' => ['required', 'string', 'in:sports,assembly,private_event,community_program,other'],
            'reservation_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'attendees_count' => ['required', 'integer', 'min:1', 'max:5000'],
            'with_lighting' => ['nullable', 'boolean'],
            'payment_status' => ['required', 'string', 'in:unpaid,partial,paid,waived,refunded'],
            'or_number' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'string', 'in:pending,approved,completed,cancelled,rejected'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'rejection_reason' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
