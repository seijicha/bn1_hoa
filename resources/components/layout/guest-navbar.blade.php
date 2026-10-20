<header class="{{ request()->routeIs('public.landing') ? 'fixed top-0 left-0 right-0 -translate-y-full opacity-0 pointer-events-none' : 'sticky top-0' }} z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/90 shadow-xs transition-all duration-700 ease-out" data-public-navbar @if(request()->routeIs('public.landing')) data-landing-nav @endif>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-3">
        <!-- Brand Logo & Title -->
        <a href="{{ route('public.landing') }}" class="flex items-center gap-2.5 sm:gap-3.5 no-underline min-w-0 shrink-0 group"
            title="Barangay Bagong Nayon 1 Homeowners Association">
            <img src="{{ asset('logo.png') }}" alt="Bagong Nayon 1 HOA Logo"
                class="h-10 w-10 sm:h-12 sm:w-12 object-contain shrink-0 transition-transform duration-200 group-hover:scale-105">
            <div class="flex flex-col min-w-0">
                <span class="font-serif text-lg sm:text-xl font-bold text-primary leading-tight tracking-tight truncate">
                    Bagong Nayon 1
                </span>
                <span class="font-sans text-[11px] sm:text-xs text-slate-500 font-medium tracking-normal sm:tracking-wide truncate">
                    Homeowners Association
                </span>
            </div>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="hidden lg:flex items-center gap-6 xl:gap-8" aria-label="Main Navigation">
            <a href="{{ route('public.landing') }}"
                class="font-sans text-sm py-1 transition duration-150 whitespace-nowrap {{ request()->routeIs('public.landing') ? 'text-primary font-bold border-b-2 border-primary' : 'text-slate-600 font-semibold hover:text-primary' }}">
                Home
            </a>
            <a href="{{ route('public.about') }}"
                class="font-sans text-sm py-1 transition duration-150 whitespace-nowrap {{ request()->routeIs('public.about') ? 'text-primary font-bold border-b-2 border-primary' : 'text-slate-600 font-semibold hover:text-primary' }}">
                About Us
            </a>
            <a href="{{ route('public.advisories') }}"
                class="font-sans text-sm py-1 transition duration-150 whitespace-nowrap {{ request()->routeIs('public.advisories') ? 'text-primary font-bold border-b-2 border-primary' : 'text-slate-600 font-semibold hover:text-primary' }}">
                Advisories
            </a>
            <a href="{{ route('public.amenities') }}"
                class="font-sans text-sm py-1 transition duration-150 whitespace-nowrap {{ request()->routeIs('public.amenities*') ? 'text-primary font-bold border-b-2 border-primary' : 'text-slate-600 font-semibold hover:text-primary' }}">
                Amenities &amp; Rentals
            </a>
            <a href="{{ route('public.guest-gate-pass') }}"
                class="font-sans text-sm py-1 transition duration-150 whitespace-nowrap {{ request()->routeIs('public.guest-gate-pass*') ? 'text-primary font-bold border-b-2 border-primary' : 'text-slate-600 font-semibold hover:text-primary' }}">
                Guest Gate Pass
            </a>
        </nav>

        <!-- Right Side Actions & Mobile Toggle -->
        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            <!-- Desktop Action Buttons -->
            <div class="hidden sm:flex items-center gap-2 lg:gap-3">
                <x-ui.button :href="route('public.contact')" variant="subtle" size="sm" class="{{ request()->routeIs('public.contact') ? 'border-primary text-primary font-semibold' : '' }}">
                    Contact Us
                </x-ui.button>
                <x-ui.button :href="route('login')" variant="accent" size="sm">
                    Resident Login
                </x-ui.button>
            </div>

            <!-- Mobile Hamburger Menu Button -->
            <button type="button"
                class="lg:hidden p-2.5 text-slate-700 hover:text-primary hover:bg-slate-100 active:bg-slate-200 rounded-xl cursor-pointer flex items-center justify-center bg-white border border-slate-200 shadow-xs transition duration-150"
                id="publicNavToggle" data-nav-toggle aria-label="Toggle Navigation" aria-expanded="false">
                <x-ui.icon name="menu" :size="22" class="data-nav-menu-icon" />
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div class="hidden lg:hidden absolute top-full inset-x-0 bg-white border-b border-slate-200 shadow-xl z-50 max-h-[calc(100vh-5rem)] overflow-y-auto"
        id="publicNavLinks" data-nav-links>
        <div class="p-4 sm:p-6 space-y-1.5">
            <a href="{{ route('public.landing') }}"
                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition duration-150 {{ request()->routeIs('public.landing') ? 'bg-primary-light text-primary font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-primary' }}">
                <span>Home</span>
                <x-ui.icon name="chevron-right" :size="16" class="text-slate-400" />
            </a>
            <a href="{{ route('public.about') }}"
                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition duration-150 {{ request()->routeIs('public.about') ? 'bg-primary-light text-primary font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-primary' }}">
                <span>About Us</span>
                <x-ui.icon name="chevron-right" :size="16" class="text-slate-400" />
            </a>
            <a href="{{ route('public.advisories') }}"
                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition duration-150 {{ request()->routeIs('public.advisories') ? 'bg-primary-light text-primary font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-primary' }}">
                <span>Advisories</span>
                <x-ui.icon name="chevron-right" :size="16" class="text-slate-400" />
            </a>
            <a href="{{ route('public.amenities') }}"
                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition duration-150 {{ request()->routeIs('public.amenities*') ? 'bg-primary-light text-primary font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-primary' }}">
                <span>Amenities &amp; Rentals</span>
                <x-ui.icon name="chevron-right" :size="16" class="text-slate-400" />
            </a>
            <a href="{{ route('public.guest-gate-pass') }}"
                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition duration-150 {{ request()->routeIs('public.guest-gate-pass*') ? 'bg-primary-light text-primary font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-primary' }}">
                <span>Guest Gate Pass</span>
                <x-ui.icon name="chevron-right" :size="16" class="text-slate-400" />
            </a>

            <!-- Mobile Action Buttons (Visible when screen is smaller than sm) -->
            <div class="pt-3 mt-3 border-t border-slate-100 flex flex-col gap-2.5 sm:hidden">
                <x-ui.button :href="route('public.contact')" variant="subtle" size="md" class="w-full justify-center text-sm py-2.5">
                    Contact Us
                </x-ui.button>
                <x-ui.button :href="route('login')" variant="accent" size="md" class="w-full justify-center text-sm py-2.5 shadow-xs">
                    Resident Login
                </x-ui.button>
            </div>
        </div>
    </div>
</header>