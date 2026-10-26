@props([
    'step' => 1,
    'icon' => 'check-circle',
    'title' => '',
    'description' => '',
    'variant' => 'default',
])

@php
    $isDark = $variant === 'inverted' || $variant === 'dark';
    $iconWrapperClasses = $isDark
        ? 'size-14 rounded-xl bg-white/10 text-white flex items-center justify-center mb-4'
        : 'size-14 rounded-xl bg-primary-light text-primary flex items-center justify-center mb-4';
    $stepTagClasses = $isDark ? 'text-white/90' : 'text-primary';
    $titleClasses = $isDark ? 'text-white' : 'text-slate-800';
    $descClasses = $isDark ? 'text-white/90' : 'text-slate-600';
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col items-center text-center p-4']) }} data-step-card>
    <div class="{{ $iconWrapperClasses }}" data-step-icon>
        <x-ui.icon :name="$icon" :size="28" :stroke-width="1.75" />
    </div>
    <span class="inline-block text-xs font-bold uppercase tracking-wider mb-2 {{ $stepTagClasses }}">{{ is_numeric($step) ? 'Step ' . $step : $step }}</span>
    <h3 class="text-base sm:text-lg font-semibold leading-snug text-balance m-0 mb-2 {{ $titleClasses }}">{!! $title !!}</h3>
    <p class="text-sm leading-relaxed m-0 max-w-sm {{ $descClasses }}">
        {{ $description ?: $slot }}
    </p>
</div>
