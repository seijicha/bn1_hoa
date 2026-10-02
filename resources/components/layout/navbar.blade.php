<header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-40" data-portal-topbar>
    <div class="flex items-center gap-3">
        <button type="button" class="bg-transparent border-0 text-slate-700 hover:bg-slate-100 cursor-pointer p-2 rounded-md flex items-center justify-center transition duration-150" data-toggle="sidebar" aria-label="Toggle Sidebar">
            <x-ui.icon name="menu" :size="20" />
        </button>
        <a href="{{ route('resident.dashboard') }}" class="flex items-center gap-2.5 no-underline text-inherit">
            <img src="{{ asset('logo.png') }}" alt="Bagong Nayon 1 HOA Logo" class="h-8 w-auto object-contain rounded-sm">
            <span class="font-semibold text-primary text-sm sm:text-base">Barangay Bagong Nayon 1 HOA Portal</span>
        </a>
    </div>

    <div class="flex items-center gap-4">
        @auth
            <div class="flex items-center gap-3 px-2 py-1 rounded-md hover:bg-slate-50 transition duration-150 cursor-pointer" data-user-profile>
                <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-xs shadow-sm">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="flex flex-col">
                    <span class="text-sm font-semibold text-slate-800 leading-tight">{{ auth()->user()->name }}</span>
                    <span class="text-xs text-slate-500 leading-none">
                        @if(auth()->user()->roles ?? false)
                            {{ auth()->user()->roles->first()->name ?? 'Member' }}
                        @else
                            Resident
                        @endif
                    </span>
                </div>
            </div>
        @else
            <div class="flex items-center gap-2">
                <x-ui.button :href="route('public.guest-gate-pass')" variant="outline-secondary" size="sm" icon="shield">
                    Guest Pass
                </x-ui.button>
                <x-ui.button href="/login" variant="primary" size="sm" icon="user">
                    Resident Login
                </x-ui.button>
            </div>
        @endauth
    </div>
</header>
