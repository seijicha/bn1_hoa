@props([
    'title' => null,
    'variant' => 'subtle', // subtle, primary, warning, success, danger, info
    'icon' => null,
])

@php
    $variantClasses = match ($variant) {
        'primary' => 'bg-primary-light text-primary border-primary',
        'warning' => 'bg-amber-50 text-amber-900 border-amber-200',
        'success' => 'bg-emerald-50 text-emerald-900 border-emerald-200',
        'danger' => 'bg-red-50 text-red-900 border-red-200',
        'info' => 'bg-blue-50 text-blue-900 border-blue-200',
        default => 'bg-slate-50 text-slate-600 border-slate-200',
    };
@endphp

<div {{ $attributes->merge(['class' => 'flex gap-3 p-4 md:px-5 md:py-4 rounded-xl text-sm leading-relaxed my-4 border ' . $variantClasses]) }} data-notice-box>
    @if ($icon)
        <div class="shrink-0 flex items-start pt-0.5">
            <x-ui.icon :name="$icon" :size="20" />
        </div>
    @endif
    <div class="flex-1">
        @if ($title)
            <div class="font-bold mb-1 text-slate-800">{{ $title }}</div>
        @endif
        <div>
            {{ $slot }}
        </div>
    </div>
</div>
