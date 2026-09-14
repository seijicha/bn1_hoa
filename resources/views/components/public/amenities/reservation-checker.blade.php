<div class="card p-8 mb-10 reservation-checker-card" id="reservation-checker">
    <div class="section-header-row mb-6">
        <div>
            <div class="section-badge">Live Availability &amp; Booking</div>
            <h3 class="section-title m-0">Check Facility Availability &amp; Reserve</h3>
            <p class="section-subtitle">Select a venue, date, and preferred time slot to inspect current slot availability</p>
        </div>
        <div class="auth-notice-pill">
            <x-ui.icon name="lock" :size="16" />
            <span>Booking Confirmation Requires Resident Login</span>
        </div>
    </div>

    <form id="availabilityForm" onsubmit="return false;">
        <div class="form-row d-grid grid-3 gap-4 mb-4">
            <div class="form-group">
                <label for="check_facility" class="form-label required">Select Community Facility</label>
                <select id="check_facility" name="facility" class="form-select" required>
                    <option value="FAC-CLUB-01" data-name="Main Clubhouse Banquet Hall">Main Clubhouse Banquet Hall (200 Pax)</option>
                    <option value="FAC-COURT-02" data-name="Covered Basketball Court">Covered Basketball Court (300 Pax)</option>
                    <option value="FAC-HALL-03" data-name="Multi-Purpose Function Hall">Multi-Purpose Function Hall (100 Pax)</option>
                    <option value="FAC-GAZEBO-04" data-name="Community Gazebo &amp; Picnic Park">Community Gazebo &amp; Picnic Park (50 Pax)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="check_date" class="form-label required">Target Reservation Date</label>
                <input type="date" id="check_date" name="date" class="form-control" value="{{ now()->addDays(3)->format('Y-m-d') }}" min="{{ now()->format('Y-m-d') }}" required>
            </div>

            <div class="form-group">
                <label for="check_slot" class="form-label required">Preferred Time Slot</label>
                <select id="check_slot" name="time_slot" class="form-select" required>
                    <option value="morning">Morning Slot (8:00 AM – 12:00 NN)</option>
                    <option value="afternoon">Afternoon Slot (1:00 PM – 5:00 PM)</option>
                    <option value="evening">Evening Slot (6:00 PM – 10:00 PM)</option>
                    <option value="wholeday">Whole Day (8:00 AM – 10:00 PM)</option>
                </select>
            </div>
        </div>

        <div class="form-row d-grid grid-2 gap-4 mb-6">
            <div class="form-group">
                <label for="check_purpose" class="form-label required">Event Purpose / Nature of Activity</label>
                <select id="check_purpose" name="purpose" class="form-select" required>
                    <option value="birthday">Birthday / Family Anniversary Gathering</option>
                    <option value="wedding">Wedding Reception / Debut</option>
                    <option value="sports">Sports Tournament / Team Practice</option>
                    <option value="meeting">Homeowners Committee / HOA Meeting</option>
                    <option value="seminar">Seminar / Educational Workshop</option>
                    <option value="other">Other Social or Civic Event</option>
                </select>
            </div>

            <div class="form-group">
                <label for="check_duration" class="form-label">Estimated Rental Duration (Hours)</label>
                <input type="number" id="check_duration" name="duration" class="form-control" value="4" min="1" max="14">
            </div>
        </div>

        <!-- Availability Status Display Container -->
        <div id="availabilityStatusBox" class="p-4 rounded mb-6 border bg-surface d-flex items-center justify-between flex-wrap gap-4">
            <div class="d-flex items-center gap-3">
                <div class="status-indicator-icon bg-success-subtle text-success p-2 rounded-full">
                    <x-ui.icon name="check-circle-2" :size="24" />
                </div>
                <div>
                    <h4 class="font-bold text-sm m-0" id="availStatusTitle">Slot Available on Selected Date</h4>
                    <p class="text-xs text-muted m-0" id="availStatusDesc">
                        No conflicting homeowner reservations recorded for this facility and time window.
                    </p>
                </div>
            </div>
            <div class="d-flex items-center gap-2">
                <button type="button" class="btn btn-outline-primary btn-sm" id="checkAvailBtn">
                    Refresh Availability
                </button>
                <button type="button" class="btn btn-primary btn-sm" id="proceedBookingBtn">
                    Proceed to Reserve &rarr;
                </button>
            </div>
        </div>
    </form>

    <!-- Reservation Requirements Checklist -->
    <div class="p-6 rounded bg-subtle border">
        <h4 class="font-bold text-sm mb-3 text-primary">Mandatory Reservation Requirements:</h4>
        <div class="d-grid grid-2 gap-4 text-xs text-muted">
            <div>
                <strong>1. Verified Resident Status:</strong>
                <p>Facility bookings must be contracted by a registered resident or homeowner whose monthly dues are paid up to date.</p>
            </div>
            <div>
                <strong>2. Security Deposit &amp; Lead Time:</strong>
                <p>A 50% downpayment plus the refundable security deposit must be submitted at least 7 days prior to the event date.</p>
            </div>
            <div>
                <strong>3. Event Sound &amp; Curfew Compliance:</strong>
                <p>All amplified music and sound systems must conclude by 10:00 PM in accordance with Antipolo City noise ordinances.</p>
            </div>
            <div>
                <strong>4. Post-Event Cleanup &amp; Hauling:</strong>
                <p>Renting party is responsible for removing all banners, decorations, and outside catering trash bags immediately following the event.</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Authentication Required for Reservation -->
<div id="authRequiredModal" class="modal-backdrop-custom" style="display: none;">
    <div class="modal-dialog-custom" style="max-width: 480px;">
        <div class="modal-header-custom">
            <div class="d-flex items-center gap-2">
                <div class="brand-logo-icon" style="width: 32px; height: 32px;">
                    <x-ui.icon name="lock" :size="18" />
                </div>
                <h3 class="modal-title-custom m-0">Resident Login Required</h3>
            </div>
            <button type="button" class="modal-close-btn" id="closeAuthModalBtn">
                <x-ui.icon name="x" :size="20" />
            </button>
        </div>
        <div class="modal-body-custom text-center py-6">
            <p class="text-sm text-muted mb-4">
                To prevent duplicate bookings and apply official resident discount rates, facility reservations must be submitted through your verified <strong>Resident Portal</strong> account.
            </p>
            <div class="p-4 rounded bg-surface border mb-4 text-left text-xs">
                <div>Selected Facility: <strong id="modalSelectedFacility">Main Clubhouse Banquet Hall</strong></div>
                <div>Date: <strong id="modalSelectedDate">Selected Date</strong></div>
                <div>Time Slot: <strong id="modalSelectedSlot">Morning</strong></div>
            </div>
            <div class="d-flex justify-center gap-3">
                <a href="{{ route('login') }}" class="btn btn-primary" id="continueToLoginBtn">
                    Log In to Continue Reservation &rarr;
                </a>
                <button type="button" class="btn btn-subtle" id="cancelAuthModalBtn">
                    Back to Amenities
                </button>
            </div>
        </div>
    </div>
</div>
