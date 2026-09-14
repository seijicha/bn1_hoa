<div class="card p-8 gate-pass-form-container" id="request-gate-pass">
    <div class="section-header-row mb-6">
        <div>
            <div class="section-badge">Request Gate Pass</div>
            <h3 class="section-title m-0">Pre-Register Visitor Clearance</h3>
            <p class="section-subtitle">Submit visitor details in advance to speed up guardhouse verification upon arrival</p>
        </div>
        <div>
            <x-ui.button href="{{ route('login') }}" variant="outline" size="sm" icon="key">
                Resident Instant Approval &rarr;
            </x-ui.button>
        </div>
    </div>

    <!-- Resident vs Guest notice -->
    <div class="p-4 rounded bg-subtle border mb-6 d-flex items-center justify-between flex-wrap gap-3">
        <div class="d-flex items-center gap-3">
            <x-ui.icon name="info" :size="20" class="text-secondary" />
            <span class="text-xs text-muted">
                <strong>Homeowners &amp; Residents:</strong> For instant digital pass generation with pre-approved gate entry, please submit via the <strong>Resident Portal</strong>.
            </span>
        </div>
        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Resident Sign-In</a>
    </div>

    <form id="publicGatePassForm" onsubmit="return false;">
        @csrf

        <div class="form-row d-grid grid-2 gap-4 mb-4">
            <div class="form-group">
                <label for="visitor_name" class="form-label required">Visitor / Driver Full Name</label>
                <input type="text" id="visitor_name" name="visitor_name" class="form-control" placeholder="e.g. Juan Dela Cruz" required>
            </div>

            <div class="form-group">
                <label for="contact_number" class="form-label required">Visitor Mobile Number</label>
                <input type="tel" id="contact_number" name="contact_number" class="form-control" placeholder="09171234567" required>
            </div>
        </div>

        <div class="form-row d-grid grid-2 gap-4 mb-4">
            <div class="form-group">
                <label for="host_name" class="form-label required">Host Resident Full Name</label>
                <input type="text" id="host_name" name="host_name" class="form-control" placeholder="e.g. Roberto M. Santos" required>
            </div>

            <div class="form-group">
                <label for="host_block_lot" class="form-label required">Host Household (Phase, Block &amp; Lot)</label>
                <input type="text" id="host_block_lot" name="host_block_lot" class="form-control" placeholder="e.g. Phase 1, Block 4 Lot 12" required>
            </div>
        </div>

        <div class="form-row d-grid grid-3 gap-4 mb-4">
            <div class="form-group">
                <label for="valid_date" class="form-label required">Date of Visit</label>
                <input type="date" id="valid_date" name="valid_date" class="form-control" value="{{ now()->format('Y-m-d') }}" min="{{ now()->format('Y-m-d') }}" required>
            </div>

            <div class="form-group">
                <label for="arrival_time" class="form-label required">Expected Arrival Time</label>
                <input type="time" id="arrival_time" name="arrival_time" class="form-control" value="14:00" required>
            </div>

            <div class="form-group">
                <label for="pass_type" class="form-label required">Visitor Category</label>
                <select id="pass_type" name="pass_type" class="form-select" required>
                    <option value="guest">Personal Guest / Family Visitor</option>
                    <option value="delivery">Courier / E-Commerce Delivery</option>
                    <option value="contractor">Maintenance Contractor / Repair</option>
                    <option value="service">Utility / Transport Vehicle</option>
                </select>
            </div>
        </div>

        <div class="form-row d-grid grid-2 gap-4 mb-4">
            <div class="form-group">
                <label for="vehicle_plate" class="form-label">Vehicle Plate &amp; Model (If driving)</label>
                <input type="text" id="vehicle_plate" name="vehicle_plate" class="form-control" placeholder="e.g. NDK 4821 (Silver Vios)">
            </div>

            <div class="form-group">
                <label for="purpose" class="form-label">Purpose of Visit</label>
                <input type="text" id="purpose" name="purpose" class="form-control" placeholder="e.g. Birthday celebration, Parcel drop-off">
            </div>
        </div>

        <div class="mt-6 d-flex items-center justify-between flex-wrap gap-4">
            <div class="text-xs text-muted">
                All visiting vehicles must adhere to the 20 km/h village speed limit and guardhouse instructions.
            </div>
            <div class="d-flex items-center gap-3">
                <button type="button" class="btn btn-secondary btn-lg" id="submitGatePassBtn">
                    Submit Pre-Registration &rarr;
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Modal: Gate Pass Submission Feedback -->
<div id="gatePassSubmittedModal" class="modal-backdrop-custom" style="display: none;">
    <div class="modal-dialog-custom" style="max-width: 520px;">
        <div class="modal-header-custom">
            <div class="d-flex items-center gap-2">
                <div class="brand-logo-icon" style="width: 32px; height: 32px;">
                    <x-ui.icon name="check-circle-2" :size="20" />
                </div>
                <h3 class="modal-title-custom m-0">Pre-Registration Submitted</h3>
            </div>
            <button type="button" class="modal-close-btn" id="closePassSubmittedModalBtn">
                <x-ui.icon name="x" :size="20" />
            </button>
        </div>
        <div class="modal-body-custom py-6">
            <div class="p-4 rounded bg-surface border mb-4">
                <div class="text-xs text-muted mb-1">Temporary Request Reference:</div>
                <div class="font-bold font-mono text-secondary text-base" id="tempPassRef">REQ-BN1-{{ rand(1000, 9999) }}</div>
                <div class="text-xs text-muted mt-2">
                    Security outposts at Gate 1 and Gate 2 will verify this pre-registration with the host household upon your arrival. Please have a valid government photo ID ready.
                </div>
            </div>

            <div class="p-4 rounded bg-subtle border text-xs text-muted mb-4">
                <strong>Need Instant QR Clearance Without Guard Callback?</strong><br>
                The host resident can confirm this pass immediately through the <a href="{{ route('login') }}" class="text-secondary font-bold">Resident Portal</a> to issue an official instant QR pass.
            </div>

            <div class="d-flex justify-end gap-2">
                <button type="button" class="btn btn-primary btn-sm" id="dismissPassModalBtn">
                    Got it, Thank You
                </button>
            </div>
        </div>
    </div>
</div>
