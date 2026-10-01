@props([
    'title' => null,
    'description' => null,
    'buttonText' => null,
    'buttonHref' => '#',
    'buttonIcon' => 'arrow-right',
    'variant' => 'primary',
])

@php
    $bannerTheme = $variant === 'subtle'
        ? 'bg-slate-50 text-slate-800 border border-slate-200'
        : 'bg-primary text-white';
    $titleColor = $variant === 'subtle' ? 'text-slate-800' : 'text-white';
    $descColor = $variant === 'subtle' ? 'text-slate-600' : 'text-slate-200';
@endphp

<div {{ $attributes->merge(['class' => "rounded-2xl p-8 md:p-12 my-12 shadow-lg {$bannerTheme}"]) }} data-cta-banner>
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-8">
        <div class="flex-1">
            @if ($title)
                <h3 class="font-serif text-2xl md:text-3xl font-normal leading-tight m-0 mb-2 {{ $titleColor }}">{!! $title !!}</h3>
            @endif
            @if ($description)
                <p class="text-sm md:text-base leading-relaxed max-w-xl m-0 {{ $descColor }}">
                    {{ $description }}
                </p>
            @endif
            {{ $slot }}
        </div>
        @if ($buttonText)
            <div class="w-full md:w-auto shrink-0">
                <a href="{{ $buttonHref }}" class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-lg font-bold text-sm bg-white text-primary shadow-md transition duration-150 hover:bg-slate-50 hover:text-primary-hover hover:-translate-y-1 whitespace-nowrap" data-cta-action>
                    <span>{{ $buttonText }}</span>
                    @if ($buttonIcon)
                        <x-ui.icon :name="$buttonIcon" :size="16" />
                    @endif
                </a>
            </div>
        @endif
    </div>
</div>
