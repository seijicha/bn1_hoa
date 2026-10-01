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
