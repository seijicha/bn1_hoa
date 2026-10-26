<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Http\Requests\Api\Advisory\StoreAdvisoryRequest;
use App\Models\Advisory;
use Carbon\Carbon;
use Livewire\Form;

class AdvisoryForm extends Form
{
    /** @var array<string, mixed> */
    public array $fields = [
        'title' => '', 'category' => 'general', 'status' => 'published',
        'summary' => '', 'content' => '', 'affected_areas' => 'General Community',
        'issuing_office' => 'HOA Administration Office', 'schedule_details' => '',
        'is_pinned' => false, 'is_urgent' => false, 'published_at' => '', 'expires_at' => '',
    ];

    public function loadAdvisory(?Advisory $advisory = null): void
    {
        $this->reset();
        if ($advisory) {
            $this->fields = array_replace($this->fields, $advisory->only(array_keys($this->fields)));
            $this->fields['content'] = $advisory->plain_content;
            foreach (['published_at', 'expires_at'] as $field) {
                $this->fields[$field] = $advisory->{$field}?->timezone('Asia/Manila')->format('Y-m-d\TH:i') ?? '';
            }
        }
    }

    /** @return array<string, mixed> */
    public function validatedFields(): array
    {
        $rules = [];
        foreach ((new StoreAdvisoryRequest)->rules() as $field => $rule) {
            $rules['fields.'.$field] = $rule;
            if (($this->fields[$field] ?? null) === '' && in_array('nullable', $rule, true)) {
                $this->fields[$field] = null;
            }
        }
        $fields = $this->validate($rules)['fields'];
        foreach (['published_at', 'expires_at'] as $field) {
            $fields[$field] = $fields[$field] ? Carbon::parse($fields[$field], 'Asia/Manila')->utc() : null;
        }

        return $fields;
    }
}
