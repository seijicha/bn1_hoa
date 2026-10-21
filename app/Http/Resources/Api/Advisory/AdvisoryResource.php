<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Advisory;

use App\Models\Advisory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Advisory
 */
class AdvisoryResource extends JsonResource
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
            'reference_code' => $this->reference_code,
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => $this->category,
            'category_type' => $this->category_type,
            'category_label' => $this->category_label,
            'summary' => $this->summary,
            'content' => $this->content,
            'affected_areas' => $this->affected_areas,
            'issuing_office' => $this->issuing_office,
            'schedule_details' => $this->schedule_details,
            'is_pinned' => (bool) $this->is_pinned,
            'is_urgent' => (bool) $this->is_urgent,
            'status' => $this->status,
            'published_at' => $this->published_at?->toISOString(),
            'formatted_date' => $this->formatted_date,
            'expires_at' => $this->expires_at?->toISOString(),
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
