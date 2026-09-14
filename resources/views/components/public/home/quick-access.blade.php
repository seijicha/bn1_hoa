<section class="section-quick-access py-12 bg-mint-subtle">
    <div class="container">
        <div class="section-header-simple mb-8">
            <div class="section-micro-label">QUICK ACCESS</div>
            <h2 class="serif-section-title m-0">Public services and information</h2>
        </div>

        <div class="quick-access-3x2-grid">
            <!-- Card 1: About Us -->
            <div class="service-tile-card">
                <div class="tile-icon-orange">
                    <x-ui.icon name="info" :size="22" />
                </div>
                <h3 class="tile-title">About Us</h3>
                <p class="tile-desc">
                    History, mission and vision, officers, and what the association does.
                </p>
                <a href="{{ route('public.about') }}" class="tile-action-link">
                    Open page &rarr;
                </a>
            </div>

            <!-- Card 2: Advisories -->
            <div class="service-tile-card">
                <div class="tile-icon-orange">
                    <x-ui.icon name="megaphone" :size="22" />
                </div>
                <h3 class="tile-title">Advisories</h3>
                <p class="tile-desc">
                    Announcements, maintenance schedules, security bulletins, and events.
                </p>
                <a href="{{ route('public.advisories') }}" class="tile-action-link">
                    Open page &rarr;
                </a>
            </div>

            <!-- Card 3: Amenities & Rentals -->
            <div class="service-tile-card">
                <div class="tile-icon-orange">
                    <x-ui.icon name="building-2" :size="22" />
                </div>
                <h3 class="tile-title">Amenities &amp; Rentals</h3>
                <p class="tile-desc">
                    Clubhouse, halls, courts, pool and park with rates and availability.
                </p>
                <a href="{{ route('public.amenities') }}" class="tile-action-link">
                    Open page &rarr;
                </a>
            </div>

            <!-- Card 4: Guest Gate Pass -->
            <div class="service-tile-card">
                <div class="tile-icon-orange">
                    <x-ui.icon name="qr-code" :size="22" />
                </div>
                <h3 class="tile-title">Guest Gate Pass</h3>
                <p class="tile-desc">
                    How visitor passes are requested, verified, and scanned at the gate.
                </p>
                <a href="{{ route('public.guest-gate-pass') }}" class="tile-action-link">
                    Open page &rarr;
                </a>
            </div>

            <!-- Card 5: Contact Us -->
            <div class="service-tile-card">
                <div class="tile-icon-orange">
                    <x-ui.icon name="phone" :size="22" />
                </div>
                <h3 class="tile-title">Contact Us</h3>
                <p class="tile-desc">
                    Office address, hotlines, department schedules, and FAQs.
                </p>
                <a href="{{ route('public.contact') }}" class="tile-action-link">
                    Open page &rarr;
                </a>
            </div>

            <!-- Card 6: Resident Login (Highlighted Warm Sand Card) -->
            <div class="service-tile-card tile-card-highlighted">
                <div class="tile-icon-orange">
                    <x-ui.icon name="log-in" :size="22" />
                </div>
                <h3 class="tile-title">Resident Login</h3>
                <p class="tile-desc">
                    Private portal for gate passes, reservations, and dues records.
                </p>
                <a href="{{ route('login') }}" class="tile-action-link">
                    Sign in &rarr;
                </a>
            </div>
        </div>
    </div>
</section>
