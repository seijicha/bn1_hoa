<header class="public-navbar">
    <div class="container nav-inner">
        <a href="{{ route('public.landing') }}" class="brand-link" title="Barangay Bagong Nayon 1 Homeowners Association">
            <div class="brand-bn-badge">
                <span>BN</span>
            </div>
            <div class="brand-text">
                <span class="brand-title">Bagong Nayon 1 HOA</span>
                <span class="brand-subtitle">Brgy. Mayamot, Antipolo City</span>
            </div>
        </a>

        <nav class="nav-links" id="publicNavLinks">
            <a href="{{ route('public.landing') }}" class="nav-link {{ request()->routeIs('public.landing') ? 'active' : '' }}">Home</a>
            <a href="{{ route('public.about') }}" class="nav-link {{ request()->routeIs('public.about') ? 'active' : '' }}">About Us</a>
            <a href="{{ route('public.advisories') }}" class="nav-link {{ request()->routeIs('public.advisories') ? 'active' : '' }}">Advisories</a>
            <a href="{{ route('public.amenities') }}" class="nav-link {{ request()->routeIs('public.amenities*') ? 'active' : '' }}">Amenities &amp; Rentals</a>
            <a href="{{ route('public.guest-gate-pass') }}" class="nav-link {{ request()->routeIs('public.guest-gate-pass*') ? 'active' : '' }}">Guest Gate Pass</a>
        </nav>

        <div class="nav-actions">
            <a href="{{ route('public.contact') }}" class="btn btn-contact-pill {{ request()->routeIs('public.contact') ? 'active' : '' }}">
                Contact Us
            </a>
            <a href="{{ route('login') }}" class="btn btn-resident-login">
                Resident Login
            </a>
            <button type="button" class="mobile-nav-toggle" id="publicNavToggle" aria-label="Toggle Navigation">
                <x-ui.icon name="menu" :size="24" />
            </button>
        </div>
    </div>
</header>
