@props([
    'type' => 'info', // success, danger, warning, info
    'title' => null,
    'dismissible' => true,
])

@php
    $icons = [
        'success' => 'check-circle',
        'danger' => 'x-circle',
        'warning' => 'alert-triangle',
        'info' => 'info',
    ];

    $typeClasses = match ($type) {
        'success' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
        'danger' => 'bg-red-50 text-red-800 border border-red-200',
        'warning' => 'bg-amber-50 text-amber-800 border border-amber-200',
        default => 'bg-blue-50 text-blue-800 border border-blue-200',
    };
@endphp

<div {{ $attributes->merge(['class' => 'relative flex items-center gap-3 p-3.5 rounded-xl shadow-xs text-xs font-medium ' . $typeClasses, 'role' => 'alert']) }} data-alert>
    <div class="shrink-0 inline-flex items-center justify-center">
        <x-ui.icon :name="$icons[$type] ?? 'info'" :size="18" />
    </div>
    <div class="flex-1 min-w-0 leading-normal">
        @if ($title)
            <div class="font-bold text-sm mb-0.5">{{ $title }}</div>
        @endif
        <div>{{ $slot }}</div>
    </div>
    @if ($dismissible)
        <button type="button" class="shrink-0 inline-flex items-center justify-center bg-transparent border-0 cursor-pointer opacity-60 hover:opacity-100 p-1 text-current transition duration-150 rounded-md leading-none" data-alert-dismiss onclick="$(this).closest('[data-alert]').fadeOut(200);" aria-label="Close">
            <x-ui.icon name="x" :size="16" />
        </button>
    @endif
</div>
