<section class="py-20 lg:py-24 bg-slate-50 border-b border-slate-200">
    <div class="container mx-auto px-4">
        <div class="flex flex-col sm:flex-row justify-between sm:items-end gap-4 mb-10">
            <div>
                <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-2">LATEST ADVISORIES</div>
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-slate-900 m-0 tracking-tight">What's happening in the community</h2>
            </div>
            <div>
                <a href="{{ route('public.advisories') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary hover:text-primary-hover transition duration-150">
                    <span>View all advisories</span>
                    <x-ui.icon name="arrow-right" :size="16" />
                </a>
            </div>
        </div>

        <!-- Magazine Split Grid (Big Latest Advisory on Left, 3 Stacked on Right) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-stretch">
            <!-- Left: Dominant Latest Advisory -->
            <article class="lg:col-span-7 bg-white border border-slate-200 border-t-4 border-t-accent rounded-2xl p-7 md:p-8 shadow-sm flex flex-col justify-between hover:shadow-md transition duration-200">
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <x-ui.badge variant="primary">Emergency</x-ui.badge>
                        <span class="text-xs text-slate-400">Sept 11, 2026</span>
                    </div>

                    <h3 class="font-serif text-2xl md:text-3xl font-bold text-slate-900 leading-tight my-4 tracking-tight">
                        Scheduled Water Service Interruption &mdash; Phases 3 and 4
                    </h3>

                    <p class="text-sm md:text-base text-slate-600 leading-relaxed mb-6">
                        Water service will be temporarily shut off for emergency repair of the main distribution line along Sampaguita Street. Homeowners are advised to store sufficient water for daily household needs during the maintenance window. Regular supply will resume immediately after pressure testing and sanitization.
                    </p>

                    <div class="flex items-center gap-3 bg-blue-50 text-blue-900 px-4 py-2 rounded-lg text-xs md:text-sm font-medium mb-8 border border-blue-100">
                        <x-ui.icon name="alert-triangle" :size="16" class="text-blue-600 shrink-0" />
                        <span>Coverage: Sampaguita, Rosal, and Ilang-Ilang St. blocks</span>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-4 border-t border-slate-100 mt-auto">
                    <span class="text-xs text-slate-400">HOA Utilities Committee</span>
                    <a href="{{ route('public.advisories') }}" class="text-xs md:text-sm font-semibold text-primary hover:text-primary-hover hover:underline inline-flex items-center gap-1 transition duration-150">
                        <span>Read full notice</span>
                        <x-ui.icon name="arrow-right" :size="14" />
                    </a>
                </div>
            </article>

            <!-- Right: 3 Stacked Recent Advisories -->
            <div class="lg:col-span-5 flex flex-col justify-between gap-4 h-full">
                <!-- Stacked Card 1 -->
                <article class="bg-white border border-slate-200 rounded-xl p-5 md:p-6 flex flex-col justify-between shadow-sm hover:shadow-md hover:border-slate-300 transition duration-200 flex-1">
                    <div>
                        <div class="flex justify-between items-center mb-3">
                            <x-ui.badge variant="primary">Security</x-ui.badge>
                            <span class="text-xs text-slate-400">Sept 8, 2026</span>
                        </div>
                        <h4 class="font-serif text-base md:text-lg font-bold text-slate-900 leading-snug mb-2">
                            Strict Implementation of the Digital Guest Gate Pass
                        </h4>
                        <p class="text-xs md:text-sm text-slate-500 leading-relaxed mb-4">
                            Beginning October 1, all visitors must present a digital gate pass with a valid QR code before entry at the main gate.
                        </p>
                    </div>
                    <div class="flex justify-between items-center pt-3 border-t border-slate-100 mt-auto">
                        <span class="text-xs text-slate-400">Security Committee</span>
                        <a href="{{ route('public.advisories') }}" class="text-xs font-semibold text-primary hover:text-primary-hover hover:underline inline-flex items-center gap-1 transition duration-150">
                            <span>Details</span>
                            <x-ui.icon name="arrow-right" :size="12" />
                        </a>
                    </div>
                </article>

                <!-- Stacked Card 2 -->
                <article class="bg-white border border-slate-200 rounded-xl p-5 md:p-6 flex flex-col justify-between shadow-sm hover:shadow-md hover:border-slate-300 transition duration-200 flex-1">
                    <div>
                        <div class="flex justify-between items-center mb-3">
                            <x-ui.badge variant="primary">Events</x-ui.badge>
                            <span class="text-xs text-slate-400">Sept 5, 2026</span>
                        </div>
                        <h4 class="font-serif text-base md:text-lg font-bold text-slate-900 leading-snug mb-2">
                            Barangay Fiesta 2026 &mdash; Community Parade and Fun Run
                        </h4>
                        <p class="text-xs md:text-sm text-slate-500 leading-relaxed mb-4">
                            Join the annual Bagong Nayon 1 fiesta celebration with a 5K fun run, street parade, and evening program at the Covered Court.
                        </p>
                    </div>
                    <div class="flex justify-between items-center pt-3 border-t border-slate-100 mt-auto">
                        <span class="text-xs text-slate-400">Sports Committee</span>
                        <a href="{{ route('public.advisories') }}" class="text-xs font-semibold text-primary hover:text-primary-hover hover:underline inline-flex items-center gap-1 transition duration-150">
                            <span>Details</span>
                            <x-ui.icon name="arrow-right" :size="12" />
                        </a>
                    </div>
                </article>

                <!-- Stacked Card 3 -->
                <article class="bg-white border border-slate-200 rounded-xl p-5 md:p-6 flex flex-col justify-between shadow-sm hover:shadow-md hover:border-slate-300 transition duration-200 flex-1">
                    <div>
                        <div class="flex justify-between items-center mb-3">
                            <x-ui.badge variant="primary">Assembly</x-ui.badge>
                            <span class="text-xs text-slate-400">Aug 28, 2026</span>
                        </div>
                        <h4 class="font-serif text-base md:text-lg font-bold text-slate-900 leading-snug mb-2">
                            Annual General Homeowners Meeting &amp; Financial Report
                        </h4>
                        <p class="text-xs md:text-sm text-slate-500 leading-relaxed mb-4">
                            Official notice of the 2026 General Assembly, annual budget presentation, and election of committee representatives.
                        </p>
                    </div>
                    <div class="flex justify-between items-center pt-3 border-t border-slate-100 mt-auto">
                        <span class="text-xs text-slate-400">Board Secretariat</span>
                        <a href="{{ route('public.advisories') }}" class="text-xs font-semibold text-primary hover:text-primary-hover hover:underline inline-flex items-center gap-1 transition duration-150">
                            <span>Details</span>
                            <x-ui.icon name="arrow-right" :size="12" />
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
