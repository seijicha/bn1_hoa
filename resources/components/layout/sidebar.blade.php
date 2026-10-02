<div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 hidden" data-sidebar-overlay></div>

<aside class="w-64 bg-primary text-white flex flex-col shrink-0 min-h-screen shadow-lg z-50 transition-transform duration-200 fixed lg:static top-0 bottom-0 left-0 -translate-x-full lg:translate-x-0" data-sidebar>
    <a href="/" class="h-16 flex items-center px-6 border-b border-white/10 gap-3 text-white no-underline">
        <div class="w-8 h-8 rounded bg-white text-primary flex items-center justify-center shrink-0">
            <x-ui.icon name="landmark" :size="20" />
        </div>
        <div class="flex flex-col">
            <span class="font-bold text-base leading-tight">BN1 HOA Portal</span>
            <span class="text-xs text-emerald-200/70 uppercase tracking-wider">Bagong Nayon 1</span>
        </div>
    </a>

    <div class="flex-1 px-3 py-4 overflow-y-auto">
        {{-- Resident Navigation Section --}}
        <div class="text-xs uppercase tracking-wider text-emerald-200/70 px-3 pt-3 pb-1 font-bold">Resident Services</div>
        <ul class="flex flex-col gap-1 list-none p-0 m-0">
            <li class="w-full">
                <a href="/dashboard" class="flex items-center gap-3 px-4 py-2.5 rounded-md text-sm transition duration-150 no-underline {{ request()->is('dashboard') ? 'bg-secondary text-white font-semibold shadow-sm' : 'text-emerald-100 hover:text-white hover:bg-white/10 font-medium' }}">
                    <x-ui.icon name="home" :size="18" class="w-5 h-5 shrink-0" />
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="w-full">
                <a href="/bookings" class="flex items-center gap-3 px-4 py-2.5 rounded-md text-sm transition duration-150 no-underline {{ request()->is('bookings*') ? 'bg-secondary text-white font-semibold shadow-sm' : 'text-emerald-100 hover:text-white hover:bg-white/10 font-medium' }}">
                    <x-ui.icon name="calendar" :size="18" class="w-5 h-5 shrink-0" />
                    <span>Amenity Bookings</span>
                </a>
            </li>
            <li class="w-full">
                <a href="/gate-passes" class="flex items-center gap-3 px-4 py-2.5 rounded-md text-sm transition duration-150 no-underline {{ request()->is('gate-passes*') ? 'bg-secondary text-white font-semibold shadow-sm' : 'text-emerald-100 hover:text-white hover:bg-white/10 font-medium' }}">
                    <x-ui.icon name="shield-check" :size="18" class="w-5 h-5 shrink-0" />
                    <span>Gate Passes</span>
                </a>
            </li>
            <li class="w-full">
                <a href="/vehicles" class="flex items-center gap-3 px-4 py-2.5 rounded-md text-sm transition duration-150 no-underline {{ request()->is('vehicles*') ? 'bg-secondary text-white font-semibold shadow-sm' : 'text-emerald-100 hover:text-white hover:bg-white/10 font-medium' }}">
                    <x-ui.icon name="car" :size="18" class="w-5 h-5 shrink-0" />
                    <span>Vehicles & RFID</span>
                </a>
            </li>
            <li class="w-full">
                <a href="/pets" class="flex items-center gap-3 px-4 py-2.5 rounded-md text-sm transition duration-150 no-underline {{ request()->is('pets*') ? 'bg-secondary text-white font-semibold shadow-sm' : 'text-emerald-100 hover:text-white hover:bg-white/10 font-medium' }}">
                    <x-ui.icon name="dog" :size="18" class="w-5 h-5 shrink-0" />
                    <span>Pet Registry</span>
                </a>
            </li>
            <li class="w-full">
                <a href="/incidents" class="flex items-center gap-3 px-4 py-2.5 rounded-md text-sm transition duration-150 no-underline {{ request()->is('incidents*') ? 'bg-secondary text-white font-semibold shadow-sm' : 'text-emerald-100 hover:text-white hover:bg-white/10 font-medium' }}">
                    <x-ui.icon name="alert-triangle" :size="18" class="w-5 h-5 shrink-0" />
                    <span>Report Incident</span>
                </a>
            </li>
            <li class="w-full">
                <a href="/documents" class="flex items-center gap-3 px-4 py-2.5 rounded-md text-sm transition duration-150 no-underline {{ request()->is('documents*') ? 'bg-secondary text-white font-semibold shadow-sm' : 'text-emerald-100 hover:text-white hover:bg-white/10 font-medium' }}">
                    <x-ui.icon name="file-text" :size="18" class="w-5 h-5 shrink-0" />
                    <span>Documents & Bylaws</span>
                </a>
            </li>
        </ul>

        {{-- Admin Console Section --}}
        <div class="text-xs uppercase tracking-wider text-emerald-200/70 px-3 pt-4 pb-1 font-bold mt-4">Management & Ops</div>
        <ul class="flex flex-col gap-1 list-none p-0 m-0">
            <li class="w-full">
                <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-2.5 rounded-md text-sm transition duration-150 no-underline {{ request()->is('admin*') ? 'bg-secondary text-white font-semibold shadow-sm' : 'text-emerald-100 hover:text-white hover:bg-white/10 font-medium' }}">
                    <x-ui.icon name="building" :size="18" class="w-5 h-5 shrink-0" />
                    <span>Admin Console</span>
                </a>
            </li>
            <li class="w-full">
                <a href="/guard/verify" class="flex items-center gap-3 px-4 py-2.5 rounded-md text-sm transition duration-150 no-underline {{ request()->is('guard*') ? 'bg-secondary text-white font-semibold shadow-sm' : 'text-emerald-100 hover:text-white hover:bg-white/10 font-medium' }}">
                    <x-ui.icon name="qr-code" :size="18" class="w-5 h-5 shrink-0" />
                    <span>Guardhouse Kiosk</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="px-6 py-4 border-t border-white/10 bg-black/15 flex items-center justify-between">
        <span class="text-xs text-emerald-200/70">Session</span>
        <x-ui.badge variant="outline" class="text-white border-white/30">Resident</x-ui.badge>
    </div>
</aside>
