@props([
    'name' => '[Name Placeholder]',
    'role' => '',
    'term' => 'Term 2025 – 2027',
    'ringColor' => 'blue', // blue, green, gold, amber, teal, purple, primary
    'nodeClass' => '',
    'committee' => null,
    'card' => false,
])

@php
    $ringGradient = match ($ringColor) {
        'green' => 'bg-gradient-to-br from-emerald-500 to-emerald-300 text-emerald-600',
        'gold', 'amber' => 'bg-gradient-to-br from-amber-500 to-amber-300 text-amber-500',
        'teal' => 'bg-gradient-to-br from-teal-600 to-teal-300 text-teal-600',
        'purple' => 'bg-gradient-to-br from-purple-500 to-purple-300 text-purple-600',
        'primary' => 'bg-gradient-to-br from-primary to-secondary text-primary',
        default => 'bg-gradient-to-br from-blue-500 to-blue-300 text-blue-500',
    };

    $cardStyles = $card
        ? 'bg-white border border-slate-200 rounded-xl p-5 flex flex-col items-center text-center shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md'
        : 'flex flex-col items-center text-center';
@endphp

<div {{ $attributes->merge(['class' => $cardStyles . ($nodeClass ? ' ' . $nodeClass : '')]) }} data-profile-card>
    <div class="w-16 h-16 rounded-full p-0.5 mb-3 flex items-center justify-center shrink-0 {{ $ringGradient }}" data-avatar-ring>
        <div class="w-full h-full rounded-full overflow-hidden bg-white">
            <svg viewBox="0 0 80 80" class="w-full h-full block" fill="currentColor" aria-hidden="true">
                <circle cx="40" cy="40" r="40" class="fill-current opacity-15" />
                <circle cx="40" cy="30" r="14" class="fill-current" />
                <path d="M16 68c0-13.255 10.745-24 24-24s24 10.745 24 24" class="fill-current" />
            </svg>
        </div>
    </div>
    <div>
        <h4 class="text-sm md:text-base font-bold text-slate-800 m-0 mb-1">{{ $name }}</h4>
        @if ($role)
            <div class="text-xs font-extrabold tracking-wider text-primary uppercase mb-1">{!! $role !!}</div>
        @endif
        @if ($committee)
            <div class="text-xs text-slate-600 mb-1">{{ $committee }}</div>
        @endif
        @if ($term)
            <div class="text-xs text-slate-400">{!! $term !!}</div>
        @endif
        {{ $slot }}
    </div>
</div>
