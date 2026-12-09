@php
    $publicLinks = [
        ['label' => 'Home', 'route' => 'public.landing'],
        ['label' => 'About Us', 'route' => 'public.about'],
        ['label' => 'Advisories', 'route' => 'public.advisories'],
        ['label' => 'Amenities & Rentals', 'route' => 'public.amenities'],
    ];
@endphp

<header x-data="publicNav" x-on:click.outside="close()" x-on:keydown.escape="close(true)" x-bind:class="{
        '-translate-y-full opacity-0 pointer-events-none': $store.publicIntro.active,
        'translate-y-0 opacity-100': !$store.publicIntro.active,
        'transition-all duration-1000 ease-out': $store.publicIntro.transitioning,
        'transition-shadow duration-300 ease-out': !$store.publicIntro.transitioning,
        'bg-white/95 backdrop-blur-md shadow-sm': scrolled,
        'bg-white': !scrolled
    }"
    class="{{ request()->routeIs('public.landing') ? 'fixed top-0 left-0 right-0 -translate-y-full opacity-0 pointer-events-none' : 'sticky top-0' }} z-30 border-b border-slate-200 motion-reduce:transition-none"
    data-public-navbar>
    <div class="mx-auto flex min-h-16 max-w-7xl items-center justify-between gap-3 px-4 sm:min-h-20 sm:px-6 lg:px-8">
        <a href="{{ route('public.landing') }}"
            class="flex min-w-0 items-center gap-2.5 no-underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
            title="Barangay Bagong Nayon 1 Homeowners Association">
            <img src="{{ asset('logo.png') }}" alt="Bagong Nayon 1 HOA Logo"
                class="size-10 shrink-0 object-contain sm:size-12">
            <span class="flex min-w-0 flex-col gap-0.5">
                <span class="truncate font-serif text-lg font-bold leading-tight text-primary sm:text-xl">Bagong Nayon
                    1</span>
                <span class="truncate text-xs text-slate-500">Homeowners Association</span>
            </span>
        </a>
        <nav class="hidden items-center gap-5 lg:flex xl:gap-7" aria-label="Main Navigation">
            @foreach ($publicLinks as $link)
                <x-ui.nav-link wire:key="public-nav-{{ $link['route'] }}" variant="inline" :href="route($link['route'])"
                    :label="$link['label']" :active="request()->routeIs($link['route'])" />
            @endforeach
        </nav>
        <div class="flex shrink-0 items-center gap-2">
            <div class="hidden items-center gap-2 sm:flex">
                <x-ui.button :href="route('public.contact')" variant="outline" size="sm"
                    :aria-current="request()->routeIs('public.contact') ? 'page' : null">Contact Us</x-ui.button>
                @if (auth()->user()?->isResident())
                    <x-ui.button :href="route('portal.dashboard')" variant="accent" class="text-white" size="sm">Resident Portal</x-ui.button>
                @else
                    <x-ui.button :href="route('login')" variant="accent" class="text-white" size="sm">Resident
                        Login</x-ui.button>
                @endif
            </div>
            <x-ui.button variant="outline" icon="menu" class="lg:hidden" x-ref="toggle" x-on:click="open = !open"
                id="publicNavToggle" data-nav-toggle aria-label="Toggle Navigation" aria-controls="publicNavLinks"
                x-bind:aria-expanded="open" />
        </div>
    </div>
    <nav x-cloak x-show="open" aria-label="Mobile navigation"
        class="absolute inset-x-0 top-full z-40 max-h-dvh overflow-y-auto border-b border-slate-200 bg-white p-4 shadow-md lg:hidden"
        id="publicNavLinks" data-nav-links>
        <div class="mx-auto max-w-7xl space-y-1">
            @foreach ($publicLinks as $link)
                <x-ui.nav-link wire:key="public-mobile-nav-{{ $link['route'] }}" variant="top" :href="route($link['route'])"
                    :label="$link['label']" :active="request()->routeIs($link['route'])" />
            @endforeach
            <div class="mt-3 grid gap-2 border-t border-slate-200 pt-3 sm:hidden">
                <x-ui.button :href="route('public.contact')" variant="outline">Contact Us</x-ui.button>
                @if (auth()->user()?->isResident())
                    <x-ui.button :href="route('portal.dashboard')" variant="accent" class="text-white">Resident Portal</x-ui.button>
                @else
                    <x-ui.button :href="route('login')" variant="accent" class="text-white">Resident Login</x-ui.button>
                @endif
            </div>
        </div>
    </nav>
</header>