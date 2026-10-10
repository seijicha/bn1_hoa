@props([
    'variant' => 'menu', // 'menu' (floating dropdown) or 'nav' (sidebar collapsible accordion)
    'type' => null, // alias for variant
    'title' => '',
    'icon' => null,
    'badge' => null,
    'badgeVariant' => 'approved',
    'active' => false,
    'defaultOpen' => false,
    'align' => 'right', // 'right' or 'left'
    'width' => 'w-64',
    'trigger' => null,
    'class' => '',
    // Header section props for floating dropdowns
    'headerTitle' => null,
    'headerRole' => null,
    'headerSubtitle' => null,
    'headerBadge' => null,
    'headerBadgeVariant' => 'approved',
    // Items list prop
    'items' => [],
])

@php
    $resolvedVariant = $type ?? $variant;
    $isNav = $resolvedVariant === 'nav' || $resolvedVariant === 'sidebar';
    $isOpen = $active || $defaultOpen;

    $alignmentClasses = match ($align) {
        'left' => 'left-0 origin-top-left',
        'right' => 'right-0 origin-top-right',
        default => 'right-0 origin-top-right',
    };
@endphp

@if ($isNav)
    {{-- ========================================================= --}}
    {{-- 1. SIDEBAR COLLAPSIBLE NAVIGATION DROPDOWN ACCORDION --}}
    {{-- ========================================================= --}}
    <div class="w-full {{ $class }}" data-nav-group data-nav-id="{{ Str::slug($title) }}">
        <!-- Group Toggle Header Button -->
        <button type="button"
            class="w-full flex items-center justify-between px-3.5 py-3 rounded-xl text-sm font-medium transition duration-150 cursor-pointer border-0 bg-transparent text-left group {{ $active ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}"
            data-nav-toggle-group aria-expanded="{{ $isOpen ? 'true' : 'false' }}">
            <div class="flex items-center gap-3 min-w-0">
                @if ($icon)
                    <x-ui.icon :name="$icon" :size="18"
                        class="shrink-0 {{ $active ? 'text-primary' : 'text-slate-400 group-hover:text-slate-700' }}" />
                @endif
                <span class="truncate">{{ $title }}</span>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @if ($badge)
                    <span
                        class="text-xs px-2 py-0.5 rounded-full font-semibold {{ $badgeVariant === 'pending' ? 'bg-amber-100 text-amber-800' : ($badgeVariant === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700') }}">
                        {{ $badge }}
                    </span>
                @endif
                <x-ui.icon name="chevron-down" :size="15"
                    class="text-slate-400 transition-transform duration-200 shrink-0 {{ $isOpen ? 'rotate-180' : '' }}"
                    data-nav-chevron />
            </div>
        </button>

        <!-- Submenu Item List -->
        <div class="pl-4 pr-1 py-1.5 space-y-1 {{ $isOpen ? '' : 'hidden' }}" data-nav-submenu>
            <ul class="flex flex-col gap-1 list-none p-0 m-0 border-l border-slate-200 pl-3">
                @if (!empty($items))
                    @foreach ($items as $item)
                        @php
                            $itemActive = $item['active'] ?? (isset($item['href']) && $item['href'] !== '#' && request()->url() === $item['href']);
                        @endphp
                        <li>
                            <a href="{{ $item['href'] ?? '#' }}"
                                class="flex items-center justify-between px-3.5 py-2.5 rounded-lg text-xs font-medium transition duration-150 no-underline {{ $itemActive ? 'text-primary bg-primary/10 font-semibold' : 'text-slate-600 hover:text-primary hover:bg-slate-50' }}">
                                <span class="truncate">{{ $item['label'] ?? '' }}</span>
                                @if (isset($item['badge']))
                                    <x-ui.badge :variant="$item['badgeVariant'] ?? 'neutral'"
                                        size="sm">{{ $item['badge'] }}</x-ui.badge>
                                @endif
                            </a>
                        </li>
                    @endforeach
                @endif

                @if (isset($slot) && trim($slot))
                    {{ $slot }}
                @endif
            </ul>
        </div>
    </div>
@else
    {{-- ========================================================= --}}
    {{-- 2. FLOATING ACTION / PROFILE / POPUP MENU DROPDOWN --}}
    {{-- ========================================================= --}}
    <div class="relative inline-block text-left {{ $class }}" data-dropdown>
        <!-- Dropdown Trigger Button / Slot -->
        @if (isset($trigger))
            <div data-dropdown-toggle class="cursor-pointer">
                {{ $trigger }}
            </div>
        @else
            <button type="button"
                class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition duration-150 cursor-pointer text-xs font-semibold"
                data-dropdown-toggle aria-haspopup="true">
                @if ($icon)
                    <x-ui.icon :name="$icon" :size="15" class="text-slate-500" />
                @endif
                <span>{{ $title ?: 'Options' }}</span>
                <x-ui.icon name="chevron-down" :size="14" class="text-slate-400" />
            </button>
        @endif

        <!-- Dropdown Menu Floating Panel -->
        <div class="hidden absolute {{ $alignmentClasses }} mt-2 {{ $width }} rounded-2xl bg-white border border-slate-200 shadow-xl z-50 overflow-hidden divide-y divide-slate-100 transition duration-150"
            data-dropdown-menu>
            <!-- Optional User Identity / Header Section -->
            @if ($headerTitle)
                <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-100 flex flex-col gap-0.5">
                    <span class="text-xs font-bold text-slate-900 truncate">{{ $headerTitle }}</span>
                    @if ($headerSubtitle)
                        <div class="text-xs text-slate-500 font-sans leading-tight truncate">
                            {{ $headerSubtitle }}
                        </div>
                    @endif
                    @if ($headerRole || $headerBadge)
                        <span class="text-xs font-medium text-primary leading-tight truncate">
                            {{ $headerRole ?? $headerBadge }}
                        </span>
                    @endif
                </div>
            @endif

            <!-- Structured Menu Items (If Provided via Props) -->
            @if (!empty($items))
                <div class="p-1.5 space-y-0.5">
                    @foreach ($items as $item)
                        @php
                            $itemVariant = $item['variant'] ?? 'default';
                            $itemClasses = match ($itemVariant) {
                                'danger' => 'text-red-600 hover:bg-red-50 font-semibold',
                                'success' => 'text-emerald-600 hover:bg-emerald-50 font-semibold',
                                default => !empty($item['active']) ? 'text-primary bg-slate-50 font-semibold' : 'text-slate-700 hover:text-slate-900 hover:bg-slate-50',
                            };
                            $iconColor = match ($itemVariant) {
                                'danger' => 'text-red-500',
                                'success' => 'text-emerald-500',
                                default => 'text-slate-400',
                            };
                        @endphp
                        @if (isset($item['href']))
                            <a href="{{ $item['href'] }}" @if (isset($item['target'])) target="{{ $item['target'] }}" @endif
                                class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium transition duration-150 no-underline cursor-pointer border-0 bg-transparent text-left {{ $itemClasses }}">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    @if (!empty($item['icon']))
                                        <x-ui.icon :name="$item['icon']" :size="15" class="{{ $iconColor }} shrink-0" />
                                    @endif
                                    <span class="truncate">{{ $item['label'] ?? '' }}</span>
                                </div>
                                @if (!empty($item['meta']))
                                    <span class="text-xs text-slate-400 font-normal shrink-0 ml-2">{{ $item['meta'] }}</span>
                                @endif
                            </a>
                        @else
                            <button type="{{ $item['type'] ?? 'button' }}"
                                class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium transition duration-150 no-underline cursor-pointer border-0 bg-transparent text-left {{ $itemClasses }}">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    @if (!empty($item['icon']))
                                        <x-ui.icon :name="$item['icon']" :size="15" class="{{ $iconColor }} shrink-0" />
                                    @endif
                                    <span class="truncate">{{ $item['label'] ?? '' }}</span>
                                </div>
                                @if (!empty($item['meta']))
                                    <span class="text-xs text-slate-400 font-normal shrink-0 ml-2">{{ $item['meta'] }}</span>
                                @endif
                            </button>
                        @endif
                    @endforeach
                </div>
            @endif

            <!-- Custom Slot Content (Forms, Custom Actions, etc.) -->
            @if (isset($slot) && trim($slot))
                {{ $slot }}
            @endif
        </div>
    </div>
@endif