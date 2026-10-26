<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Http\Requests\Api\Resident\StoreResidentRequest;
use App\Http\Requests\Api\Resident\UpdateResidentRequest;
use App\Models\User;
use Livewire\Form;

class ResidentForm extends Form
{
    /** @var array<string, mixed> */
    public array $fields = [
        'name' => '', 'username' => '', 'email' => '', 'mobile_number' => '',
        'residency_type' => 'homeowner', 'house_no' => '', 'street_name' => '',
        'emergency_contact_name' => '', 'emergency_contact_phone' => '', 'move_in_date' => '',
        'password' => '', 'password_confirmation' => '', 'is_active' => true, 'is_verified' => true,
    ];

    public function loadResident(?User $resident = null): void
    {
        $this->reset();
        if ($resident) {
            $this->fields = array_replace($this->fields, $resident->only(array_diff(array_keys($this->fields), ['password', 'password_confirmation', 'is_verified'])));
            $this->fields['move_in_date'] = $resident->move_in_date?->format('Y-m-d') ?? '';
            $this->fields['is_verified'] = $resident->email_verified_at !== null;
        }
    }

    /** @return array<string, mixed> */
    public function validatedFields(?User $resident = null): array
    {
        $request = $resident ? new UpdateResidentRequest : new StoreResidentRequest;
        $rules = $resident ? UpdateResidentRequest::rulesFor($resident->id) : $request->rules();
        $prefixedRules = [];
        foreach ($rules as $name => $rule) {
            $prefixedRules['fields.'.$name] = $rule;
            if (($this->fields[$name] ?? null) === '' && in_array('nullable', $rule, true)) {
                $this->fields[$name] = null;
            }
        }
        $messages = [];
        foreach ($request->messages() as $key => $message) {
            $messages['fields.'.$key] = $message;
        }

        return $this->validate($prefixedRules, $messages)['fields'];
    }
}
