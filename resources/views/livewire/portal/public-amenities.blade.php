<div
    x-data
    x-on:public-amenities-scroll-checker.window="document.getElementById('reservation-checker')?.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth', block: 'start' })"
>
    <!-- Page Header Banner -->
    <x-commons.page-hero tag="AMENITIES & RENTALS" title="Community facilities open to<br>residents and their guests"
        subtitle="Browse the association's halls, courts, and open spaces with live schedule availability, published member rates, and online reservation booking." />

    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16 pb-20">
        <!-- 1. Our Facilities Grid (Live from Database) -->
        <section class="mb-20 sm:mb-24">
            <div class="mb-10 sm:mb-12">
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900 mb-3.5 tracking-tight leading-snug">Our facilities</h2>
                <p class="text-sm sm:text-base text-slate-600 m-0 leading-relaxed max-w-3xl">Published member rates and schedules are synced directly with the HOA office. Check live availability below and submit your reservation online.</p>
            </div>

            @if ($facilities->isNotEmpty())
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    @foreach ($facilities as $facility)
                        @php
                            $isAvailableForBooking = $facility->is_open_for_reservation && $facility->status === \App\Models\Facility::STATUS_OPEN;
                        @endphp
                        <x-ui.card bodyClass="p-6 sm:p-7 flex flex-col" id="card-{{ $facility->slug }}" wire:key="public-facility-{{ $facility->id }}">
                            <div class="flex items-center justify-between mb-3 flex-wrap gap-2">
                                <h3 class="font-serif text-xl sm:text-2xl font-bold text-slate-900 m-0">{{ $facility->name }}</h3>
                                @if ($isAvailableForBooking)
                                    <span class="inline-flex items-center bg-primary-light text-primary border border-emerald-200 text-xs font-semibold px-2.5 py-1 rounded-full">For rent</span>
                                @else
                                    <span class="inline-flex items-center bg-slate-100 text-slate-600 border border-slate-200 text-xs font-semibold px-2.5 py-1 rounded-full">{{ $facility->status_label }}</span>
                                @endif
                            </div>

                            <p class="text-sm text-slate-600 leading-relaxed mb-5">
                                {{ $facility->description }}
                            </p>

                            <div class="flex flex-col gap-2.5 mb-5">
                                <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                                    <x-ui.icon name="users" :size="15" class="text-slate-400 shrink-0 mt-0.5" />
                                    <span>{{ number_format($facility->capacity_seated) }} seated / {{ number_format($facility->capacity_standing) }} standing</span>
                                </div>
                                <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                                    <x-ui.icon name="clock" :size="15" class="text-slate-400 shrink-0 mt-0.5" />
                                    <span>{{ $facility->formatted_hours }} &middot; {{ $facility->formatted_available_days }}</span>
                                </div>
                                <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                                    <x-ui.icon name="tag" :size="15" class="text-slate-400 shrink-0 mt-0.5" />
                                    @if ((float) $facility->member_rate === 0.0 || $facility->rate_unit === \App\Models\Facility::RATE_FREE_RESIDENT)
                                        <span>Free for residents</span>
                                    @else
                                        <span>
                                            ₱{{ number_format((float) $facility->member_rate, 2) }} {{ $facility->rate_unit_label }} (members)
                                            @if ((float) $facility->security_deposit > 0)
                                                &bull; ₱{{ number_format((float) $facility->security_deposit, 2) }} refundable deposit
                                            @endif
                                        </span>
                                    @endif
                                </div>
                                @if ($facility->availability_notes)
                                    <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-600 leading-normal">
                                        <x-ui.icon name="calendar" :size="15" class="text-slate-400 shrink-0 mt-0.5" />
                                        <span>{{ $facility->availability_notes }}</span>
                                    </div>
                                @endif
                            </div>

                            @if (count($facility->amenities_list) > 0)
                                <div class="mb-5">
                                    <div class="text-xs font-bold text-secondary uppercase tracking-wider mb-2.5">AVAILABLE AMENITIES</div>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($facility->amenities_list as $amenity)
                                            <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-full font-medium">{{ $amenity }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if (count($facility->rules_list) > 0)
                                <div class="mb-5">
                                    <div class="text-xs font-bold text-secondary uppercase tracking-wider mb-2.5">RENTAL RULES</div>
                                    <ul class="list-none p-0 m-0 flex flex-col gap-2">
                                        @foreach ($facility->rules_list as $rule)
                                            <li class="flex items-start gap-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                                <x-ui.icon name="check-circle" :size="14" class="text-accent shrink-0 mt-1" />
                                                <span>{{ $rule }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mt-auto pt-4 border-t border-slate-100">
                                <x-ui.button
                                    type="button"
                                    class="w-full text-center"
                                    wire:click="selectFacility({{ $facility->id }})"
                                >
                                    Check availability &amp; book
                                </x-ui.button>
                            </div>
                        </x-ui.card>
                    @endforeach
                </div>
            @else
                <x-ui.card bodyClass="p-8 text-center">
                    <p class="m-0 text-sm text-slate-600">No community facilities are currently published. Please check back later or contact the HOA office.</p>
                </x-ui.card>
            @endif
        </section>

        <!-- 2. Live Availability Checker & Requirements -->
        <section class="mb-20 scroll-mt-24 pt-10 sm:pt-12 border-t border-slate-200" id="reservation-checker">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left: Live Reservation Availability Checker Card -->
                <x-ui.card bodyClass="p-6 sm:p-8 lg:p-9" class="lg:col-span-7">
                    <div class="mb-6">
                        <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-2">LIVE AVAILABILITY</div>
                        <h2 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900 mb-2 leading-snug">Plan &amp; book a facility rental</h2>
                        <p class="text-sm text-slate-600 leading-relaxed m-0">
                            Check real-time schedule availability and member fees, then proceed directly to online booking in the Resident Portal.
                        </p>
                    </div>

                    @if ($facilities->isNotEmpty())
                        <div class="flex flex-col gap-5">
                            <x-ui.select
                                id="rentalFacilitySelect"
                                name="selectedFacilityId"
                                label="Facility"
                                wire:model.live="selectedFacilityId"
                                wrapperClass="m-0"
                                :options="$facilities->map(fn ($facility) => ['value' => (string) $facility->id, 'label' => $facility->name])->values()->all()"
                            />

                            <div class="grid gap-4 sm:grid-cols-3 items-start">
                                <!-- Interactive Calendar Date Picker (Disables Past, Closed, Blackout & Fully Booked Dates) -->
                                <div class="relative" x-data="{ dateOpen: false }" x-on:click.outside="dateOpen = false" x-on:keydown.escape.stop="dateOpen = false">
                                    <label for="rentalDateTrigger" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Preferred date
                                    </label>
                                    <button
                                        type="button"
                                        id="rentalDateTrigger"
                                        x-on:click="dateOpen = !dateOpen"
                                        x-bind:aria-expanded="dateOpen"
                                        class="w-full min-h-10 px-3.5 py-2 text-sm flex items-center justify-between gap-2 bg-white border border-slate-300 hover:border-slate-400 focus:outline-none focus:ring-2 focus:border-primary focus:ring-primary/20 rounded-lg shadow-xs text-left cursor-pointer transition-colors"
                                    >
                                        <span class="flex items-center gap-2 min-w-0">
                                            <x-ui.icon name="calendar" :size="15" class="text-primary shrink-0" />
                                            <span class="truncate font-medium text-slate-800">{{ $formattedSelectedDate }}</span>
                                        </span>
                                        <x-ui.icon name="chevron-down" :size="15" class="text-slate-400 shrink-0" />
                                    </button>

                                    <div
                                        x-show="dateOpen"
                                        x-cloak
                                        x-transition
                                        class="absolute left-0 mt-2 z-40 w-72 sm:w-80 rounded-xl border border-slate-200 bg-white p-3.5 shadow-xl"
                                    >
                                        <div class="flex items-center justify-between mb-3">
                                            <button
                                                type="button"
                                                wire:click="previousMonth"
                                                @disabled(! $canGoPrevMonth)
                                                aria-label="Previous month"
                                                class="size-8 inline-flex items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 disabled:opacity-35 disabled:cursor-not-allowed cursor-pointer"
                                            >
                                                <x-ui.icon name="chevron-left" :size="15" />
                                            </button>
                                            <span class="text-sm font-bold text-slate-900">{{ $calendarMonthLabel }}</span>
                                            <button
                                                type="button"
                                                wire:click="nextMonth"
                                                aria-label="Next month"
                                                class="size-8 inline-flex items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 cursor-pointer"
                                            >
                                                <x-ui.icon name="chevron-right" :size="15" />
                                            </button>
                                        </div>

                                        <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-semibold text-slate-400 mb-1.5">
                                            <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                                        </div>

                                        <div class="flex flex-col gap-1">
                                            @foreach ($calendarWeeks as $weekIndex => $week)
                                                <div class="grid grid-cols-7 gap-1" wire:key="cal-week-{{ $calendarYear }}-{{ $calendarMonth }}-{{ $weekIndex }}">
                                                    @foreach ($week as $cellIndex => $cell)
                                                        @if ($cell === null)
                                                            <span class="h-8" wire:key="cal-empty-{{ $weekIndex }}-{{ $cellIndex }}"></span>
                                                        @else
                                                            @php
                                                                $cellTitle = match ($cell['reason']) {
                                                                    'fully_booked' => 'Fully reserved',
                                                                    'blackout' => 'Blackout / unavailable date',
                                                                    'closed' => 'Facility closed on this date',
                                                                    'past' => 'Past date',
                                                                    default => $cell['has_bookings'] ? 'Partially reserved — open slots available' : 'Available',
                                                                };
                                                            @endphp
                                                            <button
                                                                type="button"
                                                                wire:key="cal-day-{{ $cell['date'] }}"
                                                                wire:click="selectDate('{{ $cell['date'] }}')"
                                                                x-on:click="dateOpen = false"
                                                                @disabled($cell['disabled'])
                                                                title="{{ $cellTitle }}"
                                                                @class([
                                                                    'relative h-8 w-full rounded-lg text-xs font-semibold flex flex-col items-center justify-center transition-colors',
                                                                    'bg-primary text-white shadow-xs cursor-pointer' => $cell['is_selected'] && ! $cell['disabled'],
                                                                    'bg-slate-100 text-slate-300 line-through cursor-not-allowed' => $cell['disabled'],
                                                                    'text-slate-800 hover:bg-primary-light hover:text-primary cursor-pointer' => ! $cell['is_selected'] && ! $cell['disabled'],
                                                                    'ring-1 ring-primary/40' => $cell['is_today'] && ! $cell['is_selected'] && ! $cell['disabled'],
                                                                ])
                                                            >
                                                                <span>{{ $cell['day'] }}</span>
                                                                @if ($cell['has_bookings'] && ! $cell['disabled'])
                                                                    <span class="size-1 rounded-full {{ $cell['is_selected'] ? 'bg-amber-300' : 'bg-amber-500' }} mt-0.5" aria-hidden="true"></span>
                                                                @endif
                                                            </button>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="mt-3 pt-2.5 border-t border-slate-100 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-slate-500">
                                            <span class="inline-flex items-center gap-1">
                                                <span class="size-2 rounded-full bg-amber-500"></span> Partially reserved
                                            </span>
                                            <span class="inline-flex items-center gap-1">
                                                <span class="size-2 rounded bg-slate-200"></span> Unavailable / Full
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div wire:key="start-select-{{ $selectedFacilityId }}-{{ $reservationDate }}">
                                    <x-ui.select
                                        id="rentalStartTime"
                                        name="startTime"
                                        label="Start time"
                                        wire:model.live="startTime"
                                        :value="$startTime"
                                        wrapperClass="m-0"
                                        :options="$startTimeOptions"
                                    />
                                </div>

                                <div wire:key="end-select-{{ $selectedFacilityId }}-{{ $reservationDate }}-{{ $startTime }}">
                                    <x-ui.select
                                        id="rentalEndTime"
                                        name="endTime"
                                        label="End time"
                                        wire:model.live="endTime"
                                        :value="$endTime"
                                        wrapperClass="m-0"
                                        :options="$endTimeOptions"
                                    />
                                </div>
                            </div>

                            @if (count($quickSlots) > 0)
                                <fieldset class="m-0 border-0 p-0">
                                    <legend class="block w-full mb-1.5 text-sm font-semibold text-slate-700">Quick-pick start time</legend>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5" id="timeSlotsGroup">
                                        @foreach ($quickSlots as $slot)
                                            <x-ui.button
                                                type="button"
                                                variant="outline"
                                                size="sm"
                                                wire:key="quick-slot-{{ $selectedFacilityId }}-{{ $reservationDate }}-{{ $slot['start'] }}"
                                                :disabled="$slot['disabled']"
                                                class="w-full justify-center {{ ! $slot['disabled'] && $startTime === $slot['start'] ? 'ring-2 ring-primary border-primary bg-primary-light/60 text-primary' : '' }}"
                                                wire:click="applyQuickSlot('{{ $slot['start'] }}', '{{ $slot['end'] }}')"
                                            >
                                                {{ $slot['label'] }}@if ($slot['disabled']) &middot; Reserved @endif
                                            </x-ui.button>
                                        @endforeach
                                    </div>
                                </fieldset>
                            @endif

                            @if ($selectedFacility && (float) $selectedFacility->lighting_fee > 0)
                                <x-ui.checkbox
                                    id="rentalLightingCheck"
                                    name="withLighting"
                                    label="Include evening / floodlight fee (+₱{{ number_format((float) $selectedFacility->lighting_fee, 2) }})"
                                    wire:model.live="withLighting"
                                />
                            @endif

                            @if ($availability)
                                @if ($availability['available'])
                                    <x-commons.notice-box icon="check-circle" variant="primary" title="Slot available for online booking" class="m-0">
                                        <p class="m-0 text-sm">{{ $availability['message'] }}</p>

                                        @if ($availability['fees'])
                                            <div class="grid grid-cols-2 gap-y-1 text-xs sm:text-sm mt-3 pt-3 border-t border-primary/20">
                                                <span>Duration:</span>
                                                <span class="text-right font-medium">{{ $availability['fees']['duration_hours'] }} hr(s)</span>
                                                <span>Member Base Fee:</span>
                                                <span class="text-right font-mono">₱{{ number_format($availability['fees']['base_fee'], 2) }}</span>
                                                @if ($availability['fees']['lighting_fee'] > 0)
                                                    <span>Lighting Fee:</span>
                                                    <span class="text-right font-mono">₱{{ number_format($availability['fees']['lighting_fee'], 2) }}</span>
                                                @endif
                                                @if ($availability['fees']['security_deposit'] > 0)
                                                    <span>Refundable Deposit:</span>
                                                    <span class="text-right font-mono">₱{{ number_format($availability['fees']['security_deposit'], 2) }}</span>
                                                @endif
                                                <span class="font-bold pt-1 border-t border-primary/20">Estimated Total:</span>
                                                <span class="text-right font-mono font-bold pt-1 border-t border-primary/20">₱{{ number_format($availability['fees']['total_amount'], 2) }}</span>
                                            </div>
                                        @endif
                                    </x-commons.notice-box>
                                @else
                                    <x-commons.notice-box icon="alert-circle" variant="danger" title="Selected slot unavailable" class="m-0">
                                        <p class="m-0 text-sm">{{ $availability['message'] }}</p>
                                    </x-commons.notice-box>
                                @endif

                                @if (count($availability['booked_slots']) > 0)
                                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-xs text-slate-600">
                                        <span class="font-semibold text-slate-800 block mb-1">Already reserved on {{ \Carbon\Carbon::parse($reservationDate)->format('M j, Y') }}:</span>
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach ($availability['booked_slots'] as $bookedRange)
                                                <span class="inline-flex items-center rounded-md bg-white border border-slate-200 px-2 py-0.5 font-medium text-slate-700">{{ $bookedRange }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endif

                            <div class="flex flex-wrap items-center gap-3 pt-1">
                                @if ($ongoingReservation)
                                    <div class="w-full flex flex-col gap-3">
                                        <x-commons.notice-box icon="info" variant="info" title="You have an ongoing reservation" class="m-0">
                                            Your {{ strtolower($ongoingReservation->status_label) }} reservation ({{ $ongoingReservation->reference_code }}) must be completed or cancelled before submitting another request.
                                        </x-commons.notice-box>
                                        <x-ui.button :href="route('portal.reservations.index')" variant="outline" icon="calendar" class="w-full sm:w-auto self-start">
                                            View my reservations
                                        </x-ui.button>
                                    </div>
                                @elseif ($availability && $availability['available'])
                                    @if (auth()->check() && auth()->user()->isResident())
                                        <x-ui.button :href="$bookingUrl" icon="calendar-plus" class="w-full sm:w-auto">
                                            Book this slot in Resident Portal
                                        </x-ui.button>
                                    @else
                                        <x-ui.button :href="$bookingUrl" icon="log-in" class="w-full sm:w-auto">
                                            Sign in to book this slot online
                                        </x-ui.button>
                                    @endif
                                @else
                                    <x-ui.button type="button" icon="calendar" disabled class="w-full sm:w-auto">
                                        Select an available date &amp; time to book
                                    </x-ui.button>
                                @endif
                            </div>
                        </div>
                    @endif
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
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">Submit your request in advance to allow HOA office processing and schedule clearance.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <div class="w-6 h-6 rounded-full bg-primary-light text-primary flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">3</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900 mb-1">Payment and deposit</h4>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">Full rental fee plus refundable security deposit must be settled at least 48 hours before the event.</p>
                            </div>
                        </div>
                    </div>
                </x-ui.card>
            </div>
        </section>
    </div>
</div>
