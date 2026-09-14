<div class="card p-8 inquiry-form-card" id="contact-inquiry">
    <div class="section-header mb-6">
        <div class="section-badge">Send a Message</div>
        <h3 class="subsection-title m-0">Public Contact &amp; Inquiry Desk</h3>
        <p class="text-xs text-muted m-0">Send an inquiry directly to the HOA Administration Secretariat. We respond within 1–2 business days.</p>
    </div>

    <form id="publicInquiryForm" onsubmit="return false;">
        @csrf

        <div class="form-row d-grid grid-2 gap-4 mb-4">
            <div class="form-group">
                <label for="inq_name" class="form-label required">Your Full Name</label>
                <input type="text" id="inq_name" name="name" class="form-control" placeholder="e.g. Juan Dela Cruz" required>
            </div>

            <div class="form-group">
                <label for="inq_email" class="form-label required">Email Address</label>
                <input type="email" id="inq_email" name="email" class="form-control" placeholder="juan@example.com" required>
            </div>
        </div>

        <div class="form-row d-grid grid-2 gap-4 mb-4">
            <div class="form-group">
                <label for="inq_phone" class="form-label">Contact Mobile Number</label>
                <input type="tel" id="inq_phone" name="phone" class="form-control" placeholder="09171234567">
            </div>

            <div class="form-group">
                <label for="inq_category" class="form-label required">Inquiry Category</label>
                <select id="inq_category" name="category" class="form-select" required>
                    <option value="general">General Community Inquiry</option>
                    <option value="amenity">Amenity &amp; Venue Rental</option>
                    <option value="dues">Monthly Dues &amp; Billing Verification</option>
                    <option value="stickers">HOA ID &amp; Vehicle RFID Sticker</option>
                    <option value="maintenance">Neighborhood Maintenance &amp; Public Works</option>
                    <option value="security">Security &amp; Traffic Concern</option>
                    <option value="feedback">Resident Feedback / Suggestion</option>
                </select>
            </div>
        </div>

        <div class="form-group mb-4">
            <label for="inq_subject" class="form-label required">Subject / Purpose</label>
            <input type="text" id="inq_subject" name="subject" class="form-control" placeholder="Brief summary of your inquiry..." required>
        </div>

        <div class="form-group mb-6">
            <label for="inq_message" class="form-label required">Message / Inquiries Details</label>
            <textarea id="inq_message" name="message" class="form-textarea" rows="4" placeholder="Please provide complete details so we can assist you appropriately..." required></textarea>
        </div>

        <div class="d-flex items-center justify-between flex-wrap gap-4">
            <span class="text-xs text-muted">
                Your privacy is protected. Communications are handled in accordance with the Data Privacy Act of 2012.
            </span>
            <button type="button" class="btn btn-primary btn-lg" id="submitInquiryBtn">
                Send Message to HOA Office &rarr;
            </button>
        </div>
    </form>
</div>

<!-- Modal: Inquiry Submitted Acknowledgment -->
<div id="inquirySubmittedModal" class="modal-backdrop-custom" style="display: none;">
    <div class="modal-dialog-custom" style="max-width: 480px;">
        <div class="modal-header-custom">
            <div class="d-flex items-center gap-2">
                <div class="brand-logo-icon" style="width: 32px; height: 32px;">
                    <x-ui.icon name="mail-check" :size="20" />
                </div>
                <h3 class="modal-title-custom m-0">Inquiry Received</h3>
            </div>
            <button type="button" class="modal-close-btn" id="closeInquiryModalBtn">
                <x-ui.icon name="x" :size="20" />
            </button>
        </div>
        <div class="modal-body-custom py-6 text-center">
            <p class="text-sm text-muted mb-4">
                Thank you for reaching out to Barangay Bagong Nayon 1 HOA! Your inquiry ticket has been logged with the Secretariat desk. A representative will contact you via email or phone within 1–2 business days.
            </p>
            <div class="p-3 rounded bg-surface border text-xs text-muted mb-4">
                Ticket Reference: <strong class="font-mono text-secondary">INQ-BN1-{{ rand(10000, 99999) }}</strong>
            </div>
            <button type="button" class="btn btn-primary btn-sm" id="dismissInquiryModalBtn">
                Return to Contact Page
            </button>
        </div>
    </div>
</div>
