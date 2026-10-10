@props([
    'id' => 'modal',
    'title' => 'Dialog',
    'size' => 'md', // sm, md, lg
])

@php
    $sizeClasses = match ($size) {
        'lg' => 'max-w-3xl',
        'sm' => 'max-w-sm',
        default => 'max-w-lg',
    };
@endphp

<div id="{{ $id }}" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4 transition duration-200" tabindex="-1" role="dialog" aria-labelledby="{{ $id }}-title" aria-hidden="true" data-modal data-modal-backdrop>
    <div class="bg-white rounded-2xl shadow-xl w-full {{ $sizeClasses }} max-h-[88vh] flex flex-col min-h-0 overflow-hidden transition duration-200" role="document" data-modal-dialog>
        <div class="px-6 py-4 border-b border-slate-200 bg-white flex items-center justify-between shrink-0" data-modal-header>
            <h5 class="text-xl font-bold text-primary m-0" id="{{ $id }}-title" data-modal-title>{{ $title }}</h5>
            <button type="button" class="text-slate-400 hover:text-slate-600 hover:bg-slate-100 p-1.5 rounded-lg transition duration-150 border-0 bg-transparent cursor-pointer inline-flex items-center justify-center" data-modal-close aria-label="Close modal">
                <x-ui.icon name="x" :size="18" />
            </button>
        </div>
        <div class="p-6 overflow-y-auto flex-1 min-h-0" data-modal-body>
            {{ $slot }}
        </div>
        @if (isset($footer))
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 flex items-center justify-end gap-3 shrink-0" data-modal-footer>
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
