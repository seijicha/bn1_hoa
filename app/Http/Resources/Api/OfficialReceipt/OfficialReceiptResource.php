<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\OfficialReceipt;

use App\Models\OfficialReceipt;
use App\Services\OfficialReceiptService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin OfficialReceipt
 */
class OfficialReceiptResource extends JsonResource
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
            'or_number' => $this->or_number,
            'payor_name' => $this->payor_name,
            'user_id' => $this->user_id,
            'user' => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
                'mobile_number' => $this->user->mobile_number,
            ] : null,
            'house_no' => $this->house_no,
            'street_name' => $this->street_name,
            'full_property_address' => $this->full_property_address,
            'category' => $this->category,
            'category_label' => $this->category_label,
            'facility_reservation_id' => $this->facility_reservation_id,
            'facility_reservation' => $this->facilityReservation ? [
                'id' => $this->facilityReservation->id,
                'reference_code' => $this->facilityReservation->reference_code,
                'event_title' => $this->facilityReservation->event_title,
                'facility_name' => $this->facilityReservation->facility?->name,
            ] : null,
            'amount' => (float) $this->amount,
            'formatted_amount' => $this->formatted_amount,
            'amount_in_words' => OfficialReceiptService::amountInWords((float) $this->amount),
            'payment_method' => $this->payment_method,
            'payment_method_label' => $this->payment_method_label,
            'reference_number' => $this->reference_number,
            'check_bank_name' => $this->check_bank_name,
            'payment_date' => $this->payment_date?->toDateString(),
            'formatted_payment_date' => $this->payment_date?->format('M d, Y'),
            'status' => $this->status,
            'status_label' => $this->status_label,
            'status_badge_variant' => $this->status_badge_variant,
            'void_reason' => $this->void_reason,
            'voided_at' => $this->voided_at?->toIso8601String(),
            'formatted_voided_at' => $this->voided_at?->format('M d, Y h:i A'),
            'voided_by' => $this->voidedBy ? [
                'id' => $this->voidedBy->id,
                'name' => $this->voidedBy->name,
            ] : null,
            'issued_by' => $this->issuedBy ? [
                'id' => $this->issuedBy->id,
                'name' => $this->issuedBy->name,
            ] : null,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
