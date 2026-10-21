<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Advisory;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdvisoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermissionTo('governance.advisories') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'category' => ['sometimes', 'required', 'string', 'in:emergency,security,maintenance,events,general'],
            'summary' => ['sometimes', 'required', 'string', 'max:1000'],
            'content' => ['sometimes', 'required', 'string'],
            'affected_areas' => ['sometimes', 'required', 'string', 'max:255'],
            'issuing_office' => ['sometimes', 'required', 'string', 'max:255'],
            'schedule_details' => ['nullable', 'string', 'max:255'],
            'is_pinned' => ['nullable', 'boolean'],
            'is_urgent' => ['nullable', 'boolean'],
            'status' => ['sometimes', 'required', 'string', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
        ];
    }
}
