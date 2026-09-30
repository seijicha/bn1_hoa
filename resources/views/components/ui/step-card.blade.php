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
        ? 'w-16 h-16 rounded-full bg-white/10 border border-white/20 text-accent flex items-center justify-center mb-4 shadow-sm transition duration-200 hover:scale-105'
        : 'w-16 h-16 rounded-full bg-primary-light text-primary flex items-center justify-center mb-4 shadow-sm transition duration-200 hover:scale-105';
    $stepTagClasses = $isDark ? 'text-accent' : 'text-primary';
    $titleClasses = $isDark ? 'text-white' : 'text-slate-800';
    $descClasses = $isDark ? 'text-emerald-100' : 'text-slate-600';
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col items-center text-center p-4 transition duration-150']) }} data-step-card>
    <div class="{{ $iconWrapperClasses }}" data-step-icon>
        <x-ui.icon :name="$icon" :size="36" :stroke-width="1.75" />
    </div>
    <span class="inline-block text-xs font-bold uppercase tracking-wider mb-2 {{ $stepTagClasses }}">{{ is_numeric($step) ? 'Step ' . $step : $step }}</span>
    <h3 class="text-base md:text-lg font-bold leading-snug m-0 mb-2 {{ $titleClasses }}">{!! $title !!}</h3>
    <p class="text-sm leading-relaxed m-0 {{ $descClasses }}">
        {{ $description ?: $slot }}
    </p>
</div>
