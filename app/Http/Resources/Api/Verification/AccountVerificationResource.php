<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Verification;

use App\Models\AccountVerification;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AccountVerification
 */
class AccountVerificationResource extends JsonResource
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
            'user_id' => $this->user_id,
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'status_badge_variant' => $this->statusBadgeVariant(),
            'document_type' => $this->document_type,
            'document_type_label' => $this->documentTypeLabel(),
            'document_path' => $this->document_path,
            'has_document' => ! empty($this->document_path),
            'admin_notes' => $this->admin_notes,
            'rejection_reason' => $this->rejection_reason,
            'reviewed_by' => $this->reviewed_by,
            'reviewer_name' => $this->reviewer?->name,
            'reviewed_at' => $this->reviewed_at?->toISOString(),
            'formatted_reviewed_at' => $this->reviewed_at?->format('M d, Y h:i A'),
            'submitted_at' => $this->submitted_at?->toISOString(),
            'formatted_submitted_at' => $this->submitted_at?->format('M d, Y h:i A'),
            'applicant' => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'username' => $this->user->username,
                'email' => $this->user->email,
                'mobile_number' => $this->user->mobile_number,
                'house_no' => $this->user->house_no,
                'street_name' => $this->user->street_name,
                'full_address' => $this->user->formattedAddress(),
                'residency_type' => $this->user->residency_type,
                'residency_type_label' => $this->user->residencyTypeLabel(),
                'emergency_contact_name' => $this->user->emergency_contact_name,
                'emergency_contact_phone' => $this->user->emergency_contact_phone,
                'move_in_date' => $this->user->move_in_date?->format('Y-m-d'),
                'is_active' => (bool) $this->user->is_active,
            ] : null,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
