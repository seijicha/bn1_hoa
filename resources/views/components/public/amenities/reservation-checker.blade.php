<section class="mb-20 pt-16 sm:pt-20 border-t border-slate-200" id="reservation-checker">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left: Interactive Reservation Form Card -->
        <div class="lg:col-span-7 bg-white border border-slate-200 rounded-2xl p-6 sm:p-9 shadow-sm">
            <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-3">RESERVATION</div>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900 mb-3.5 leading-snug">Check a facility and start a rental request</h2>
            <p class="text-sm text-slate-500 leading-relaxed mb-8">
                Browsing availability is open to everyone. Submitting a reservation requires a verified resident account.
            </p>

            <form onsubmit="return false;" class="flex flex-col gap-5">
                <!-- Facility Selector -->
                <div class="flex flex-col gap-1.5">
                    <label for="rentalFacilitySelect" class="text-sm font-semibold text-slate-700">Facility</label>
                    <select id="rentalFacilitySelect" class="w-full border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-slate-900 bg-white outline-none transition focus:border-primary focus:ring-2 focus:ring-primary">
                        <option value="clubhouse" data-name="Main Clubhouse" data-rate="PHP 3,500 per 4 hours (members) • PHP 5,500 (non-members)" data-note="Open slots on weekdays; weekends booked until October 5">Main Clubhouse &mdash; Available</option>
                        <option value="function-hall" data-name="Function Hall" data-rate="PHP 1,800 per 4 hours (members) • PHP 3,000 (non-members)" data-note="Open slots throughout the month">Function Hall &mdash; Available</option>
                        <option value="basketball-court" data-name="Basketball Court" data-rate="Free for residents • PHP 500 per hour for exclusive league use" data-note="Open play daily; night games require advance booking">Basketball Court &mdash; Available</option>
                        <option value="covered-court" data-name="Covered Court" data-rate="PHP 2,500 per 4 hours (members) • PHP 4,000 (non-members)" data-note="Open for community and private event bookings">Covered Court &mdash; Available</option>
                    </select>
                </div>

                <!-- Date & Duration Row -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="rentalDateInput" class="text-sm font-semibold text-slate-700">Date of use</label>
                        <input type="date" id="rentalDateInput" class="w-full border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-slate-900 bg-white outline-none transition focus:border-primary focus:ring-2 focus:ring-primary" value="{{ now()->addDays(3)->format('Y-m-d') }}" min="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="rentalDurationSelect" class="text-sm font-semibold text-slate-700">Rental duration</label>
                        <select id="rentalDurationSelect" class="w-full border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-slate-900 bg-white outline-none transition focus:border-primary focus:ring-2 focus:ring-primary">
                            <option value="4 hours">4 hours</option>
                            <option value="8 hours">8 hours</option>
                            <option value="Full day (12 hours)">Full day (12 hours)</option>
                        </select>
                    </div>
                </div>

                <!-- Available Time Slots -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-semibold text-slate-700">Available time slots</label>
                    <div class="flex flex-wrap gap-2 mt-1" id="timeSlotsGroup">
                        <button type="button" class="px-3.5 py-2 rounded-md text-xs sm:text-sm font-semibold border border-primary bg-primary text-white cursor-pointer transition" data-slot="6:00 AM – 10:00 AM" data-active="true">6:00 AM &ndash; 10:00 AM</button>
                        <button type="button" class="px-3.5 py-2 rounded-md text-xs sm:text-sm font-medium border border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:bg-slate-50 cursor-pointer transition" data-slot="10:00 AM – 2:00 PM" data-active="false">10:00 AM &ndash; 2:00 PM</button>
                        <button type="button" class="px-3.5 py-2 rounded-md text-xs sm:text-sm font-medium border border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:bg-slate-50 cursor-pointer transition" data-slot="2:00 PM – 6:00 PM" data-active="false">2:00 PM &ndash; 6:00 PM</button>
                        <button type="button" class="px-3.5 py-2 rounded-md text-xs sm:text-sm font-medium border border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:bg-slate-50 cursor-pointer transition" data-slot="6:00 PM – 10:00 PM" data-active="false">6:00 PM &ndash; 10:00 PM</button>
                    </div>
                </div>

                <!-- Purpose of Rental -->
                <div class="flex flex-col gap-1.5">
                    <label for="rentalPurposeInput" class="text-sm font-semibold text-slate-700">Purpose of rental</label>
                    <textarea id="rentalPurposeInput" class="w-full border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-slate-900 bg-white outline-none transition focus:border-primary focus:ring-2 focus:ring-primary resize-y" placeholder="e.g. Birthday celebration for 80 guests" rows="3"></textarea>
                </div>

                <!-- Availability Preview Box -->
                <div class="bg-primary-light rounded-xl p-5 sm:p-6 flex flex-col gap-1.5 mt-2 border border-emerald-100">
                    <div class="font-bold text-primary text-sm">Availability preview</div>
                    <div class="text-sm text-slate-700 font-medium" id="previewHeadline">Main Clubhouse &middot; 6:00 AM &ndash; 10:00 AM &middot; 4 hours</div>
                    <div class="text-sm text-slate-600">Status: <span class="text-emerald-600 font-semibold">Available</span> &mdash; <span id="previewNote">Open slots on weekdays; weekends booked until October 5</span></div>
                    <div class="text-sm text-slate-600">Rate: <span id="previewRate">PHP 3,500 per 4 hours (members) &bull; PHP 5,500 (non-members)</span></div>
                </div>

                <!-- Action Button -->
                <div class="mt-2">
                    <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 bg-accent hover:bg-accent-hover text-white py-3.5 px-4 rounded-lg font-semibold text-sm sm:text-base transition no-underline shadow-sm hover:shadow-md">
                        <x-ui.icon name="lock" :size="16" />
                        <span>Sign in to submit this reservation</span>
                    </a>
                    <p class="text-xs text-slate-500 text-center mt-3 mb-0">
                        Reservations are verified against your household record, so a resident login is required.
                    </p>
                </div>
            </form>
        </div>

        <!-- Right: Stacked Sidebar Info Cards -->
        <div class="lg:col-span-5 flex flex-col gap-6">
            <!-- Card 1: Reservation Requirements -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-7 shadow-sm">
                <h3 class="font-serif text-lg sm:text-xl font-bold text-slate-900 mt-0 mb-5">Reservation requirements</h3>
                <ul class="list-none p-0 m-0 flex flex-col gap-3.5">
                    <li class="flex items-start gap-3 text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="16" class="text-accent shrink-0 relative top-0.5" />
                        <span>Valid HOA membership in good standing, or an endorsement from a resident for non-members</span>
                    </li>
                    <li class="flex items-start gap-3 text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="16" class="text-accent shrink-0 relative top-0.5" />
                        <span>Accomplished facility reservation form submitted at least 5 days before the event</span>
                    </li>
                    <li class="flex items-start gap-3 text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="16" class="text-accent shrink-0 relative top-0.5" />
                        <span>Full rental payment and a refundable damage deposit</span>
                    </li>
                    <li class="flex items-start gap-3 text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="16" class="text-accent shrink-0 relative top-0.5" />
                        <span>Copy of a valid government-issued ID of the requesting party</span>
                    </li>
                    <li class="flex items-start gap-3 text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="16" class="text-accent shrink-0 relative top-0.5" />
                        <span>List of expected guests for events exceeding 100 persons</span>
                    </li>
                </ul>
            </div>

            <!-- Card 2: Rental Guidelines -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-7 shadow-sm">
                <h3 class="font-serif text-lg sm:text-xl font-bold text-slate-900 mt-0 mb-5">Rental guidelines</h3>
                <ul class="list-disc pl-5 m-0 flex flex-col gap-3 text-sm text-slate-600 leading-relaxed">
                    <li>Reservations are confirmed on a first-come, first-served basis after payment.</li>
                    <li>Cancellations made less than 48 hours before the booking forfeit 50% of the rental fee.</li>
                    <li>Community events called by the Board take priority over private bookings.</li>
                    <li>Amplified sound is prohibited after 10:00 PM in compliance with the city noise ordinance.</li>
                    <li>The renting party is responsible for any damage to the facility and its equipment.</li>
                    <li>Setup and cleanup time must be included in the booked duration.</li>
                </ul>
            </div>
        </div>
    </div>
</section>
