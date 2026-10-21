<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\BoardResolution;

use Illuminate\Foundation\Http\FormRequest;

class StoreBoardResolutionRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'resolution_number' => ['nullable', 'string', 'max:50', 'unique:board_resolutions,resolution_number'],
            'series_year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'category' => ['required', 'string', 'in:policy,finance,administrative,infrastructure,special'],
            'summary' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'status' => ['required', 'string', 'in:draft,approved,repealed,archived'],
            'meeting_type' => ['required', 'string', 'in:regular_board,special_board,general_assembly'],
            'voting_result' => ['nullable', 'string', 'max:100'],
            'signatories' => ['nullable', 'string', 'max:500'],
            'adopted_at' => ['nullable', 'date'],
            'effective_date' => ['nullable', 'date'],
            'attachment_path' => ['nullable', 'string', 'max:255'],
        ];
    }
}
