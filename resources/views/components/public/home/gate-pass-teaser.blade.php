<section class="gate-pass-teaser-section py-8">
    <div class="container">
        <div class="gate-pass-teaser-box">
            <div class="teaser-text-side">
                <div class="section-badge">Neighborhood Security</div>
                <h2 class="section-title text-white">Digital Guest &amp; Visitor Gate Pass System</h2>
                <p class="teaser-description">
                    To maintain neighborhood safety, reduce queue delays at security outposts, and provide transparent visitor logging, Barangay Bagong Nayon 1 utilizes an online gate pass verification procedure for all non-resident guests, delivery services, and contractors.
                </p>
                <div class="teaser-steps-mini">
                    <div class="mini-step">
                        <span class="step-num">1</span>
                        <span>Pre-register Visitor Details</span>
                    </div>
                    <div class="mini-step">
                        <span class="step-num">2</span>
                        <span>Instant Digital Code</span>
                    </div>
                    <div class="mini-step">
                        <span class="step-num">3</span>
                        <span>Guard Clearance at Gate</span>
                    </div>
                </div>
                <div class="d-flex items-center gap-3 mt-6">
                    <x-ui.button href="{{ route('public.guest-gate-pass') }}" variant="secondary" size="md" icon="shield">
                        Read Guidelines &amp; Request Pass
                    </x-ui.button>
                    <a href="{{ route('login') }}" class="text-white text-sm font-semibold underline-link">
                        Residents: Issue Verified Pass via Portal &rarr;
                    </a>
                </div>
            </div>

            <div class="teaser-preview-side">
                <div class="mockup-pass-card">
                    <div class="mockup-pass-top">
                        <div class="mockup-logo-line">
                            <x-ui.icon name="shield" :size="18" />
                            <span>BN1 HOA GATE CLEARANCE</span>
                        </div>
                        <span class="mockup-status-badge">PASS READY</span>
                    </div>
                    <div class="mockup-pass-body">
                        <div class="mockup-ref-no">GP-2026-0914-0821</div>
                        <div class="mockup-grid">
                            <div>
                                <small>Visitor Name:</small>
                                <strong>Juan Dela Cruz</strong>
                            </div>
                            <div>
                                <small>Destination:</small>
                                <strong>Block 4 Lot 12, Ph 1</strong>
                            </div>
                            <div>
                                <small>Visit Date:</small>
                                <strong>Today, Valid Until 10PM</strong>
                            </div>
                            <div>
                                <small>Entry Gate:</small>
                                <strong>Gate 1 (Main Blvd)</strong>
                            </div>
                        </div>
                    </div>
                    <div class="mockup-pass-footer">
                        <x-ui.icon name="qr-code" :size="36" />
                        <span class="text-xs">Present QR or Code at Guardhouse</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
