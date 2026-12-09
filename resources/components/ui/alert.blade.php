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
        'success' => 'bg-emerald-50 text-emerald-800 border border-emerald-200/90',
        'danger' => 'bg-red-50 text-red-800 border border-red-200/90',
        'warning' => 'bg-amber-50 text-amber-800 border border-amber-200/90',
        default => 'bg-blue-50 text-blue-800 border border-blue-200/90',
    };
@endphp

<div x-data="{ open: true }" x-show="open" {{ $attributes->merge(['class' => 'relative flex items-center gap-3 p-4 rounded-xl text-sm font-medium shadow-xs ' . $typeClasses, 'role' => 'alert']) }} data-alert>
    <div class="shrink-0 inline-flex items-center justify-center">
        <x-ui.icon :name="$icons[$type] ?? 'info'" :size="18" />
    </div>
    <div class="flex-1 min-w-0 leading-normal">
        @if ($title)
            <div class="font-bold text-sm mb-0.5 tracking-tight">{{ $title }}</div>
        @endif
        <div>{{ $slot }}</div>
    </div>
    @if ($dismissible)
        <button type="button"
            class="shrink-0 inline-flex items-center justify-center bg-transparent border-0 cursor-pointer size-8 opacity-80 hover:opacity-100 hover:bg-black/5 active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current p-1 text-current transition-all duration-150 rounded-lg leading-none"
            data-alert-dismiss x-on:click="open = false" aria-label="Dismiss alert">
            <x-ui.icon name="x" :size="16" />
        </button>
    @endif
</div>