<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\BoardResolution;

use App\Models\BoardResolution;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBoardResolutionRequest extends FormRequest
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
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var BoardResolution|string|int|null $resolution */
        $resolution = $this->route('resolution') ?? $this->route('board_resolution');
        $resolutionId = $resolution instanceof BoardResolution ? $resolution->id : $resolution;

        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'resolution_number' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('board_resolutions', 'resolution_number')->ignore($resolutionId),
            ],
            'series_year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'category' => ['sometimes', 'required', 'string', 'in:policy,finance,administrative,infrastructure,special'],
            'summary' => ['sometimes', 'required', 'string', 'max:1000'],
            'content' => ['sometimes', 'required', 'string'],
            'status' => ['sometimes', 'required', 'string', 'in:draft,approved,repealed,archived'],
            'meeting_type' => ['sometimes', 'required', 'string', 'in:regular_board,special_board,general_assembly'],
            'voting_result' => ['nullable', 'string', 'max:100'],
            'signatories' => ['nullable', 'string', 'max:500'],
            'adopted_at' => ['nullable', 'date'],
            'effective_date' => ['nullable', 'date'],
            'attachment_path' => ['nullable', 'string', 'max:255'],
        ];
    }
}
