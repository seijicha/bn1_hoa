<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\User;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class UserResource extends JsonResource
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
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'mobile_number' => $this->mobile_number,
            'role' => $this->role,
            'role_label' => $this->roleLabel(),
            'is_active' => (bool) $this->is_active,
            'is_verified' => ! is_null($this->email_verified_at),
            'email_verified_at' => $this->email_verified_at?->toISOString(),
            'house_no' => $this->house_no,
            'street_name' => $this->street_name,
            'full_address' => $this->formattedAddress(),
            'residency_type' => $this->residency_type,
            'residency_type_label' => $this->residencyTypeLabel(),
            'emergency_contact_name' => $this->emergency_contact_name,
            'emergency_contact_phone' => $this->emergency_contact_phone,
            'move_in_date' => $this->move_in_date?->format('Y-m-d'),
            'last_login_at' => $this->last_login_at?->toISOString(),
            'last_login_ip' => $this->last_login_ip,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
