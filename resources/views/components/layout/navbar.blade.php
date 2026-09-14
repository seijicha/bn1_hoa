<header class="portal-topbar">
    <div class="topbar-left">
        <button type="button" class="sidebar-toggle-btn" data-toggle="sidebar" aria-label="Toggle Sidebar">
            <x-ui.icon name="menu" :size="20" />
        </button>
        <span class="font-semibold text-primary">Barangay Bagong Nayon 1 HOA Portal</span>
    </div>

    <div class="topbar-right">
        @auth
            <div class="user-profile-menu">
                <div class="avatar-circle">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="user-info-text">
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span class="user-role-label">
                        @if(auth()->user()->roles ?? false)
                            {{ auth()->user()->roles->first()->name ?? 'Member' }}
                        @else
                            Resident
                        @endif
                    </span>
                </div>
            </div>
        @else
            <div class="d-flex items-center gap-2">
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
