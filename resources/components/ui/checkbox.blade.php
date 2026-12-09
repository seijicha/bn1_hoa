@props([
    'label' => null,
    'name' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
    'required' => false,
    'error' => null,
    'helper' => null,
])

@php
    $modelName = array_values($attributes->whereStartsWith('wire:model')->getAttributes())[0] ?? null;
    $fieldName = $name ?? $modelName;
    $inputId = $attributes->get('id', $fieldName ?? 'checkbox-'.Illuminate\Support\Str::uuid());
    $hasError = $error || ($fieldName && $errors->has($fieldName));
    $messageId = $inputId.($hasError ? '-error' : '-helper');
    $describedBy = trim(($attributes->get('aria-describedby') ?? '').' '.(($hasError || $helper) ? $messageId : ''));
@endphp

<div class="inline-flex flex-col items-start gap-1.5">
    <label class="inline-flex min-h-8 items-center gap-2.5 cursor-pointer text-sm font-medium text-slate-700 select-none has-disabled:cursor-not-allowed has-disabled:opacity-60" data-checkbox>
        <input
            type="checkbox"
            name="{{ $name }}"
            value="{{ $value }}"
            id="{{ $inputId }}"
            @required($required)
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @if ($hasError) data-invalid="true" aria-invalid="true" @endif
            {{ $checked ? 'checked' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            {{ $attributes->except(['id', 'aria-describedby'])->merge(['class' => 'size-4 shrink-0 rounded cursor-pointer accent-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed']) }}
            data-checkbox-input
        />
        @if ($label || $slot->isNotEmpty())
            <span>{{ $label ?? $slot }}</span>
        @endif
    </label>
    @if ($hasError)
        <span id="{{ $messageId }}" class="text-xs text-red-700 font-medium" data-checkbox-error>{{ $error ?? $errors->first($fieldName) }}</span>
    @elseif ($helper)
        <span id="{{ $messageId }}" class="text-xs text-slate-600">{{ $helper }}</span>
    @endif
</div>
