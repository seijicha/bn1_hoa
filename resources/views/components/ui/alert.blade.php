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

<div {{ $attributes->merge(['class' => 'relative flex items-start gap-3 p-4 rounded-xl shadow-sm mb-4 text-sm ' . $typeClasses, 'role' => 'alert']) }} data-alert>
    <div class="shrink-0 leading-none pt-0.5">
        <x-ui.icon :name="$icons[$type] ?? 'info'" :size="20" />
    </div>
    <div class="flex-1">
        @if ($title)
            <div class="font-bold mb-0.5">{{ $title }}</div>
        @endif
        <div>{{ $slot }}</div>
    </div>
    @if ($dismissible)
        <button type="button" class="bg-transparent border-0 cursor-pointer opacity-70 hover:opacity-100 p-1 leading-none text-current transition duration-150" data-alert-dismiss onclick="$(this).closest('[data-alert]').fadeOut(200);" aria-label="Close">
            <x-ui.icon name="x" :size="16" />
        </button>
    @endif
</div>
