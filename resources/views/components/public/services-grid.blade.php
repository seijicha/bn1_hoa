<section class="services-section">
    <div class="container">
        <div class="section-header text-center mb-8">
            <h2 class="section-title">Community Services</h2>
            <p class="section-subtitle">Access online services for homeowners, residents, and visiting guests</p>
        </div>

        <div class="d-grid grid-3 gap-6">
            <!-- Facility Reservation -->
            <div class="service-card">
                <h3 class="service-title">Amenity & Facility Bookings</h3>
                <p class="service-desc">
                    View rental guidelines, schedules, and hourly rates for the Main Clubhouse Hall, Covered Basketball Court, and Gazebo.
                </p>
                <a href="{{ route('public.guidelines') }}" class="service-link">
                    View Rental Guidelines &rarr;
                </a>
            </div>

            <!-- Digital Gate Pass -->
            <div class="service-card">
                <h3 class="service-title">Visitor Gate Passes</h3>
                <p class="service-desc">
                    Submit guest, delivery driver, or contractor details in advance to generate an entry pass for guardhouse verification.
                </p>
                <a href="{{ route('public.guest-gate-pass') }}" class="service-link">
                    Request Visitor Pass &rarr;
                </a>
            </div>

            <!-- Community Advisories -->
            <div class="service-card">
                <h3 class="service-title">Community Advisories</h3>
                <p class="service-desc">
                    Read official notices from the Board of Directors, maintenance advisories, water schedules, and general assembly announcements.
                </p>
                <a href="{{ route('public.advisories') }}" class="service-link">
                    Browse Advisories &rarr;
                </a>
            </div>
        </div>
    </div>
</section>
