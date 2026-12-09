<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Reservation;

use Illuminate\Foundation\Http\FormRequest;

class SetFacilityReservationStatusRequest extends FormRequest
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
            'status' => ['required', 'string', 'in:pending,approved,completed,cancelled,rejected'],
            'payment_status' => ['nullable', 'string', 'in:unpaid,partial,paid,waived,refunded'],
            'or_number' => ['nullable', 'string', 'max:100'],
            'rejection_reason' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
