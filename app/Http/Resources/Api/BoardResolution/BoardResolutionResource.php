<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\BoardResolution;

use App\Models\BoardResolution;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BoardResolution
 */
class BoardResolutionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'resolution_number' => $this->resolution_number,
            'title' => $this->title,
            'slug' => $this->slug,
            'series_year' => $this->series_year,
            'category' => $this->category,
            'category_label' => $this->category_label,
            'summary' => $this->summary,
            'content' => $this->content,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'meeting_type' => $this->meeting_type,
            'meeting_type_label' => $this->meeting_type_label,
            'voting_result' => $this->voting_result,
            'signatories' => $this->signatories,
            'adopted_at' => $this->adopted_at?->toDateString(),
            'formatted_adopted_at' => $this->adopted_at ? $this->adopted_at->format('F d, Y') : 'Not Yet Adopted',
            'effective_date' => $this->effective_date?->toDateString(),
            'formatted_effective_date' => $this->effective_date ? $this->effective_date->format('F d, Y') : 'Immediate',
            'attachment_path' => $this->attachment_path,
            'author' => $this->author ? [
                'id' => $this->author->id,
                'name' => $this->author->name,
                'role' => $this->author->role,
            ] : null,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
