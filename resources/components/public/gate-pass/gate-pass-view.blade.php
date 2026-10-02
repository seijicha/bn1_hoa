<div>
    <!-- Page Header Banner -->
    <x-commons.page-hero
        tag="GUEST GATE PASS"
        title="A digital pass for every visitor<br>entering Bagong Nayon 1"
        subtitle="The Guest Gate Pass replaces handwritten logbooks with a verified, QR-coded pass issued by the host resident — faster entry for guests and a complete record for security."
    />

    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 pt-12 sm:pt-16 pb-20">
        <!-- 1. What It Is & Sample Digital Pass -->
        <section class="mb-0">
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
    </div>

    <!-- 2. Five Steps from Request to Entry (Full-Width Primary Section) -->
    <section class="bg-primary py-20 lg:py-24 text-white border-y border-white/10">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <div class="text-xs font-bold text-accent uppercase tracking-widest mb-3">HOW IT WORKS</div>
                <h2 class="font-serif text-3xl md:text-4xl lg:text-5xl font-bold text-white m-0 tracking-tight">Five steps from request to entry</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8 text-center">
                <x-commons.step-card
                    step="1"
                    icon="send"
                    variant="inverted"
                    title="Resident submits<br>guest information"
                    description="The host resident signs in to the Resident Portal and enters the guest's name, visit date, expected arrival time, purpose, and vehicle details."
                />

                <x-commons.step-card
                    step="2"
                    icon="shield-check"
                    variant="inverted"
                    title="HOA and security<br>verify the request"
                    description="The security office checks the host's household record and standing, and screens the request against the community's visitor rules."
                />

                <x-commons.step-card
                    step="3"
                    icon="qr-code"
                    variant="inverted"
                    title="A digital gate pass<br>is generated"
                    description="An approved request produces a pass with a unique gate pass number and QR code, valid only for the declared date and time window."
                />

                <x-commons.step-card
                    step="4"
                    icon="user-check"
                    variant="inverted"
                    title="The guest presents<br>the pass at the gate"
                    description="The visitor shows the pass on a phone screen or as a printout, together with a valid government-issued ID."
                />

                <x-commons.step-card
                    step="5"
                    icon="scan"
                    variant="inverted"
                    title="Security verifies<br>and logs the entry"
                    description="The guard scans the QR code, confirms the details, records the time of entry, and issues a visitor sticker where a vehicle is involved."
                />
            </div>
        </div>
    </section>

    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 pt-12 sm:pt-16 pb-20">
        <!-- 3. Visitor Requirements & Rules -->
        <section class="mb-12 sm:mb-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                <!-- Card 1: Visitor Requirements -->
                <div class="bg-white border border-slate-200 rounded-2xl p-7 md:p-8 shadow-sm flex flex-col transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300">
                    <x-ui.icon name="check-circle" :size="24" class="text-accent mb-4 shrink-0" />
                    <h3 class="font-serif text-lg md:text-xl font-bold text-slate-900 m-0 mb-4">Visitor requirements</h3>
                    <ul class="list-disc pl-5 space-y-3.5 m-0 marker:text-accent text-sm text-slate-600 leading-relaxed">
                        <li>One valid government-issued ID per adult visitor</li>
                        <li>A gate pass registered by the host resident before arrival</li>
                        <li>For vehicles: plate number, make, and colour declared in the request</li>
                        <li>Delivery riders and service crews must show a company ID or booking slip</li>
                        <li>Minors must be accompanied by an adult listed on the same pass</li>
                    </ul>
                </div>

                <!-- Card 2: Gate Pass Rules -->
                <div class="bg-white border border-slate-200 rounded-2xl p-7 md:p-8 shadow-sm flex flex-col transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300">
                    <x-ui.icon name="shield-check" :size="24" class="text-accent mb-4 shrink-0" />
                    <h3 class="font-serif text-lg md:text-xl font-bold text-slate-900 m-0 mb-4">Gate pass rules</h3>
                    <ul class="list-disc pl-5 space-y-3.5 m-0 marker:text-accent text-sm text-slate-600 leading-relaxed">
                        <li>A gate pass is valid only on the declared visit date and expires at 11:59 PM of that day.</li>
                        <li>Passes are non-transferable. The name on the pass must match the visitor's ID.</li>
                        <li>Overnight guests must be declared in advance; stays beyond three nights require HOA notice.</li>
                        <li>Visitor vehicles must park at the designated visitor parking or inside the host's property.</li>
                        <li>The 20 KPH community speed limit applies to all visitor vehicles.</li>
                        <li>Security may deny entry when details cannot be verified or the host cannot be reached.</li>
                    </ul>
                </div>

                <!-- Card 3: Visitor Guidelines -->
                <div class="bg-white border border-slate-200 rounded-2xl p-7 md:p-8 shadow-sm flex flex-col transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300">
                    <x-ui.icon name="users" :size="24" class="text-accent mb-4 shrink-0" />
                    <h3 class="font-serif text-lg md:text-xl font-bold text-slate-900 m-0 mb-4">Visitor guidelines</h3>
                    <ul class="list-disc pl-5 space-y-3.5 m-0 marker:text-accent text-sm text-slate-600 leading-relaxed">
                        <li>Arrive within the declared time window to avoid re-verification at the gate.</li>
                        <li>Keep the QR code ready before reaching the guardhouse to keep the lane moving.</li>
                        <li>Observe quiet hours from 10:00 PM to 6:00 AM inside the community.</li>
                        <li>Do not bring unregistered additional visitors; ask the host to update the pass instead.</li>
                        <li>Follow the guard's instructions on parking, routing, and exit logging.</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- 4. Sign-in CTA Banner -->
        <section class="mb-20">
            <x-commons.cta-banner
                title="Request a Guest Gate Pass"
                description="Gate passes are issued to verified households only. Sign in to the Resident Portal to enter your guest's details and receive a QR-coded pass you can forward to them."
                buttonText="Sign in to request a pass"
                :buttonHref="route('login')"
                buttonIcon="lock"
            />
        </section>
    </div>
</div>
