<!-- Advisory Details Modal -->
<div id="advisoryDetailsModal" class="modal-backdrop-custom" style="display: none;">
    <div class="modal-dialog-custom">
        <div class="modal-header-custom">
            <div>
                <span class="advisory-modal-badge" id="modalCategory">Category</span>
                <h3 class="modal-title-custom m-0 mt-1" id="modalTitle">Advisory Title</h3>
                <div class="text-xs text-muted mt-1" id="modalMeta">Office &bull; Date</div>
            </div>
            <button type="button" class="modal-close-btn" id="closeAdvisoryModalBtn" aria-label="Close modal">
                <x-ui.icon name="x" :size="20" />
            </button>
        </div>

        <div class="modal-body-custom">
            <!-- Schedule, Venue, Affected Grid -->
            <div class="advisory-modal-highlights mb-4">
                <div class="highlight-item" id="modalScheduleWrapper">
                    <span class="highlight-label"><x-ui.icon name="calendar" :size="14" /> Schedule:</span>
                    <span class="highlight-value" id="modalSchedule">--</span>
                </div>
                <div class="highlight-item" id="modalVenueWrapper">
                    <span class="highlight-label"><x-ui.icon name="map-pin" :size="14" /> Venue:</span>
                    <span class="highlight-value" id="modalVenue">--</span>
                </div>
                <div class="highlight-item" id="modalAffectedWrapper">
                    <span class="highlight-label"><x-ui.icon name="alert-circle" :size="14" /> Affected Area:</span>
                    <span class="highlight-value" id="modalAffected">--</span>
                </div>
            </div>

            <hr class="my-4">

            <!-- Full Announcement Body -->
            <div class="advisory-modal-text" id="modalContent">
                Announcement details will appear here.
            </div>

            <!-- Official Signoff -->
            <div class="advisory-signoff mt-6 p-4 rounded bg-surface border">
                <div class="text-xs font-semibold text-muted text-uppercase mb-1">Official Issuance Notice</div>
                <div class="text-sm font-bold" id="modalSignoffOffice">HOA Administration Office</div>
                <div class="text-xs text-muted">Barangay Bagong Nayon 1 Homeowners Association &bull; Antipolo City, Rizal</div>
            </div>
        </div>

        <div class="modal-footer-custom">
            <button type="button" class="btn btn-subtle btn-sm" id="closeAdvisoryModalFooterBtn">Close</button>
        </div>
    </div>
</div>
