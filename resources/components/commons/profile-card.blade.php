@props([
    'name' => '[Name Placeholder]',
    'role' => '',
    'term' => null,
    'ringColor' => 'blue',
    'nodeClass' => '',
    'committee' => null,
    'card' => false,
])

@php
    $avatarClasses = match ($ringColor) {
        'green', 'primary' => 'bg-primary-light text-primary border border-emerald-200',
        'gold', 'amber' => 'bg-amber-50 text-amber-800 border border-amber-200',
        'teal' => 'bg-secondary-light text-secondary-hover border border-teal-200',
        'purple' => 'bg-purple-50 text-purple-700 border border-purple-200',
        default => 'bg-blue-50 text-blue-700 border border-blue-200',
    };
@endphp

<x-ui.card :unframed="!$card" :bodyClass="($card ? 'p-5 ' : '').'flex flex-col items-center gap-3 text-center'" {{ $attributes->merge(['class' => 'group '.$nodeClass]) }} data-profile-card>
    <div class="flex size-16 shrink-0 items-center justify-center rounded-full transition-all duration-300 ease-out group-hover:scale-105 group-hover:ring-4 group-hover:ring-primary/15 motion-reduce:transition-none motion-reduce:transform-none {{ $avatarClasses }}" data-avatar-ring>
        <x-ui.icon name="user-round" :size="32" :stroke-width="1.5" />
    </div>
    <div class="min-w-0 w-full">
        <h4 class="m-0 mb-1 text-sm sm:text-base font-semibold text-slate-900 break-words">{{ $name }}</h4>
        @if ($role)
            <div class="mb-1 text-xs font-semibold text-primary uppercase leading-relaxed">{!! $role !!}</div>
        @endif
        @if ($committee)
            <div class="mb-1 text-xs leading-relaxed text-slate-600">{{ $committee }}</div>
        @endif
        @if ($term)
            <div class="text-xs leading-relaxed text-slate-600">{!! $term !!}</div>
        @endif
        {{ $slot }}
    </div>
</x-ui.card>
