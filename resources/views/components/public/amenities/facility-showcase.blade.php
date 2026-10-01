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
                        <span>Music and amplified sound must be turned off by 10:00 PM.</span>
                    </li>
                    <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                        <span>Venue must be cleared and cleaned within one hour after the event.</span>
                    </li>
                </ul>
            </div>

            <div class="mt-auto pt-4">
                <x-ui.button type="button" variant="primary" class="w-full btn-check-facility" data-action="check-facility" data-facility="clubhouse">
                    Check availability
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
                A flexible, well-lit hall attached to the clubhouse for seminars, trainings, showers, and intimate gatherings.
            </p>

            <div class="flex flex-col gap-2 mb-5">
                <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                    <x-ui.icon name="users" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                    <span>80 seated</span>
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
                    <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Air-conditioning</span>
                    <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Folding tables and monobloc chairs</span>
                    <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Whiteboard and podium</span>
                    <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Wi-Fi access</span>
                </div>
            </div>

            <div class="mb-5">
                <div class="text-xs font-bold text-secondary uppercase tracking-wider mb-2.5">RENTAL RULES</div>
                <ul class="list-none p-0 m-0 flex flex-col gap-2">
                    <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                        <span>No cooking inside the hall; use the clubhouse pantry.</span>
                    </li>
                    <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                        <span>Decorations must not be nailed or taped to the painted walls.</span>
                    </li>
                    <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                        <span>Maximum of 80 guests strictly enforced.</span>
                    </li>
                </ul>
            </div>

            <div class="mt-auto pt-4">
                <x-ui.button type="button" variant="primary" class="w-full btn-check-facility" data-action="check-facility" data-facility="function-hall">
                    Check availability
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
                Open-air regulation court used for barangay leagues, youth training, and daily neighborhood games.
            </p>

            <div class="flex flex-col gap-2 mb-5">
                <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                    <x-ui.icon name="users" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                    <span>2 teams plus 120 spectators</span>
                </div>
                <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                    <x-ui.icon name="clock" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                    <span>5:00 AM &ndash; 9:00 PM daily</span>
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

            <div class="mb-5">
                <div class="text-xs font-bold text-secondary uppercase tracking-wider mb-2.5">AVAILABLE AMENITIES</div>
                <div class="flex flex-wrap gap-1.5">
                    <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Fiberglass backboards</span>
                    <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Electronic scoreboard</span>
                    <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Covered bleachers</span>
                    <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">LED floodlights for night games</span>
                </div>
            </div>

            <div class="mb-5">
                <div class="text-xs font-bold text-secondary uppercase tracking-wider mb-2.5">RENTAL RULES</div>
                <ul class="list-none p-0 m-0 flex flex-col gap-2">
                    <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                        <span>Non-marking rubber shoes required at all times.</span>
                    </li>
                    <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                        <span>Night lighting fee of PHP 150/hr applies after 6:00 PM.</span>
                    </li>
                    <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                        <span>Tournament bookings require Barangay &amp; HOA Sports Committee permit.</span>
                    </li>
                </ul>
            </div>

            <div class="mt-auto pt-4">
                <x-ui.button type="button" variant="primary" class="w-full btn-check-facility" data-action="check-facility" data-facility="basketball-court">
                    Check availability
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
                Roofed multi-use court for fiestas, general assemblies, fun runs, medical missions, and rainy-day sports.
            </p>

            <div class="flex flex-col gap-2 mb-5">
                <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                    <x-ui.icon name="users" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                    <span>400 standing / 250 seated</span>
                </div>
                <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                    <x-ui.icon name="clock" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                    <span>6:00 AM &ndash; 10:00 PM daily</span>
                </div>
                <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                    <x-ui.icon name="tag" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                    <span>PHP 2,500 per 4 hours (members) &bull; PHP 4,000 (non-members)</span>
                </div>
                <div class="flex items-baseline gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                    <x-ui.icon name="calendar" :size="15" class="text-slate-400 shrink-0 relative top-0.5" />
                    <span>Availability: Open for community and private event bookings</span>
                </div>
            </div>

            <div class="mb-5">
                <div class="text-xs font-bold text-secondary uppercase tracking-wider mb-2.5">AVAILABLE AMENITIES</div>
                <div class="flex flex-wrap gap-1.5">
                    <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">High-ceiling roof with industrial fans</span>
                    <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Stage platform with podium</span>
                    <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Sound system hookup</span>
                    <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">Dedicated parking lot</span>
                </div>
            </div>

            <div class="mb-5">
                <div class="text-xs font-bold text-secondary uppercase tracking-wider mb-2.5">RENTAL RULES</div>
                <ul class="list-none p-0 m-0 flex flex-col gap-2">
                    <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                        <span>Stage decorations must be free-standing; no wall drilling.</span>
                    </li>
                    <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                        <span>Large assemblies (&gt;200 pax) require coordination with Security Office.</span>
                    </li>
                    <li class="flex items-baseline gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 relative top-0.5" />
                        <span>Sound level must not exceed 85dB after 9:00 PM.</span>
                    </li>
                </ul>
            </div>

            <div class="mt-auto pt-4">
                <x-ui.button type="button" variant="primary" class="w-full btn-check-facility" data-action="check-facility" data-facility="covered-court">
                    Check availability
                </x-ui.button>
            </div>
        </div>
    </div>
</section>
