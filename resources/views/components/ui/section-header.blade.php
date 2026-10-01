@props([
    'tag' => null,
    'title' => null,
    'subtitle' => null,
    'align' => 'center',
    'serif' => true,
])

@php
    $alignmentClass = $align === 'center' ? 'text-center flex flex-col items-center justify-center' : 'text-left';
    $titleClass = $serif
        ? 'font-serif text-3xl md:text-4xl font-bold text-slate-900 leading-snug md:leading-snug m-0 mb-4'
        : 'text-2xl md:text-3xl font-bold text-slate-900 leading-snug md:leading-snug m-0 mb-4';
    $subtitleClass = 'text-sm md:text-base text-slate-600 leading-relaxed md:leading-relaxed m-0 text-center';
@endphp

<div {{ $attributes->merge(['class' => "mb-10 {$alignmentClass}"]) }} data-section-header>
    @if ($tag)
        <div
            class="inline-block text-xs font-bold tracking-wider uppercase text-primary bg-primary-light px-3.5 py-1 rounded-full mb-3">
            {{ $tag }}
        </div>
    @endif
    @if ($title)
        <h2 class="{{ $titleClass }} {{ $align === 'center' ? 'text-center' : '' }}">{!! $title !!}</h2>
    @endif
    @if ($subtitle)
        <p class="{{ $subtitleClass }} {{ $align === 'center' ? 'max-w-2xl mx-auto' : '' }}">
            {{ $subtitle }}
        </p>
    @endif
    {{ $slot }}
</div>