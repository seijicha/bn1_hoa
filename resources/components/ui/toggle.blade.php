@props([
    'label' => null,
    'name' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
])

@php
    $disabledClass = $disabled ? 'cursor-not-allowed opacity-60 pointer-events-none' : 'cursor-pointer';
@endphp

<label
    class="inline-flex items-center gap-3 select-none {{ $disabledClass }} has-[:disabled]:cursor-not-allowed has-[:disabled]:opacity-60 has-[:disabled]:pointer-events-none"
    data-toggle>
    <div class="relative inline-flex items-center">
        <input type="checkbox" name="{{ $name }}" value="{{ $value }}" {{ $checked ? 'checked' : '' }} {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => 'sr-only peer']) }} data-toggle-input />
        <div
            class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:bg-primary peer-disabled:cursor-not-allowed peer-disabled:opacity-60 peer-checked:peer-disabled:bg-primary/50 transition duration-150 relative">
            <span
                class="absolute top-0.5 left-0.5 bg-white peer-disabled:bg-slate-100 w-5 h-5 rounded-full transition-transform duration-150 shadow-sm peer-checked:translate-x-5 block"></span>
        </div>
    </div>
    @if ($label || $slot->isNotEmpty())
        <span class="text-sm text-slate-700 font-medium peer-disabled:text-slate-400">{{ $label ?? $slot }}</span>
    @endif
</label>