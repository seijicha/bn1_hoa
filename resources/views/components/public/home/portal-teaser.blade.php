<section class="portal-teaser-section py-8">
    <div class="container">
        <div class="portal-teaser-card">
            <div class="portal-teaser-content">
                <div class="section-badge">Exclusive for Homeowners</div>
                <h2 class="section-title">Are You a Registered Resident of Bagong Nayon 1?</h2>
                <p class="section-lead mb-6">
                    The private <strong>Resident Portal</strong> gives verified homeowners and household members 24/7 self-service access to your HOA account, billing statements, and community services.
                </p>

                <div class="portal-features-grid">
                    <div class="portal-feature-item">
                        <div class="feature-icon">
                            <x-ui.icon name="credit-card" :size="20" />
                        </div>
                        <div>
                            <h4>Association Dues &amp; Billing</h4>
                            <p>View monthly statements of account, payment histories, and official receipts.</p>
                        </div>
                    </div>

                    <div class="portal-feature-item">
                        <div class="feature-icon">
                            <x-ui.icon name="calendar-check" :size="20" />
                        </div>
                        <div>
                            <h4>Facility Reservations</h4>
                            <p>Book the clubhouse or covered court with real-time calendar availability.</p>
                        </div>
                    </div>

                    <div class="portal-feature-item">
                        <div class="feature-icon">
                            <x-ui.icon name="key-round" :size="20" />
                        </div>
                        <div>
                            <h4>Pre-Approved Visitor Passes</h4>
                            <p>Generate instant QR gate passes for family, friends, and regular deliveries.</p>
                        </div>
                    </div>

                    <div class="portal-feature-item">
                        <div class="feature-icon">
                            <x-ui.icon name="message-square" :size="20" />
                        </div>
                        <div>
                            <h4>Incident &amp; Service Tickets</h4>
                            <p>Report streetlight outages, drainage issues, or security concerns directly.</p>
                        </div>
                    </div>
                </div>

                <div class="portal-cta-row mt-8">
                    <x-ui.button href="{{ route('login') }}" variant="primary" size="lg" icon="log-in">
                        Log In to Resident Portal
                    </x-ui.button>
                    <span class="text-sm text-muted">
                        First time logging in? Contact the HOA Administration Office for your account verification credentials.
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>
