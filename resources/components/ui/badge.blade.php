@props([
    'variant' => 'primary', // primary, secondary, pending, approved, rejected, active, resolved, under-review, outline
    'dot' => false,
    'icon' => null,
])

@php
    $variantClasses = match ($variant) {
        'pending' => 'bg-amber-50 text-amber-800 border border-amber-200',
        'approved', 'active', 'resolved', 'completed' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
        'rejected', 'expired', 'revoked', 'dismissed', 'cancelled' => 'bg-red-50 text-red-800 border border-red-200',
        'under-review', 'draft' => 'bg-blue-50 text-blue-800 border border-blue-200',
        'secondary' => 'bg-primary-light text-primary',
        'outline' => 'bg-transparent border border-slate-300 text-slate-700',
        default => 'bg-primary-light text-primary',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold leading-none rounded-full capitalize whitespace-nowrap ' . $variantClasses]) }} data-badge>
    @if ($dot)
        <span class="w-1.5 h-1.5 rounded-full inline-block bg-current" data-badge-dot></span>
    @endif
    @if ($icon)
        <x-ui.icon :name="$icon" :size="12" />
    @endif
    {{ $slot }}
</span>
