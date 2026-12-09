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
    $disabledClass = $disabled ? 'cursor-not-allowed opacity-60 pointer-events-none' : 'cursor-pointer';
    $modelName = array_values($attributes->whereStartsWith('wire:model')->getAttributes())[0] ?? null;
    $fieldName = $name ?? $modelName;
    $inputId = $attributes->get('id', $fieldName ?? 'toggle-'.Illuminate\Support\Str::uuid());
    $hasError = $error || ($fieldName && $errors->has($fieldName));
    $messageId = $inputId.($hasError ? '-error' : '-helper');
    $describedBy = trim(($attributes->get('aria-describedby') ?? '').' '.(($hasError || $helper) ? $messageId : ''));
@endphp

<div class="inline-flex flex-col items-start gap-1.5">
    <label
        class="group/toggle inline-flex min-h-8 items-center gap-3 select-none {{ $disabledClass }} has-disabled:cursor-not-allowed has-disabled:opacity-60"
        data-toggle>
        <div class="relative inline-flex items-center">
            <input type="checkbox" role="switch" id="{{ $inputId }}" name="{{ $name }}" value="{{ $value }}" @required($required) @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif @if ($hasError) data-invalid="true" aria-invalid="true" @endif {{ $checked ? 'checked' : '' }} {{ $disabled ? 'disabled' : '' }} {{ $attributes->except(['id', 'aria-describedby'])->merge(['class' => 'sr-only peer']) }} data-toggle-input />
            <div
                class="w-11 h-6 bg-slate-300/80 rounded-full peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-checked:bg-primary peer-disabled:cursor-not-allowed peer-disabled:opacity-60 transition-colors duration-200 relative">
                <span
                    class="absolute top-0.5 left-0.5 bg-white w-5 h-5 rounded-full transition-transform duration-200 ease-out shadow-xs ring-1 ring-black/5 group-has-checked/toggle:translate-x-5 block"></span>
            </div>
        </div>
        @if ($label || $slot->isNotEmpty())
            <span class="text-sm text-slate-700 font-medium peer-disabled:text-slate-400">{{ $label ?? $slot }}</span>
        @endif
    </label>
    @if ($hasError)
        <span id="{{ $messageId }}" class="text-xs text-red-700 font-medium" data-toggle-error>{{ $error ?? $errors->first($fieldName) }}</span>
    @elseif ($helper)
        <span id="{{ $messageId }}" class="text-xs text-slate-600">{{ $helper }}</span>
    @endif
</div>
