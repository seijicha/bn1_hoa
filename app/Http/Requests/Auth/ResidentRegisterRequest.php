<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ResidentRegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
            'mobile_number' => ['nullable', 'string', 'max:25'],
            'house_no' => ['required', 'string', 'max:50'],
            'street_name' => ['required', 'string', 'max:150'],
            'residency_type' => ['required', 'string', 'in:homeowner,tenant,dependent'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:25'],
            'move_in_date' => ['nullable', 'date'],
            'proof_of_residency' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'username.unique' => 'This username is already taken by another resident.',
            'email.required' => 'A valid personal email address is required so we can send your verification updates, booking receipts, advisories, and password resets.',
            'email.email' => 'Please enter a valid personal email address.',
            'email.unique' => 'An account with this email address already exists in the system.',
            'password.confirmed' => 'The password confirmation does not match.',
            'proof_of_residency.max' => 'Proof of residency document must not exceed 5MB.',
        ];
    }
}
