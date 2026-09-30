@props([
    'label' => null,
    'name' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
])

<label class="inline-flex items-center gap-3 cursor-pointer select-none" data-toggle>
    <div class="relative inline-flex items-center">
        <input
            type="checkbox"
            name="{{ $name }}"
            value="{{ $value }}"
            {{ $checked ? 'checked' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            {{ $attributes->merge(['class' => 'sr-only peer']) }}
            data-toggle-input
        />
        <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:bg-primary transition duration-150 relative">
            <span class="absolute top-0.5 left-0.5 bg-white w-5 h-5 rounded-full transition-transform duration-150 shadow-sm peer-checked:translate-x-5 block"></span>
        </div>
    </div>
    @if ($label || $slot->isNotEmpty())
        <span class="text-sm text-slate-700 font-medium">{{ $label ?? $slot }}</span>
    @endif
</label>

