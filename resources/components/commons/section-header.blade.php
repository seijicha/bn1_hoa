@props([
    'tag' => null,
    'title' => null,
    'subtitle' => null,
    'align' => 'center',
    'serif' => true,
    'titleClass' => 'text-slate-900',
])

@php
    $alignmentClasses = $align === 'center' ? 'items-center text-center' : 'items-start text-left';
    $titleClasses = $serif ? 'font-serif text-3xl sm:text-4xl' : 'font-sans text-2xl sm:text-3xl';
@endphp

<div {{ $attributes->merge(['class' => 'mb-8 sm:mb-10 flex flex-col gap-3 '.$alignmentClasses]) }} data-section-header>
    @if ($title)
        <h2 class="m-0 max-w-4xl font-bold leading-tight tracking-tight {{ $titleClass }} text-balance {{ $titleClasses }}">{!! $title !!}</h2>
    @endif
    @if ($tag)
        <p class="m-0 text-xs font-semibold text-primary">{{ $tag }}</p>
    @endif
    @if ($subtitle)
        <p class="m-0 max-w-2xl text-sm sm:text-base leading-relaxed text-slate-600">{{ $subtitle }}</p>
    @endif
    {{ $slot }}
</div>
