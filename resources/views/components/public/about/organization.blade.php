<section class="about-section section-organization py-12">
    <div class="container">
        <div class="section-label-group mb-6">
            <span class="section-tag-gold">D. HOA INFORMATION</span>
            <h2 class="section-serif-heading">What the association does for residents</h2>
            <p class="section-serif-desc max-w-3xl">
                Bagong Nayon 1 Homeowners Association, Inc. is a non-stock, non-profit organization registered under HLURB / DHSUD Registration No. HOA-04-2331-R4A. It is funded by monthly association dues and rental income from community facilities, and it reports its finances to the membership each year.
            </p>
        </div>

        <!-- 6 Service Tiles with Amber Icons -->
        <div class="d-grid grid-3 gap-6 mb-10">
            <!-- 1. Peace and Order -->
            <div class="service-feature-card">
                <div class="service-feature-icon">
                    <x-ui.icon name="shield" :size="24" class="text-amber" />
                </div>
                <h4 class="service-feature-title">Peace and order</h4>
                <p class="service-feature-text">
                    Manage 24/7 guardhouse operations, visitor control, roving patrols, and coordination with the barangay and city police.
                </p>
            </div>

            <!-- 2. Common area upkeep -->
            <div class="service-feature-card">
                <div class="service-feature-icon">
                    <x-ui.icon name="wrench" :size="24" class="text-amber" />
                </div>
                <h4 class="service-feature-title">Common area upkeep</h4>
                <p class="service-feature-text">
                    Maintain roads, streetlights, drainage, perimeter fences, and all shared community facilities.
                </p>
            </div>

            <!-- 3. Rules and governance -->
            <div class="service-feature-card">
                <div class="service-feature-icon">
                    <x-ui.icon name="file-text" :size="24" class="text-amber" />
                </div>
                <h4 class="service-feature-title">Rules and governance</h4>
                <p class="service-feature-text">
                    Enforce the deed of restrictions and house rules, mediate disputes, and convene the annual assembly.
                </p>
            </div>

            <!-- 4. Environment and sanitation -->
            <div class="service-feature-card">
                <div class="service-feature-icon">
                    <x-ui.icon name="trees" :size="24" class="text-amber" />
                </div>
                <h4 class="service-feature-title">Environment and sanitation</h4>
                <p class="service-feature-text">
                    Oversee waste collection schedules, tree care, canal declogging, and clean-up drives.
                </p>
            </div>

            <!-- 5. Community programs -->
            <div class="service-feature-card">
                <div class="service-feature-icon">
                    <x-ui.icon name="users" :size="24" class="text-amber" />
                </div>
                <h4 class="service-feature-title">Community programs</h4>
                <p class="service-feature-text">
                    Organize fiestas, sports leagues, medical missions, livelihood classes, and youth activities.
                </p>
            </div>

            <!-- 6. Facility management -->
            <div class="service-feature-card">
                <div class="service-feature-icon">
                    <x-ui.icon name="building" :size="24" class="text-amber" />
                </div>
                <h4 class="service-feature-title">Facility management</h4>
                <p class="service-feature-text">
                    Administer rentals and scheduling for the clubhouse, halls, courts, park, and pool.
                </p>
            </div>
        </div>

        <!-- Bottom Split Card: Services & Community at a glance -->
        <div class="card p-8 about-split-card">
            <div class="d-grid grid-2 gap-8">
                <!-- Left: Services Provided to Residents -->
                <div class="services-provided-col">
                    <h3 class="subsection-serif-title mb-4">Services provided to residents</h3>
                    <div class="services-two-col-bullets">
                        <ul class="about-bullet-list">
                            <li><span class="bullet-dot-amber">&bull;</span> Issuance of digital guest gate passes</li>
                            <li><span class="bullet-dot-amber">&bull;</span> Certificates of residency and good standing</li>
                            <li><span class="bullet-dot-amber">&bull;</span> Vehicle and household helper registration</li>
                            <li><span class="bullet-dot-amber">&bull;</span> Collection of association dues with official receipts</li>
                        </ul>
                        <ul class="about-bullet-list">
                            <li><span class="bullet-dot-amber">&bull;</span> Facility reservation and rental processing</li>
                            <li><span class="bullet-dot-amber">&bull;</span> Community advisories and emergency alerts</li>
                            <li><span class="bullet-dot-amber">&bull;</span> Complaint filing and grievance mediation</li>
                            <li><span class="bullet-dot-amber">&bull;</span> Move-in and move-out clearance</li>
                        </ul>
                    </div>
                </div>

                <!-- Right: Community at a glance Table -->
                <div class="community-glance-col">
                    <h3 class="subsection-serif-title mb-4">Community at a glance</h3>
                    <table class="glance-table">
                        <tbody>
                            <tr>
                                <td class="glance-label">Households</td>
                                <td class="glance-val">1,480 registered households</td>
                            </tr>
                            <tr>
                                <td class="glance-label">Phases</td>
                                <td class="glance-val">4 phases, 27 blocks</td>
                            </tr>
                            <tr>
                                <td class="glance-label">Location</td>
                                <td class="glance-val">Brgy. Mayamot, Antipolo City, Rizal</td>
                            </tr>
                            <tr>
                                <td class="glance-label">Organized</td>
                                <td class="glance-val">1987</td>
                            </tr>
                            <tr>
                                <td class="glance-label">Monthly dues</td>
                                <td class="glance-val">PHP 350 per household</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="mt-6">
                        <a href="{{ route('public.contact') }}" class="btn btn-primary-dark">
                            Contact the HOA office
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
