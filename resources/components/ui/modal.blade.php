@props([
    'id' => 'modal',
    'title' => 'Dialog',
    'size' => 'md', // sm, md, lg
])

@php
    $sizeClasses = match ($size) {
        'lg' => 'max-w-3xl',
        'xl' => 'max-w-5xl',
        'sm' => 'max-w-sm',
        default => 'max-w-lg',
    };
@endphp

<div id="{{ $id }}" x-data="uiModal" x-show="open" x-cloak x-on:ui-modal-open.window="if ($event.detail.id === $el.id) show()" x-on:ui-modal-close.window="if (!$event.detail?.id || $event.detail.id === $el.id) close()" x-on:keydown.escape.stop="close()" x-on:click="if ($event.target.closest('[data-modal-close]')) close()" x-trap.noreturn="open" {{ $attributes->merge(['class' => 'fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4 transition-opacity duration-200 motion-reduce:transition-none']) }} tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title" aria-hidden="true" x-bind:aria-hidden="!open" data-modal data-modal-backdrop data-ui-modal>
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200/60 w-full {{ $sizeClasses }} max-h-full flex flex-col min-h-0 overflow-hidden transition-all duration-200" role="document" data-modal-dialog>
        <div class="px-4 sm:px-6 py-4 border-b border-slate-200/90 bg-white flex items-center justify-between shrink-0" data-modal-header>
            <h5 class="text-lg font-bold tracking-tight text-slate-950 m-0" id="{{ $id }}-title" data-modal-title>{{ $title }}</h5>
            <button type="button" class="size-9 shrink-0 text-slate-500 hover:text-slate-900 hover:bg-slate-100 active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary p-1.5 rounded-lg transition-all duration-150 border-0 bg-transparent cursor-pointer inline-flex items-center justify-center" data-modal-close aria-label="Close modal">
                <x-ui.icon name="x" :size="18" />
            </button>
        </div>
        <div class="p-4 sm:p-6 overflow-y-auto flex-1 min-h-0" data-modal-body>
            {{ $slot }}
        </div>
        @if (isset($footer))
            <div class="px-4 sm:px-6 py-4 border-t border-slate-200/90 bg-slate-50/70 flex items-center justify-end flex-wrap gap-3 shrink-0" data-modal-footer>
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
