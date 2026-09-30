<section class="bg-primary py-20 lg:py-24 text-white border-y border-white/10 mb-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <div class="text-xs font-bold text-accent uppercase tracking-widest mb-3">HOW IT WORKS</div>
            <h2 class="font-serif text-3xl md:text-4xl lg:text-5xl font-bold text-white m-0 tracking-tight">Five steps from request to entry</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8 text-center">
            <!-- Step 1 -->
            <x-ui.step-card
                step="1"
                icon="send"
                variant="inverted"
                title="Resident submits<br>guest information"
                description="The host resident signs in to the Resident Portal and enters the guest's name, visit date, expected arrival time, purpose, and vehicle details."
            />

            <!-- Step 2 -->
            <x-ui.step-card
                step="2"
                icon="shield-check"
                variant="inverted"
                title="HOA and security<br>verify the request"
                description="The security office checks the host's household record and standing, and screens the request against the community's visitor rules."
            />

            <!-- Step 3 -->
            <x-ui.step-card
                step="3"
                icon="qr-code"
                variant="inverted"
                title="A digital gate pass<br>is generated"
                description="An approved request produces a pass with a unique gate pass number and QR code, valid only for the declared date and time window."
            />

            <!-- Step 4 -->
            <x-ui.step-card
                step="4"
                icon="user-check"
                variant="inverted"
                title="The guest presents<br>the pass at the gate"
                description="The visitor shows the pass on a phone screen or as a printout, together with a valid government-issued ID."
            />

            <!-- Step 5 -->
            <x-ui.step-card
                step="5"
                icon="scan"
                variant="inverted"
                title="Security verifies<br>and logs the entry"
                description="The guard scans the QR code, confirms the details, records the time of entry, and issues a visitor sticker where a vehicle is involved."
            />
        </div>
    </div>
</section>
