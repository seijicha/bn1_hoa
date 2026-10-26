@props([
    'label' => '',
    'value' => null,
    'active' => false,
    'count' => null,
    'category' => null,
    'disabled' => false,
])

<button type="button" x-data="commonFilterPill(@js($active))" x-modelable="active" x-on:click="choose()"
    x-on:common-pill-state="active = $event.detail.active" x-bind:data-active="active ? 'true' : 'false'" x-bind:aria-pressed="active"
    x-bind:class="{ 'bg-primary text-white border-primary': active, 'bg-white text-slate-700 border-slate-300 hover:border-primary hover:text-primary': !active }"
    {{ $attributes->merge(['class' => 'inline-flex min-h-9 items-center gap-2 rounded-full border px-3.5 py-2 font-sans text-xs font-semibold cursor-pointer whitespace-nowrap transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:opacity-50 disabled:cursor-not-allowed motion-reduce:transition-none '.($active ? 'bg-primary text-white border-primary' : 'bg-white text-slate-700 border-slate-300 hover:border-primary hover:text-primary')]) }}
    @disabled($disabled) data-filter-pill data-alpine-filter-pill data-active="{{ $active ? 'true' : 'false' }}" aria-pressed="{{ $active ? 'true' : 'false' }}"
    @if ($category !== null) data-category="{{ $category }}" @endif
    @if ($value !== null) data-value="{{ $value }}" @endif>
    <span>{{ $label ?: $slot }}</span>
    @if ($count !== null)
        <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-black/10 px-1.5 text-xs font-semibold leading-none tabular-nums" data-pill-count>{{ $count }}</span>
    @endif
</button>
