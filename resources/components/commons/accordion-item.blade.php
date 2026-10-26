@props([
    'question' => '',
    'open' => false,
    'id' => null,
    'group' => 'default',
    'exclusive' => true,
])

@php
    $accordionId = $id ?? 'accordion-'.Illuminate\Support\Str::uuid();
@endphp

<div id="{{ $accordionId }}" x-data="commonAccordion(@js($open), @js($exclusive))" x-modelable="open"
    x-on:keydown="navigate($event)"
    x-on:common-accordion-open.window="if (@js($exclusive) && $event.detail.group === $el.dataset.accordionGroup && $event.detail.id !== $el.id) open = false"
    {{ $attributes->merge(['class' => 'border-b border-slate-200 last:border-b-0']) }}
    data-accordion-item data-alpine-accordion data-accordion-group="{{ $group }}">
    <button type="button" id="{{ $accordionId }}-trigger" x-on:click="toggle()" x-bind:aria-expanded="open"
        aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="{{ $accordionId }}-content"
        class="group flex w-full items-center justify-between gap-4 rounded-lg border-0 bg-transparent py-4 text-left font-sans cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" data-accordion-trigger>
        <span class="text-sm sm:text-base font-semibold text-slate-900 group-hover:text-primary">{{ $question }}</span>
        <x-ui.icon name="chevron-down" :size="18" class="shrink-0 text-primary transition-transform duration-150 motion-reduce:transition-none" x-bind:class="{ 'rotate-180': open }" data-accordion-icon />
    </button>
    <div id="{{ $accordionId }}-content" role="region" aria-labelledby="{{ $accordionId }}-trigger" x-show="open" @if (!$open) x-cloak @endif
        class="pb-5 pr-8 text-sm leading-relaxed text-slate-600" data-accordion-content>
        {{ $slot }}
    </div>
</div>
