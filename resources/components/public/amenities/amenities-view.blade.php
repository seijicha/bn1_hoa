<div>
    <!-- Page Header Banner -->
    <x-commons.page-hero tag="AMENITIES & RENTALS" title="Community facilities open to<br>residents and their guests"
        subtitle="Browse the association's halls, courts, and open spaces — including capacity, rates, house rules, and current availability — then reserve a slot through the Resident Portal." />

    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 pt-12 sm:pt-16 pb-20">
        <!-- 1. Our Facilities Grid -->
        <section class="mb-20 sm:mb-24">
            <div class="mb-10 sm:mb-12">
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900 mb-3.5 tracking-tight leading-snug">Our facilities</h2>
                <p class="text-sm sm:text-base text-slate-600 m-0 leading-relaxed max-w-3xl">Rates shown are per four-hour block. Member rates apply to homeowners in good standing.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Facility 1: Main Clubhouse -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-7 flex flex-col shadow-sm transition duration-150 hover:border-slate-300 hover:shadow-md" id="card-clubhouse">
                    <div class="flex items-center justify-between mb-3 flex-wrap gap-2">
                        <h3 class="font-serif text-xl sm:text-2xl font-bold text-slate-900 m-0">Main Clubhouse</h3>
                        <span class="inline-flex items-center bg-primary-light text-primary border border-emerald-200 text-xs font-semibold px-2.5 py-1 rounded-full">Available</span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed mb-5">
                        The heart of community life in Bagong Nayon 1. An air-conditioned venue ideal for birthdays, christenings, small receptions, and association meetings.
                    </p>

                    <div class="flex flex-col gap-2 mb-5">
                        <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="users" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                            <span>150 seated / 220 standing</span>
                        </div>
                        <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="clock" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                            <span>7:00 AM &ndash; 10:00 PM daily</span>
                        </div>
                        <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="tag" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                            <span>PHP 3,500 per 4 hours (members) &bull; PHP 5,500 (non-members)</span>
                        </div>
                        <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="calendar" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                            <span>Availability: Open slots on weekdays; weekends booked until October 5</span>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="text-xs font-bold text-secondary uppercase tracking-wider mb-2.5">AVAILABLE AMENITIES</div>
                        <div class="flex flex-wrap gap-1.5">
                            <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Air-conditioned main hall</span>
                            <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Sound system and projector</span>
                            <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Prep kitchen and pantry</span>
                            <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Male and female restrooms</span>
                            <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">20 parking slots</span>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="text-xs font-bold text-secondary uppercase tracking-wider mb-2.5">RENTAL RULES</div>
                        <ul class="list-none p-0 m-0 flex flex-col gap-2">
                            <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                                <span>Reservation must be filed at least 5 days before the event.</span>
                            </li>
                            <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                                <span>Refundable damage deposit of PHP 2,000 is required.</span>
                            </li>
                            <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                                <span>Music and sound system must be turned down by 10:00 PM.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <x-ui.button type="button" class="w-full text-center" data-action="check-facility" data-facility="clubhouse">
                            Check availability and reserve
                        </x-ui.button>
                    </div>
                </div>

                <!-- Facility 2: Function Hall -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-7 flex flex-col shadow-sm transition duration-150 hover:border-slate-300 hover:shadow-md" id="card-function-hall">
                    <div class="flex items-center justify-between mb-3 flex-wrap gap-2">
                        <h3 class="font-serif text-xl sm:text-2xl font-bold text-slate-900 m-0">Function Hall</h3>
                        <span class="inline-flex items-center bg-primary-light text-primary border border-emerald-200 text-xs font-semibold px-2.5 py-1 rounded-full">Available</span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed mb-5">
                        A versatile multi-purpose hall suitable for committee meetings, workshops, seminars, and family gatherings up to 60 persons.
                    </p>

                    <div class="flex flex-col gap-2 mb-5">
                        <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="users" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                            <span>60 seated / 80 standing</span>
                        </div>
                        <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="clock" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                            <span>8:00 AM &ndash; 9:00 PM daily</span>
                        </div>
                        <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="tag" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                            <span>PHP 1,800 per 4 hours (members) &bull; PHP 3,000 (non-members)</span>
                        </div>
                        <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="calendar" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                            <span>Availability: Open slots throughout the month</span>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="text-xs font-bold text-secondary uppercase tracking-wider mb-2.5">AVAILABLE AMENITIES</div>
                        <div class="flex flex-wrap gap-1.5">
                            <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Ceiling fans and exhaust</span>
                            <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Whiteboard and markers</span>
                            <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Folding tables and chairs</span>
                            <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Restrooms</span>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="text-xs font-bold text-secondary uppercase tracking-wider mb-2.5">RENTAL RULES</div>
                        <ul class="list-none p-0 m-0 flex flex-col gap-2">
                            <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                                <span>Reservation must be filed at least 3 days before the event.</span>
                            </li>
                            <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                                <span>Refundable damage deposit of PHP 1,000 is required.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <x-ui.button type="button" class="w-full text-center" data-action="check-facility" data-facility="function-hall">
                            Check availability and reserve
                        </x-ui.button>
                    </div>
                </div>

                <!-- Facility 3: Basketball Court -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-7 flex flex-col shadow-sm transition duration-150 hover:border-slate-300 hover:shadow-md" id="card-basketball-court">
                    <div class="flex items-center justify-between mb-3 flex-wrap gap-2">
                        <h3 class="font-serif text-xl sm:text-2xl font-bold text-slate-900 m-0">Basketball Court</h3>
                        <span class="inline-flex items-center bg-primary-light text-primary border border-emerald-200 text-xs font-semibold px-2.5 py-1 rounded-full">Available</span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed mb-5">
                        Open-air standard basketball court with fiberglass backboards and perimeter floodlights. Free for casual neighborhood play during day hours.
                    </p>

                    <div class="flex flex-col gap-2 mb-5">
                        <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="clock" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                            <span>6:00 AM &ndash; 9:00 PM daily</span>
                        </div>
                        <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="tag" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                            <span>Free for residents &bull; PHP 500 per hour for exclusive league use</span>
                        </div>
                        <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="calendar" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                            <span>Availability: Open play daily; night games require advance booking</span>
                        </div>
                    </div>

                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <x-ui.button type="button" class="w-full text-center" data-action="check-facility" data-facility="basketball-court">
                            Check availability and reserve
                        </x-ui.button>
                    </div>
                </div>

                <!-- Facility 4: Covered Court -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-7 flex flex-col shadow-sm transition duration-150 hover:border-slate-300 hover:shadow-md" id="card-covered-court">
                    <div class="flex items-center justify-between mb-3 flex-wrap gap-2">
                        <h3 class="font-serif text-xl sm:text-2xl font-bold text-slate-900 m-0">Covered Court</h3>
                        <span class="inline-flex items-center bg-primary-light text-primary border border-emerald-200 text-xs font-semibold px-2.5 py-1 rounded-full">Available</span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed mb-5">
                        A full-size all-weather covered court with bleacher seating, elevated stage, and electronic scoreboard. Used for village assemblies, sports tournaments, and large gatherings.
                    </p>

                    <div class="flex flex-col gap-2 mb-5">
                        <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="users" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                            <span>400 seated bleachers / 600 total</span>
                        </div>
                        <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="clock" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                            <span>6:00 AM &ndash; 10:00 PM daily</span>
                        </div>
                        <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="tag" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                            <span>PHP 2,500 per 4 hours (members) &bull; PHP 4,000 (non-members)</span>
                        </div>
                    </div>

                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <x-ui.button type="button" class="w-full text-center" data-action="check-facility" data-facility="covered-court">
                            Check availability and reserve
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Reservation Checker & Requirements -->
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
                            <div class="text-sm text-slate-600 mt-1">Rate: <span id="previewRate" class="font-medium text-slate-800">PHP 3,500 per 4 hours (members) &bull; PHP 5,500 (non-members)</span></div>
                        </div>

                        <div class="mt-3">
                            <a href="{{ route('login') }}" class="w-full py-3 rounded-lg bg-primary hover:bg-primary-hover text-white font-semibold text-sm transition duration-150 inline-flex items-center justify-center gap-2 shadow-sm">
                                <x-ui.icon name="log-in" :size="16" />
                                <span>Sign in to complete reservation</span>
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Right: Rules & Requirements Sidebar Card -->
                <div class="lg:col-span-5 bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
                    <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-3">REQUIREMENTS</div>
                    <h3 class="font-serif text-xl sm:text-2xl font-bold text-slate-900 mb-2 leading-snug">Reservation requirements</h3>
                    <p class="text-xs text-slate-500 mb-5">Rental guidelines & policy checklist</p>

                    <div class="flex flex-col gap-5">
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-primary-light text-primary flex items-center justify-center shrink-0 font-bold text-xs">1</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900 mb-1">Good standing verification</h4>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">Homeowner account must have no overdue monthly association dues at the time of reservation.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-primary-light text-primary flex items-center justify-center shrink-0 font-bold text-xs">2</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900 mb-1">Advance reservation</h4>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">Submit your request at least 5 business days before the event date to allow processing and schedule clearance.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-primary-light text-primary flex items-center justify-center shrink-0 font-bold text-xs">3</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900 mb-1">Payment and deposit</h4>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">Full rental fee plus security deposit must be settled at least 48 hours before the event.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-primary-light text-primary flex items-center justify-center shrink-0 font-bold text-xs">4</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900 mb-1">Event guest list for gate security</h4>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">For events with 20 or more non-resident guests, submit an attendee list to the Security Office at least 24 hours prior.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
