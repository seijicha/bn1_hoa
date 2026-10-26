<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\User;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $targetUser = $this->route('user');
        $targetUserId = $targetUser instanceof User ? $targetUser->id : $targetUser;

        return self::rulesFor($targetUserId);
    }

    /** @return array<string, array<int, mixed>> */
    public static function rulesFor(int|string|null $targetUserId): array
    {

        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($targetUserId)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($targetUserId)],
            'mobile_number' => ['nullable', 'string', 'max:25', 'regex:/^(09|\+639)\d{9}$/'],
            'role' => ['required', 'string', Rule::in([User::ROLE_ADMIN, User::ROLE_STAFF, User::ROLE_GUARD, User::ROLE_RESIDENT])],
            'residency_type' => ['nullable', 'string', Rule::in(['homeowner', 'tenant', 'dependent'])],
            'house_no' => ['nullable', 'string', 'max:50'],
            'street_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:25'],
            'move_in_date' => ['nullable', 'date'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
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
        ];
    }
}
