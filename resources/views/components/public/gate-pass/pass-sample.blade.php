<section class="mt-14 mb-20">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
        <!-- Left: What It Is & Purpose -->
        <div class="flex flex-col">
            <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-3">WHAT IT IS</div>
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-slate-900 mb-5 leading-tight tracking-tight">Purpose of the gate pass system</h2>

            <p class="text-base text-slate-600 leading-relaxed mb-5">
                Every person entering Bagong Nayon 1 who is not a registered resident is considered a visitor. The Guest Gate Pass is the association's way of confirming, before the visitor arrives, that a household is genuinely expecting them.
            </p>
            <p class="text-base text-slate-600 leading-relaxed mb-5">
                The system protects residents from unannounced or fraudulent entry, shortens queues at the main gate during peak hours and community events, and gives the security office an accurate, searchable record of who came in, when, and for whom.
            </p>
            <p class="text-base text-slate-600 leading-relaxed mb-0">
                Passes are requested by residents through the Resident Portal and verified by the security office. Guests themselves do not need an account &mdash; they simply present the pass sent to them by their host.
            </p>
        </div>

        <!-- Right: Sample Digital Pass Card -->
        <div class="w-full">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 md:p-8 shadow-sm relative">
                <div class="flex items-start justify-between mb-6 pb-4 border-b border-slate-100">
                    <div>
                        <div class="text-xs font-bold text-secondary uppercase tracking-wider mb-1">SAMPLE DIGITAL PASS</div>
                        <h3 class="font-serif text-xl md:text-2xl font-bold text-primary m-0">Bagong Nayon 1 HOA</h3>
                    </div>
                    <x-ui.badge variant="approved">Approved</x-ui.badge>
                </div>

                <div class="flex flex-col-reverse sm:flex-row gap-6 items-start justify-between">
                    <div class="flex flex-col gap-3 flex-1 w-full">
                        <div class="flex flex-col sm:flex-row text-xs md:text-sm pb-2 border-b border-slate-100 gap-1 sm:gap-0">
                            <span class="text-slate-500 w-36 shrink-0">Gate pass number</span>
                            <span class="text-slate-800 font-mono font-semibold flex-1">BN1-GP-2026-004187</span>
                        </div>
                        <div class="flex flex-col sm:flex-row text-xs md:text-sm pb-2 border-b border-slate-100 gap-1 sm:gap-0">
                            <span class="text-slate-500 w-36 shrink-0">Guest name</span>
                            <span class="text-slate-800 font-bold flex-1">Ramon T. Dela Cruz</span>
                        </div>
                        <div class="flex flex-col sm:flex-row text-xs md:text-sm pb-2 border-b border-slate-100 gap-1 sm:gap-0">
                            <span class="text-slate-500 w-36 shrink-0">Resident / host</span>
                            <span class="text-slate-700 flex-1">Household 14-B, Ilang-Ilang St.</span>
                        </div>
                        <div class="flex flex-col sm:flex-row text-xs md:text-sm pb-2 border-b border-slate-100 gap-1 sm:gap-0">
                            <span class="text-slate-500 w-36 shrink-0">Visit date</span>
                            <span class="text-slate-700 flex-1">September 18, 2026</span>
                        </div>
                        <div class="flex flex-col sm:flex-row text-xs md:text-sm pb-2 border-b border-slate-100 gap-1 sm:gap-0">
                            <span class="text-slate-500 w-36 shrink-0">Expected arrival</span>
                            <span class="text-slate-700 flex-1">2:00 PM &ndash; 4:00 PM</span>
                        </div>
                        <div class="flex flex-col sm:flex-row text-xs md:text-sm pb-2 border-b border-slate-100 gap-1 sm:gap-0">
                            <span class="text-slate-500 w-36 shrink-0">Purpose of visit</span>
                            <span class="text-slate-700 flex-1">Family visit</span>
                        </div>
                        <div class="flex flex-col sm:flex-row text-xs md:text-sm pb-2 border-b border-slate-100 gap-1 sm:gap-0">
                            <span class="text-slate-500 w-36 shrink-0">Vehicle</span>
                            <span class="text-slate-700 flex-1">Toyota Vios, Silver &mdash; ABC 1234</span>
                        </div>
                        <div class="flex flex-col sm:flex-row text-xs md:text-sm pb-2 border-b border-slate-100 last:border-b-0 gap-1 sm:gap-0">
                            <span class="text-slate-500 w-36 shrink-0">Pass status</span>
                            <span class="text-slate-700 flex-1">Valid until 11:59 PM</span>
                        </div>
                    </div>

                    <!-- QR Code Side Box -->
                    <div class="flex flex-col items-center gap-2 shrink-0 self-center sm:self-start">
                        <div class="w-24 h-24 bg-primary-light border border-emerald-200 rounded-xl flex items-center justify-center text-primary shadow-inner">
                            <x-ui.icon name="qr-code" :size="48" />
                        </div>
                        <div class="text-xs text-slate-500 text-center font-medium">Scan at the guardhouse</div>
                    </div>
                </div>

                <div class="mt-6 pt-3 border-t border-slate-100 text-xs text-slate-400 italic">
                    Illustration only. Actual passes are generated inside the Resident Portal.
                </div>
            </div>
        </div>
    </div>
</section>
