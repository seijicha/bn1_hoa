<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Reservation;

use App\Models\FacilityReservation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin FacilityReservation
 */
class FacilityReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference_code' => $this->reference_code,
            'facility_id' => (int) $this->facility_id,
            'facility' => $this->facility ? [
                'id' => $this->facility->id,
                'code' => $this->facility->code,
                'name' => $this->facility->name,
                'category' => $this->facility->category,
                'category_label' => $this->facility->category_label,
                'location' => $this->facility->location,
            ] : null,
            'user_id' => $this->user_id,
            'booker_type' => $this->booker_type,
            'booker_type_label' => $this->booker_type_label,
            'booked_by_name' => $this->booked_by_name,
            'booked_by_phone' => $this->booked_by_phone,
            'house_no' => $this->house_no,
            'street_name' => $this->street_name,
            'formatted_address' => $this->formatted_address,
            'event_title' => $this->event_title,
            'purpose' => $this->purpose,
            'purpose_label' => $this->purpose_label,
            'reservation_date' => $this->reservation_date?->toDateString(),
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'formatted_time_range' => $this->formatted_time_range,
            'formatted_schedule' => $this->formatted_schedule,
            'duration_hours' => (float) $this->duration_hours,
            'attendees_count' => (int) $this->attendees_count,
            'with_lighting' => (bool) $this->with_lighting,
            'base_fee' => (float) $this->base_fee,
            'lighting_fee' => (float) $this->lighting_fee,
            'security_deposit' => (float) $this->security_deposit,
            'total_amount' => (float) $this->total_amount,
            'payment_status' => $this->payment_status,
            'payment_status_label' => $this->payment_status_label,
            'payment_badge_variant' => $this->payment_badge_variant,
            'or_number' => $this->or_number,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'status_badge_variant' => $this->status_badge_variant,
            'notes' => $this->notes,
            'rejection_reason' => $this->rejection_reason,
            'reviewer' => $this->reviewer ? [
                'id' => $this->reviewer->id,
                'name' => $this->reviewer->name,
            ] : null,
            'reviewed_at' => $this->reviewed_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
