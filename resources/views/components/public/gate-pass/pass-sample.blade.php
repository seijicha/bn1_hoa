<div class="card p-6 mb-8 sample-pass-container">
    <div class="d-flex justify-between items-center flex-wrap gap-4 mb-4">
        <div>
            <div class="section-badge">Digital Verification Standard</div>
            <h3 class="subsection-title m-0">Official Digital Gate Pass Sample</h3>
            <p class="text-xs text-muted m-0">This is how a verified digital pass looks when presented to the guardhouse on a smartphone</p>
        </div>
        <div class="pass-indicator-badge">
            <span class="pulse-dot"></span>
            <span>QR Scannable Standard</span>
        </div>
    </div>

    <div class="digital-pass-card mx-auto">
        <!-- Pass Header -->
        <div class="digital-pass-header">
            <div class="d-flex items-center gap-3">
                <div class="brand-logo-icon" style="width: 32px; height: 32px; font-size: 1rem;">
                    <x-ui.icon name="shield" :size="18" />
                </div>
                <div>
                    <h4 class="m-0 text-sm font-bold text-white">Barangay Bagong Nayon 1 HOA</h4>
                    <span class="text-xs text-white-50">Antipolo City &bull; Guardhouse Ingress Clearance</span>
                </div>
            </div>
            <span class="digital-pass-status verified">VERIFIED / ACTIVE</span>
        </div>

        <!-- Pass Reference Banner -->
        <div class="digital-pass-ref-bar">
            <span>Pass Reference Number:</span>
            <strong>GP-2026-0914-0821</strong>
        </div>

        <!-- Pass Body Grid -->
        <div class="digital-pass-body">
            <div class="pass-info-grid">
                <div class="pass-field">
                    <span class="field-label">Guest / Visitor Name:</span>
                    <strong class="field-val">Juan Miguel Dela Cruz</strong>
                </div>

                <div class="pass-field">
                    <span class="field-label">Resident / Host Name:</span>
                    <strong class="field-val">Roberto M. Santos (Blk 4 Lot 12, Phase 1)</strong>
                </div>

                <div class="pass-field">
                    <span class="field-label">Visit Date:</span>
                    <strong class="field-val">{{ now()->format('F d, Y') }}</strong>
                </div>

                <div class="pass-field">
                    <span class="field-label">Expected Arrival Time:</span>
                    <strong class="field-val">2:30 PM (Valid until 10:00 PM)</strong>
                </div>

                <div class="pass-field">
                    <span class="field-label">Purpose of Visit:</span>
                    <strong class="field-val">Personal Family Visit &bull; Social</strong>
                </div>

                <div class="pass-field">
                    <span class="field-label">Vehicle Information:</span>
                    <strong class="field-val">Toyota Vios &bull; Plate No: NDK-4821 (Silver)</strong>
                </div>
            </div>

            <!-- QR Code Section -->
            <div class="pass-qr-box text-center">
                <div class="qr-placeholder-wrapper">
                    <!-- SVG QR Code -->
                    <svg class="qr-svg" viewBox="0 0 100 100" width="120" height="120" fill="currentColor">
                        <!-- Top-Left Target -->
                        <rect x="5" y="5" width="30" height="30" rx="3" fill="none" stroke="currentColor" stroke-width="5" />
                        <rect x="13" y="13" width="14" height="14" />
                        <!-- Top-Right Target -->
                        <rect x="65" y="5" width="30" height="30" rx="3" fill="none" stroke="currentColor" stroke-width="5" />
                        <rect x="73" y="13" width="14" height="14" />
                        <!-- Bottom-Left Target -->
                        <rect x="5" y="65" width="30" height="30" rx="3" fill="none" stroke="currentColor" stroke-width="5" />
                        <rect x="13" y="73" width="14" height="14" />
                        <!-- Data Dots Pattern -->
                        <rect x="42" y="10" width="6" height="6" />
                        <rect x="52" y="15" width="6" height="6" />
                        <rect x="45" y="25" width="6" height="6" />
                        <rect x="10" y="45" width="6" height="6" />
                        <rect x="25" y="45" width="6" height="6" />
                        <rect x="45" y="45" width="10" height="10" />
                        <rect x="62" y="45" width="6" height="6" />
                        <rect x="75" y="45" width="6" height="6" />
                        <rect x="42" y="62" width="6" height="6" />
                        <rect x="55" y="70" width="6" height="6" />
                        <rect x="70" y="65" width="6" height="6" />
                        <rect x="85" y="75" width="6" height="6" />
                        <rect x="45" y="85" width="6" height="6" />
                        <rect x="65" y="85" width="8" height="8" />
                    </svg>
                </div>
                <div class="qr-note text-xs mt-2 font-mono">SCAN AT GATE 1 OR GATE 2</div>
            </div>
        </div>

        <div class="digital-pass-footer">
            <span>Entry Permitted via: <strong>Gate 1 (Main Ave) &bull; Gate 2 (Phase 2)</strong></span>
            <span class="text-xs text-muted">Issued by BN1 HOA Security Administration</span>
        </div>
    </div>
</div>
