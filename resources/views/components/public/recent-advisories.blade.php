<section class="py-8 bg-subtle">
    <div class="container">
        <div class="section-header-row mb-6">
            <div>
                <h2 class="section-title">Latest Announcements</h2>
                <p class="section-subtitle">Official updates from the BN1 HOA Administration</p>
            </div>
            <a href="{{ route('public.advisories') }}" class="btn btn-outline-primary btn-sm">
                View All Announcements
            </a>
        </div>

        <div class="d-grid grid-2 gap-4">
            <div class="advisory-item">
                <div class="advisory-meta-line">
                    <span class="category">General Assembly</span> · Posted {{ now()->subDays(2)->format('M d, Y') }}
                </div>
                <h3 class="advisory-title">Annual General Homeowners Meeting & Election of Officers</h3>
                <p class="advisory-body text-sm text-muted">
                    All homeowners and authorized representatives are invited to attend the Annual General Assembly at
                    the BN1 Clubhouse on Saturday at 9:00 AM.
                </p>
                <div class="text-xs text-muted">
                    Venue: BN1 Main Clubhouse Hall
                </div>
            </div>

            <div class="advisory-item urgent">
                <div class="advisory-meta-line">
                    <span class="category">Maintenance Notice</span> · Posted {{ now()->subDays(5)->format('M d, Y') }}
                </div>
                <h3 class="advisory-title">Scheduled Water Tank Cleaning & Pipeline Flushing</h3>
                <p class="advisory-body text-sm text-muted">
                    Temporary low water pressure is expected this Thursday from 1:00 PM to 5:00 PM due to standard
                    quarterly sanitation of the overhead reservoir.
                </p>
                <div class="text-xs text-muted">
                    Affected: Phase 1 & Phase 2 Blocks 1 to 14
                </div>
            </div>
        </div>
    </div>
</section>