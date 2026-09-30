@props([
    'label' => null,
    'name' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
])

<label class="inline-flex items-center gap-2 cursor-pointer text-sm text-slate-700 select-none" data-checkbox>
    <input
        type="checkbox"
        name="{{ $name }}"
        value="{{ $value }}"
        {{ $checked ? 'checked' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => 'w-4 h-4 rounded cursor-pointer accent-primary']) }}
        data-checkbox-input
    />
    @if ($label || $slot->isNotEmpty())
        <span>{{ $label ?? $slot }}</span>
    @endif
</label>
