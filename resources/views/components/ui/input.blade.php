@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
    'error' => null,
    'helper' => null,
])

<div class="form-group">
    @if ($label)
        <label for="{{ $attributes->get('id', $name) }}" class="form-label {{ $required ? 'required' : '' }}">
            {{ $label }}
        </label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $attributes->get('id', $name) }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => 'form-control' . ($error || ($name && $errors->has($name)) ? ' is-invalid' : '')]) }}
    />

    @if ($error || ($name && $errors->has($name)))
        <span class="form-feedback invalid-feedback">
            {{ $error ?? $errors->first($name) }}
        </span>
    @elseif ($helper)
        <span class="form-text">{{ $helper }}</span>
    @endif
</div>
