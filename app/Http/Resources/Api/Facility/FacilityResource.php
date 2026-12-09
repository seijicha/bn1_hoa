<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Facility;

use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Facility
 */
class FacilityResource extends JsonResource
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
            'code' => $this->code,
            'name' => $this->name,
            'slug' => $this->slug,
            'category' => $this->category,
            'category_label' => $this->category_label,
            'location' => $this->location,
            'description' => $this->description,
            'capacity_seated' => (int) $this->capacity_seated,
            'capacity_standing' => (int) $this->capacity_standing,
            'amenities' => $this->amenities,
            'amenities_list' => $this->amenities_list,
            'rules' => $this->rules,
            'rules_list' => $this->rules_list,
            'member_rate' => (float) $this->member_rate,
            'non_member_rate' => (float) $this->non_member_rate,
            'rate_unit' => $this->rate_unit,
            'rate_unit_label' => $this->rate_unit_label,
            'lighting_fee' => (float) $this->lighting_fee,
            'security_deposit' => (float) $this->security_deposit,
            'is_open_for_reservation' => (bool) $this->is_open_for_reservation,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'status_badge_variant' => $this->status_badge_variant,
            'opening_time' => $this->opening_time,
            'closing_time' => $this->closing_time,
            'formatted_hours' => $this->formatted_hours,
            'min_booking_hours' => (int) $this->min_booking_hours,
            'max_booking_hours' => (int) $this->max_booking_hours,
            'advance_lead_days' => (int) $this->advance_lead_days,
            'available_from_date' => $this->available_from_date?->toDateString(),
            'available_until_date' => $this->available_until_date?->toDateString(),
            'formatted_date_window' => $this->formatted_date_window,
            'available_days' => $this->available_days ?? [],
            'formatted_available_days' => $this->formatted_available_days,
            'unavailable_dates' => $this->unavailable_dates,
            'unavailable_dates_list' => $this->unavailable_dates_list,
            'availability_notes' => $this->availability_notes,
            'creator' => $this->creator ? [
                'id' => $this->creator->id,
                'name' => $this->creator->name,
                'role' => $this->creator->role,
            ] : null,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
