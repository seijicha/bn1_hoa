<div x-cloak x-show="sidebarOpen && !desktop" x-on:click="closeSidebar()" class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden" data-sidebar-overlay aria-hidden="true"></div>

<aside x-ref="sidebar" x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    x-bind:inert="!desktop && !sidebarOpen" x-bind:aria-hidden="!desktop && !sidebarOpen"
    x-trap.noscroll.noreturn="sidebarOpen && !desktop" id="portal-sidebar" aria-label="Resident navigation"
    class="fixed inset-y-0 left-0 z-50 flex h-dvh w-72 max-w-full shrink-0 -translate-x-full flex-col border-r border-slate-200 bg-white text-slate-800 transition-transform duration-200 motion-reduce:transition-none lg:sticky lg:top-0 lg:z-30 lg:translate-x-0" data-sidebar>
    <div class="flex min-h-16 shrink-0 items-center gap-3 border-b border-slate-100 px-4">
        <a href="{{ route('public.landing') }}" class="flex min-w-0 items-center gap-2.5 no-underline focus-visible:outline-2 focus-visible:outline-primary">
            <img src="{{ asset('logo.png') }}" alt="Bagong Nayon 1 HOA Logo" class="size-10 shrink-0 object-contain">
            <span class="flex min-w-0 flex-col gap-0.5">
                <span class="truncate font-serif text-sm font-bold leading-tight text-primary">Bagong Nayon 1</span>
                <span class="truncate text-xs text-slate-500">Homeowners Association</span>
            </span>
        </a>
        <x-ui.button variant="outline" size="sm" icon="x" class="ml-auto lg:hidden" aria-label="Close navigation" data-sidebar-close x-on:click="closeSidebar()" />
    </div>
    <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-4" aria-label="Portal services">
        <div class="space-y-1">
            <p class="m-0 px-3.5 pb-2 text-xs font-semibold text-slate-500">Resident portal</p>
            <x-ui.nav-link :href="route('portal.dashboard')" :active="request()->routeIs('portal.dashboard')" icon="home" label="Dashboard" />
            <x-ui.nav-link :href="route('portal.reservations.index')" :active="request()->routeIs('portal.reservations.*')" icon="calendar" label="Facility Reservations" />
            <x-ui.nav-link :href="route('portal.receipts.index')" :active="request()->routeIs('portal.receipts.*')" icon="receipt" label="My Official Receipts" />
            <x-ui.nav-link :href="route('portal.inquiries.index')" :active="request()->routeIs('portal.inquiries.*')" icon="message-square" label="My Inquiries" />
            <x-ui.nav-link :href="route('portal.profile.index')" :active="request()->routeIs('portal.profile.*')" icon="user-check" label="My Profile & Verification" />
        </div>
        <div class="space-y-1">
            <p class="m-0 px-3.5 pb-2 text-xs font-semibold text-slate-500">Community</p>
            <x-ui.nav-link :href="route('public.advisories')" icon="megaphone" label="Community advisories" />
            <x-ui.nav-link :href="route('public.amenities')" icon="building-2" label="Amenities & rates" />
            <x-ui.nav-link :href="route('public.contact')" icon="phone" label="Contact the HOA office" />
        </div>
        @if (auth()->user()?->isAdmin())
            <x-ui.nav-link :href="route('admin.dashboard')" icon="shield-check" label="Admin Console" />
        @endif
    </nav>
</aside>
