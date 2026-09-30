<header class="h-18 bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm" data-public-navbar>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-full">
        <a href="{{ route('public.landing') }}" class="flex items-center gap-3 no-underline"
            title="Barangay Bagong Nayon 1 Homeowners Association">
            <img src="{{ asset('logo.png') }}" alt="Bagong Nayon 1 HOA Logo" class="h-11 w-auto object-contain shrink-0">
            <div class="flex flex-col">
                <span class="font-serif text-xl font-bold text-primary leading-tight tracking-tight">Bagong Nayon 1</span>
                <span class="font-sans text-xs text-slate-500 font-medium mt-0.5">Homeowners Association</span>
            </div>
        </a>

        <nav class="hidden lg:flex absolute lg:static top-18 inset-x-0 bg-white lg:bg-transparent flex-col lg:flex-row items-start lg:items-center p-5 lg:p-0 gap-4 lg:gap-7 shadow-lg lg:shadow-none border-b lg:border-0 border-slate-200 z-50"
            id="publicNavLinks" data-nav-links>
            <a href="{{ route('public.landing') }}"
                class="font-sans text-sm py-1 transition duration-150 whitespace-nowrap inline-flex items-center {{ request()->routeIs('public.landing') ? 'text-primary font-bold' : 'text-slate-600 font-semibold hover:text-primary' }}">Home</a>
            <a href="{{ route('public.about') }}"
                class="font-sans text-sm py-1 transition duration-150 whitespace-nowrap inline-flex items-center {{ request()->routeIs('public.about') ? 'text-primary font-bold' : 'text-slate-600 font-semibold hover:text-primary' }}">About Us</a>
            <a href="{{ route('public.advisories') }}"
                class="font-sans text-sm py-1 transition duration-150 whitespace-nowrap inline-flex items-center {{ request()->routeIs('public.advisories') ? 'text-primary font-bold' : 'text-slate-600 font-semibold hover:text-primary' }}">Advisories</a>
            <a href="{{ route('public.amenities') }}"
                class="font-sans text-sm py-1 transition duration-150 whitespace-nowrap inline-flex items-center {{ request()->routeIs('public.amenities*') ? 'text-primary font-bold' : 'text-slate-600 font-semibold hover:text-primary' }}">Amenities &amp; Rentals</a>
            <a href="{{ route('public.guest-gate-pass') }}"
                class="font-sans text-sm py-1 transition duration-150 whitespace-nowrap inline-flex items-center {{ request()->routeIs('public.guest-gate-pass*') ? 'text-primary font-bold' : 'text-slate-600 font-semibold hover:text-primary' }}">Guest Gate Pass</a>
        </nav>

        <div class="flex items-center gap-3">
            <x-ui.button :href="route('public.contact')" variant="subtle" size="sm" class="{{ request()->routeIs('public.contact') ? 'border-primary text-primary font-semibold' : '' }}">
                Contact Us
            </x-ui.button>
            <x-ui.button :href="route('login')" variant="accent" size="sm">
                Resident Login
            </x-ui.button>
            <button type="button" class="lg:hidden p-2 text-slate-700 hover:bg-slate-100 rounded-md cursor-pointer flex items-center justify-center bg-transparent border-0 transition duration-150"
                id="publicNavToggle" data-nav-toggle aria-label="Toggle Navigation">
                <x-ui.icon name="menu" :size="24" />
            </button>
        </div>
    </div>
</header>