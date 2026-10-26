<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Role;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoleRequest extends FormRequest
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
        $targetRole = $this->route('role');
        $targetRoleId = $targetRole instanceof Role ? $targetRole->id : $targetRole;

        return self::rulesFor($targetRoleId);
    }

    /** @return array<string, array<int, mixed>> */
    public static function rulesFor(int|string|null $targetRoleId): array
    {

        return [
            'name' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('roles', 'name')->ignore($targetRoleId)],
            'display_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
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
            'name.alpha_dash' => 'The role identifier slug may only contain letters, numbers, dashes, and underscores.',
            'name.unique' => 'A role with this identifier slug already exists.',
        ];
    }
}
