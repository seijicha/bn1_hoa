@props([
    'type' => 'success', // success, error/danger, warning, info
    'title' => null,
    'message' => null,
    'duration' => 4000,
    'dismissible' => true,
])

@php
    $normalizedType = match ($type) {
        'error', 'danger' => 'danger',
        'warning' => 'warning',
        'info' => 'info',
        default => 'success',
    };

    $iconName = match ($normalizedType) {
        'danger' => 'x-circle',
        'warning' => 'alert-triangle',
        'info' => 'info',
        default => 'check-circle-2',
    };

    $config = match ($normalizedType) {
        'danger' => [
            'border' => 'border-red-200',
            'iconBg' => 'bg-red-100 text-red-600',
            'progress' => 'bg-red-500',
            'title' => $title ?? 'Error',
        ],
        'warning' => [
            'border' => 'border-amber-200',
            'iconBg' => 'bg-amber-100 text-amber-600',
            'progress' => 'bg-amber-500',
            'title' => $title ?? 'Warning',
        ],
        'info' => [
            'border' => 'border-sky-200',
            'iconBg' => 'bg-sky-100 text-sky-600',
            'progress' => 'bg-sky-500',
            'title' => $title ?? 'Notification',
        ],
        default => [
            'border' => 'border-emerald-200',
            'iconBg' => 'bg-emerald-100 text-emerald-600',
            'progress' => 'bg-emerald-500',
            'title' => $title ?? 'Success',
        ],
    };
@endphp

<div {{ $attributes->merge([
    'class' => 'pointer-events-auto w-full max-w-sm overflow-hidden rounded-xl border bg-white shadow-lg transition-all duration-300 transform translate-y-0 opacity-100 ' . $config['border'],
    'role' => 'alert',
]) }} data-toast data-toast-type="{{ $normalizedType }}" data-duration="{{ $duration }}">
    <div class="p-3.5 flex items-start gap-3">
        <!-- Icon Badge -->
        <div class="shrink-0 w-8 h-8 rounded-full flex items-center justify-center {{ $config['iconBg'] }}">
            <x-ui.icon :name="$iconName" :size="18" />
        </div>

        <!-- Message Body -->
        <div class="flex-1 min-w-0 pt-0.5">
            @if($config['title'])
                <p class="text-xs font-bold text-slate-900 tracking-tight leading-tight m-0">
                    {{ $config['title'] }}
                </p>
            @endif
            <p class="text-xs text-slate-600 leading-relaxed mt-0.5 mb-0 truncate-2-lines">
                {{ $message ?? $slot }}
            </p>
        </div>

        <!-- Close Button -->
        @if($dismissible)
            <button type="button" class="shrink-0 text-slate-400 hover:text-slate-600 p-1 rounded-md transition duration-150 border-0 bg-transparent cursor-pointer" data-toast-close aria-label="Close notification">
                <x-ui.icon name="x" :size="14" />
            </button>
        @endif
    </div>

    <!-- Timeout Progress Bar -->
    @if($duration > 0)
        <div class="h-0.5 w-full bg-slate-100 overflow-hidden">
            <div class="h-full {{ $config['progress'] }} transition-all linear" data-toast-progress style="width: 100%;"></div>
        </div>
    @endif
</div>
