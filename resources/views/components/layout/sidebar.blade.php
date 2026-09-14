<div class="sidebar-overlay"></div>

<aside class="portal-sidebar">
    <a href="/" class="sidebar-brand">
        <div class="brand-logo-icon">
            <x-ui.icon name="landmark" :size="20" />
        </div>
        <div class="sidebar-brand-text">
            <span class="sidebar-brand-name">BN1 HOA Portal</span>
            <span class="sidebar-brand-tag">Bagong Nayon 1</span>
        </div>
    </a>

    <div class="sidebar-menu-wrapper">
        {{-- Resident Navigation Section --}}
        <div class="sidebar-section-title">Resident Services</div>
        <ul class="sidebar-nav-list">
            <li class="sidebar-nav-item">
                <a href="/dashboard" class="sidebar-nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                    <x-ui.icon name="home" :size="18" class="sidebar-nav-icon" />
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="/bookings" class="sidebar-nav-link {{ request()->is('bookings*') ? 'active' : '' }}">
                    <x-ui.icon name="calendar" :size="18" class="sidebar-nav-icon" />
                    <span>Amenity Bookings</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="/gate-passes" class="sidebar-nav-link {{ request()->is('gate-passes*') ? 'active' : '' }}">
                    <x-ui.icon name="shield-check" :size="18" class="sidebar-nav-icon" />
                    <span>Gate Passes</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="/vehicles" class="sidebar-nav-link {{ request()->is('vehicles*') ? 'active' : '' }}">
                    <x-ui.icon name="car" :size="18" class="sidebar-nav-icon" />
                    <span>Vehicles & RFID</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="/pets" class="sidebar-nav-link {{ request()->is('pets*') ? 'active' : '' }}">
                    <x-ui.icon name="dog" :size="18" class="sidebar-nav-icon" />
                    <span>Pet Registry</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="/incidents" class="sidebar-nav-link {{ request()->is('incidents*') ? 'active' : '' }}">
                    <x-ui.icon name="alert-triangle" :size="18" class="sidebar-nav-icon" />
                    <span>Report Incident</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="/documents" class="sidebar-nav-link {{ request()->is('documents*') ? 'active' : '' }}">
                    <x-ui.icon name="file-text" :size="18" class="sidebar-nav-icon" />
                    <span>Documents & Bylaws</span>
                </a>
            </li>
        </ul>

        {{-- Admin Console Section --}}
        <div class="sidebar-section-title mt-4">Management & Ops</div>
        <ul class="sidebar-nav-list">
            <li class="sidebar-nav-item">
                <a href="/admin/dashboard" class="sidebar-nav-link {{ request()->is('admin*') ? 'active' : '' }}">
                    <x-ui.icon name="building" :size="18" class="sidebar-nav-icon" />
                    <span>Admin Console</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="/guard/verify" class="sidebar-nav-link {{ request()->is('guard*') ? 'active' : '' }}">
                    <x-ui.icon name="qr-code" :size="18" class="sidebar-nav-icon" />
                    <span>Guardhouse Kiosk</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <div class="sidebar-role-indicator">
            <span class="text-xs text-light">Session</span>
            <x-ui.badge variant="outline" class="text-white">Resident</x-ui.badge>
        </div>
    </div>
</aside>
