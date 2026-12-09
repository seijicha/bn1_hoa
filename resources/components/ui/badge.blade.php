@props([
    'variant' => 'primary', // primary, secondary, pending, approved, rejected, active, resolved, under-review, outline
    'dot' => false,
    'icon' => null,
    'size' => 'md',
])

@php
    $variantClasses = match ($variant) {
        'warning', 'pending' => 'bg-amber-50 text-amber-800 border border-amber-200/90',
        'success', 'approved', 'active', 'resolved', 'completed' => 'bg-emerald-50 text-emerald-800 border border-emerald-200/90',
        'danger', 'rejected', 'expired', 'revoked', 'dismissed', 'cancelled' => 'bg-red-50 text-red-800 border border-red-200/90',
        'info', 'under-review' => 'bg-blue-50 text-blue-800 border border-blue-200/90',
        'neutral', 'draft', 'inactive' => 'bg-slate-100 text-slate-700 border border-slate-200',
        'secondary' => 'bg-secondary-light text-secondary border border-secondary/20',
        'outline' => 'bg-transparent border border-slate-300 text-slate-700',
        default => 'bg-primary-light text-primary border border-primary/20',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 text-xs font-semibold leading-none rounded-full capitalize whitespace-nowrap '.($size === 'sm' ? 'px-2 py-0.5 ' : 'px-2.5 py-1 ').$variantClasses]) }} data-badge>
    @if ($dot)
        <span class="w-1.5 h-1.5 rounded-full inline-block bg-current shrink-0" data-badge-dot></span>
    @endif
    @if ($icon)
        <x-ui.icon :name="$icon" :size="12" />
    @endif
    {{ $slot }}
</span>
