<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\BoardResolution;

use Illuminate\Foundation\Http\FormRequest;

class SetStatusBoardResolutionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermissionTo('governance.resolutions') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:draft,approved,repealed,archived'],
        ];
    }
}
