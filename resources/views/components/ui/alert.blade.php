@props([
    'type' => 'info', // success, danger, warning, info
    'title' => null,
    'dismissible' => true,
])

@php
    $icons = [
        'success' => 'check-circle',
        'danger' => 'x-circle',
        'warning' => 'alert-triangle',
        'info' => 'info',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'alert alert-' . $type . ' shadow-sm', 'role' => 'alert']) }}>
    <div class="alert-icon">
        <x-ui.icon :name="$icons[$type] ?? 'info'" :size="20" />
    </div>
    <div class="alert-content">
        @if ($title)
            <div class="alert-title">{{ $title }}</div>
        @endif
        <div>{{ $slot }}</div>
    </div>
    @if ($dismissible)
        <button type="button" class="alert-close" onclick="$(this).closest('.alert').fadeOut(200);" aria-label="Close">
            <x-ui.icon name="x" :size="16" />
        </button>
    @endif
</div>
