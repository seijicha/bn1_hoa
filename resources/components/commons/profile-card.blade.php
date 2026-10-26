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
        'green', 'primary' => 'bg-primary-light text-primary',
        'gold', 'amber' => 'bg-amber-50 text-amber-800',
        'teal' => 'bg-secondary-light text-secondary-hover',
        'purple' => 'bg-purple-50 text-purple-700',
        default => 'bg-blue-50 text-blue-700',
    };
@endphp

<x-ui.card :unframed="!$card" :bodyClass="($card ? 'p-5 ' : '').'flex flex-col items-center gap-3 text-center'" {{ $attributes->merge(['class' => $nodeClass]) }} data-profile-card>
    <div class="flex size-16 shrink-0 items-center justify-center rounded-full {{ $avatarClasses }}" data-avatar-ring>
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
