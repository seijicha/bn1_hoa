<header
    class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-40 shadow-xs"
    data-admin-topbar>
    <!-- Left: Hamburger & Context / Breadcrumb -->
    <div class="flex items-center gap-3">
        <!-- Mobile Sidebar Toggle -->
        <button type="button"
            class="lg:hidden p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition duration-150 cursor-pointer border-0 bg-transparent flex items-center justify-center"
            data-toggle="sidebar" aria-label="Toggle Sidebar Menu">
            <x-ui.icon name="menu" :size="20" />
        </button>

        <!-- Context / Title -->
        <div class="hidden sm:flex items-center gap-2 text-xs font-medium text-slate-500">
            <span class="font-semibold text-slate-800">Admin Console</span>
            <x-ui.icon name="chevron-right" :size="12" class="text-slate-400" />
            <span class="text-primary font-semibold">@yield('page_title', 'Dashboard')</span>
        </div>
    </div>

    <!-- Right: Manila Date/Time, Notifications & Profile Only Icon Dropdown -->
    <div class="flex items-center gap-3">
        <!-- Live Manila Date & Time Badge -->
        <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-600"
            data-live-clock="Asia/Manila">
            <x-ui.icon name="calendar" :size="14" class="text-slate-400" />
            <span class="font-medium text-slate-700" data-clock-date>{{ now('Asia/Manila')->format('M j, Y') }}</span>
            <span class="text-slate-300">&bull;</span>
            <x-ui.icon name="clock" :size="14" class="text-primary" />
            <span class="tabular-nums font-semibold text-slate-800"
                data-clock-time>{{ now('Asia/Manila')->format('h:i:s A') }}</span>
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">PHT</span>
        </div>

        <!-- Notifications / Pending Alerts Trigger -->
        <button type="button"
            class="relative p-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition duration-150 cursor-pointer border-0 bg-transparent flex items-center justify-center"
            title="Pending approvals and alerts">
            <x-ui.icon name="bell" :size="18" />
            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-500 ring-2 ring-white"></span>
        </button>

        <!-- Reusable Profile Dropdown UI Component (Icon Only Trigger) -->
        @auth
            <x-ui.dropdown align="right" width="w-64" :headerTitle="auth()->user()->name"
                :headerRole="auth()->user()->roleLabel()" :headerSubtitle="auth()->user()->email ?? auth()->user()->username" :items="[
                ['label' => 'Account Profile', 'href' => '#', 'icon' => 'user'],
            ]">
                <x-slot:trigger>
                    <button type="button"
                        class="w-8 h-8 rounded-full bg-primary/10 text-primary hover:bg-primary hover:text-white flex items-center justify-center transition duration-150 cursor-pointer border border-primary/20 shadow-xs"
                        title="{{ auth()->user()->name }} ({{ auth()->user()->roleLabel() }})"
                        aria-label="User profile menu">
                        <x-ui.icon name="user" :size="16" />
                    </button>
                </x-slot:trigger>

                <!-- Sign Out Action Form -->
                <div class="p-1.5">
                    <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-red-600 hover:bg-red-50 transition duration-150 cursor-pointer border-0 bg-transparent text-left">
                            <x-ui.icon name="log-out" :size="15" class="text-red-500 shrink-0" />
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </x-ui.dropdown>
        @endauth
    </div>
</header>