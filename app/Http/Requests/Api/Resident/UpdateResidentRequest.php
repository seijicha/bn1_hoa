<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Resident;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateResidentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermissionTo('residents.directory') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $targetResident = $this->route('resident') ?? $this->route('user');
        $targetResidentId = $targetResident instanceof User ? $targetResident->id : $targetResident;

        return self::rulesFor($targetResidentId);
    }

    /** @return array<string, array<int, mixed>> */
    public static function rulesFor(int|string|null $targetResidentId): array
    {

        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($targetResidentId)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($targetResidentId)],
            'mobile_number' => ['nullable', 'string', 'max:25', 'regex:/^(09|\+639)\d{9}$/'],
            'residency_type' => ['required', 'string', Rule::in(['homeowner', 'tenant', 'dependent'])],
            'house_no' => ['required', 'string', 'max:50'],
            'street_name' => ['required', 'string', 'max:150'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:25'],
            'move_in_date' => ['nullable', 'date'],
            'password' => ['nullable', 'string', 'min:8'],
            'is_active' => ['nullable', 'boolean'],
            'is_verified' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'mobile_number.regex' => 'The mobile number must be a valid Philippine number (e.g. 09171234567 or +639171234567).',
            'username.alpha_dash' => 'The username may only contain letters, numbers, dashes, and underscores.',
            'house_no.required' => 'The house or block/lot number is required.',
            'street_name.required' => 'The street name is required.',
        ];
    }
}
