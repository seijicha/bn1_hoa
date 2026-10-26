<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Http\Requests\Api\User\StoreUserRequest;
use App\Http\Requests\Api\User\UpdateUserRequest;
use App\Models\User;
use Livewire\Form;

class UserForm extends Form
{
    /** @var array<string, mixed> */
    public array $fields = [
        'name' => '', 'username' => '', 'email' => '', 'mobile_number' => '',
        'role' => 'resident', 'residency_type' => '', 'house_no' => '', 'street_name' => '',
        'emergency_contact_name' => '', 'emergency_contact_phone' => '', 'move_in_date' => '',
        'password' => '', 'password_confirmation' => '', 'is_active' => true,
    ];

    public function loadUser(?User $user = null): void
    {
        $this->reset();
        if ($user) {
            $this->fields = array_replace($this->fields, $user->only(array_diff(array_keys($this->fields), ['password', 'password_confirmation'])));
            $this->fields['move_in_date'] = $user->move_in_date?->format('Y-m-d') ?? '';
        }
    }

    /** @return array<string, mixed> */
    public function validatedFields(?User $user = null): array
    {
        $request = $user ? new UpdateUserRequest : new StoreUserRequest;
        $rules = $user ? UpdateUserRequest::rulesFor($user->id) : $request->rules();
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
