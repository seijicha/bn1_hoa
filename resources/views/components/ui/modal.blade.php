@props([
    'id' => 'modal',
    'title' => 'Dialog',
    'size' => 'md', // sm, md, lg
])

<div id="{{ $id }}" class="modal-backdrop" tabindex="-1" role="dialog" aria-labelledby="{{ $id }}-title" aria-hidden="true">
    <div class="modal-dialog {{ $size === 'lg' ? 'modal-lg' : ($size === 'sm' ? 'modal-sm' : '') }}" role="document">
        <div class="modal-header">
            <h5 class="modal-title" id="{{ $id }}-title">{{ $title }}</h5>
            <button type="button" class="modal-close-btn" data-modal-close aria-label="Close">
                <x-ui.icon name="x" :size="18" />
            </button>
        </div>
        <div class="modal-body">
            {{ $slot }}
        </div>
        @if (isset($footer))
            <div class="modal-footer">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
