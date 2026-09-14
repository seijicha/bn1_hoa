<section class="office-snippet-section py-8 bg-surface">
    <div class="container">
        <div class="d-grid grid-3 gap-6">
            <!-- Col 1: Office Hours -->
            <div class="card p-6">
                <div class="d-flex items-center gap-3 mb-3">
                    <div class="brand-logo-icon" style="width: 36px; height: 36px;">
                        <x-ui.icon name="clock" :size="20" />
                    </div>
                    <h3 class="card-title m-0">HOA Office Hours</h3>
                </div>
                <p class="text-sm text-muted mb-4">
                    The Administration Office is open for inquiries, dues payments, and RFID sticker processing during:
                </p>
                <div class="schedule-list text-sm">
                    <div class="d-flex justify-between py-1 border-b">
                        <span>Monday &ndash; Friday:</span>
                        <strong>8:00 AM &ndash; 5:00 PM</strong>
                    </div>
                    <div class="d-flex justify-between py-1 border-b">
                        <span>Saturday:</span>
                        <strong>8:00 AM &ndash; 12:00 NN</strong>
                    </div>
                    <div class="d-flex justify-between py-1 text-muted">
                        <span>Sunday &amp; Holidays:</span>
                        <em>Closed</em>
                    </div>
                </div>
            </div>

            <!-- Col 2: Location Information -->
            <div class="card p-6">
                <div class="d-flex items-center gap-3 mb-3">
                    <div class="brand-logo-icon" style="width: 36px; height: 36px;">
                        <x-ui.icon name="map-pin" :size="20" />
                    </div>
                    <h3 class="card-title m-0">Location &amp; Address</h3>
                </div>
                <p class="text-sm text-muted mb-3">
                    Visit us at the heart of our community in Antipolo City:
                </p>
                <address class="text-sm mb-4" style="font-style: normal; line-height: 1.6;">
                    <strong>Bagong Nayon 1 HOA Administration Office</strong><br>
                    Phase 1 Clubhouse Complex, Main Avenue<br>
                    Barangay Bagong Nayon 1, Antipolo City<br>
                    Rizal 1870, Philippines
                </address>
                <a href="{{ route('public.contact') }}" class="btn-link text-sm">View Map &amp; Full Directions &rarr;</a>
            </div>

            <!-- Col 3: Quick Contacts & Hotlines -->
            <div class="card p-6">
                <div class="d-flex items-center gap-3 mb-3">
                    <div class="brand-logo-icon" style="width: 36px; height: 36px;">
                        <x-ui.icon name="phone" :size="20" />
                    </div>
                    <h3 class="card-title m-0">Contact Channels</h3>
                </div>
                <p class="text-sm text-muted mb-3">
                    Reach our administrative desk and round-the-clock village gates:
                </p>
                <ul class="text-sm list-unstyled" style="display: flex; flex-direction: column; gap: 8px;">
                    <li><strong>Admin Office:</strong> (02) 8696-2411</li>
                    <li><strong>Gate 1 Guardhouse (24/7):</strong> 0918-552-1981</li>
                    <li><strong>Official Email:</strong> admin@bagongnayon1hoa.org</li>
                </ul>
                <div class="mt-4">
                    <x-ui.button href="{{ route('public.contact') }}" variant="secondary" size="sm" icon="send">
                        Send Message Online
                    </x-ui.button>
                </div>
            </div>
        </div>
    </div>
</section>
