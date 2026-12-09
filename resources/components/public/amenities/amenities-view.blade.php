@php
    $rentalFacilities = [
        'multipurpose-hall' => ['name' => 'Multipurpose Hall', 'rate' => 'PHP 1,800 per 4 hours (members) • PHP 3,000 (non-members)'],
        'covered-court' => ['name' => 'Covered Court', 'rate' => 'PHP 2,500 per 4 hours (members) • PHP 4,000 (non-members)'],
    ];
@endphp

<div x-data="publicRental(@js($rentalFacilities))">
    <!-- Page Header Banner -->
    <x-commons.page-hero tag="AMENITIES & RENTALS" title="Community facilities open to<br>residents and their guests"
        subtitle="Browse the association's halls, courts, and open spaces, including capacity, published rates and house rules. Plan your rental, then contact the HOA office to confirm availability." />

    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16 pb-20">
        <!-- 1. Our Facilities Grid -->
        <section x-data="publicScrollReveal" data-scroll-reveal class="mb-20 sm:mb-24">
            <div class="mb-10 sm:mb-12">
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900 mb-3.5 tracking-tight leading-snug">Our facilities</h2>
                <p class="text-sm sm:text-base text-slate-600 m-0 leading-relaxed max-w-3xl">Rates shown are per four-hour block. Member rates apply to homeowners in good standing.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Facility 1: Multipurpose Hall -->
                <x-ui.card bodyClass="p-6 sm:p-7 flex flex-col" id="card-multipurpose-hall"
                    x-bind:class="{
                        'translate-y-6 scale-98 opacity-0': ready && !revealed,
                        'translate-y-0 scale-100 opacity-100': !ready || revealed
                    }"
                    class="transition-all duration-500 ease-out delay-0 motion-reduce:transition-none motion-reduce:transform-none"
                    data-reveal-pop>
                    <div class="flex items-center justify-between mb-3 flex-wrap gap-2">
                        <h3 class="font-serif text-xl sm:text-2xl font-bold text-slate-900 m-0">Multipurpose Hall</h3>
                        <span class="inline-flex items-center bg-primary-light text-primary border border-emerald-200 text-xs font-semibold px-2.5 py-1 rounded-full">For rent</span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed mb-5">
                        A versatile multi-purpose hall suitable for committee meetings, workshops, seminars, and family gatherings up to 60 persons.
                    </p>

                    <div class="flex flex-col gap-2.5 mb-5">
                        <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="users" :size="15" class="text-slate-400 shrink-0 mt-0.5" />
                            <span>60 seated / 80 standing</span>
                        </div>
                        <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="clock" :size="15" class="text-slate-400 shrink-0 mt-0.5" />
                            <span>8:00 AM &ndash; 9:00 PM daily</span>
                        </div>
                        <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="tag" :size="15" class="text-slate-400 shrink-0 mt-0.5" />
                            <span>PHP 1,800 per 4 hours (members) &bull; PHP 3,000 (non-members)</span>
                        </div>
                        <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="calendar" :size="15" class="text-slate-400 shrink-0 mt-0.5" />
                            <span>Contact the HOA office to confirm availability for your date.</span>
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
                            <li class="flex items-start gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 mt-1" />
                                <span>Reservation must be filed at least 3 days before the event.</span>
                            </li>
                            <li class="flex items-start gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 mt-1" />
                                <span>Refundable damage deposit of PHP 1,000 is required.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <x-ui.button type="button" class="w-full text-center" data-action="check-facility" data-facility="multipurpose-hall" x-on:click="chooseFacility('multipurpose-hall')">
                            Preview rental options
                        </x-ui.button>
                    </div>
                </x-ui.card>

                <!-- Facility 2: Covered Court -->
                <x-ui.card bodyClass="p-6 sm:p-7 flex flex-col" id="card-covered-court"
                    x-bind:class="{
                        'translate-y-6 scale-98 opacity-0': ready && !revealed,
                        'translate-y-0 scale-100 opacity-100': !ready || revealed
                    }"
                    class="transition-all duration-500 ease-out delay-150 motion-reduce:transition-none motion-reduce:transform-none"
                    data-reveal-pop>
                    <div class="flex items-center justify-between mb-3 flex-wrap gap-2">
                        <h3 class="font-serif text-xl sm:text-2xl font-bold text-slate-900 m-0">Covered Court</h3>
                        <span class="inline-flex items-center bg-primary-light text-primary border border-emerald-200 text-xs font-semibold px-2.5 py-1 rounded-full">For rent</span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed mb-5">
                        A full-size all-weather covered court with bleacher seating, elevated stage, and electronic scoreboard. Used for village assemblies, sports tournaments, and large gatherings.
                    </p>

                    <div class="flex flex-col gap-2.5 mb-5">
                        <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="users" :size="15" class="text-slate-400 shrink-0 mt-0.5" />
                            <span>400 seated bleachers / 600 total</span>
                        </div>
                        <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="clock" :size="15" class="text-slate-400 shrink-0 mt-0.5" />
                            <span>6:00 AM &ndash; 10:00 PM daily</span>
                        </div>
                        <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                            <x-ui.icon name="tag" :size="15" class="text-slate-400 shrink-0 mt-0.5" />
                            <span>PHP 2,500 per 4 hours (members) &bull; PHP 4,000 (non-members)</span>
                        </div>
                    </div>

                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <x-ui.button type="button" class="w-full text-center" data-action="check-facility" data-facility="covered-court" x-on:click="chooseFacility('covered-court')">
                            Preview rental options
                        </x-ui.button>
                    </div>
                </x-ui.card>
            </div>
        </section>

        <!-- 2. Reservation Checker & Requirements -->
        <section class="mb-20 scroll-mt-24 pt-10 sm:pt-12 border-t border-slate-200" id="reservation-checker">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left: Interactive Reservation Form Card -->
                <x-ui.card bodyClass="p-6 sm:p-8 lg:p-9" class="lg:col-span-7">
                    <div class="mb-6">
                        <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-2">RESERVATION</div>
                        <h2 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900 mb-2 leading-snug">Plan a facility rental</h2>
                        <p class="text-sm text-slate-600 leading-relaxed m-0">
                            Choose your preferences below, then contact the HOA office to arrange your reservation.
                        </p>
                    </div>

                    <form data-local-form x-on:submit.prevent class="flex flex-col gap-5">
                        <x-commons.notice-box icon="info" variant="info" title="Rental planning preview" class="m-0">Live availability and online booking are not connected. Contact the HOA office to confirm your date, rate and reservation.</x-commons.notice-box>
                        <x-ui.select id="rentalFacilitySelect" name="facility" label="Facility" x-model="facility" wrapperClass="m-0"
                            :options="collect($rentalFacilities)->map(fn ($facility, $key) => ['value' => $key, 'label' => $facility['name']])->values()->all()" />
                        <div class="grid gap-4 sm:grid-cols-2 items-start">
                            <x-ui.date id="rentalDateInput" name="date" label="Preferred date" x-model="date" :value="now()->addDays(3)->format('Y-m-d')" :min="now()->format('Y-m-d')" />
                            <x-ui.select id="rentalDurationSelect" name="duration" label="Duration" x-model="duration" wrapperClass="m-0" :options="['4 hours', '8 hours', 'Full day (12 hours)']" />
                        </div>
                        <fieldset class="m-0 border-0 p-0">
                            <legend class="block w-full mb-1.5 text-sm font-semibold text-slate-700">Preferred start time</legend>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5" id="timeSlotsGroup">
                                @foreach (['6:00 AM', '10:00 AM', '2:00 PM', '6:00 PM'] as $time)
                                    <x-ui.button variant="outline" size="sm" class="w-full justify-center" :data-slot="$time" x-on:click="slot = $el.dataset.slot" x-bind:aria-pressed="slot === $el.dataset.slot" x-bind:class="{ 'ring-2 ring-primary border-primary bg-primary-light/60 text-primary': slot === $el.dataset.slot }">{{ $time }}</x-ui.button>
                                @endforeach
                            </div>
                        </fieldset>
                        <x-ui.textarea id="rentalPurposeInput" name="purpose" label="Purpose of rental" placeholder="e.g. Birthday celebration for 80 guests" rows="3" wrapperClass="m-0" />
                        <x-commons.notice-box variant="primary" title="Your rental preview"
                            x-bind:class="{ 'ring-2 ring-primary/35 shadow-sm': previewPulse }"
                            class="m-0 transition-all duration-300 motion-reduce:transition-none">
                            <p class="mb-2 font-medium" id="previewHeadline" x-text="headline"></p>
                            <p class="m-0 text-sm">Published rate: <span id="previewRate" x-text="facilities[facility].rate"></span></p>
                            <p class="mb-0 mt-2 text-xs">Availability is subject to confirmation by the HOA office.</p>
                        </x-commons.notice-box>
                        <x-ui.button :href="route('login')" icon="log-in" class="w-full sm:w-auto self-start">Sign in to the resident portal</x-ui.button>
                    </form>
                </x-ui.card>

                <!-- Right: Rules & Requirements Sidebar Card -->
                <x-ui.card bodyClass="p-6 sm:p-8 lg:p-9" class="lg:col-span-5">
                    <div class="mb-6">
                        <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-2">REQUIREMENTS</div>
                        <h3 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900 mb-2 leading-snug">Reservation requirements</h3>
                        <p class="text-sm text-slate-600 leading-relaxed m-0">Rental guidelines &amp; policy checklist</p>
                    </div>

                    <div class="flex flex-col gap-5">
                        <div class="flex items-start gap-3.5">
                            <div class="w-6 h-6 rounded-full bg-primary-light text-primary flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">1</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900 mb-1">Good standing verification</h4>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">Homeowner account must have no overdue monthly association dues at the time of reservation.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <div class="w-6 h-6 rounded-full bg-primary-light text-primary flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">2</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900 mb-1">Advance reservation</h4>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">Submit your request at least 5 business days before the event date to allow processing and schedule clearance.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <div class="w-6 h-6 rounded-full bg-primary-light text-primary flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">3</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900 mb-1">Payment and deposit</h4>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">Full rental fee plus security deposit must be settled at least 48 hours before the event.</p>
                            </div>
                        </div>
                    </div>
                </x-ui.card>
            </div>
        </section>
    </div>
</div>
