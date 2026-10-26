@props([
    'for' => null,
    'required' => false,
])

<label @if ($for) for="{{ $for }}" @endif {{ $attributes->merge(['class' => 'block text-sm font-semibold text-slate-700 mb-1.5']) }} data-label>
    {{ $slot }}
    @if ($required)
        <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
    @endif
</label>
